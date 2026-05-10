<?php

namespace App\Services;

use App\Models\Destination;
use App\Models\Route;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class ItineraryService
{
    public function generate(array $input): array
    {
        $prompt = trim((string) ($input['prompt'] ?? ''));
        $days = (int) ($input['days'] ?? 1);
        $days = max(1, min(7, $days));
        $budget = $this->resolveBudget($input, $prompt);
        $mustVisit = collect($input['must_visit'] ?? [])->filter()->values();
        $preferredTransport = trim((string) ($input['preferred_transport'] ?? 'Auto'));
        $travelStyle = trim((string) ($input['travel_style'] ?? 'Balanced'));
        $groupType = trim((string) ($input['group_type'] ?? 'Solo'));
        [$startHour, $endHour] = $this->resolveHours($input);

        $tourismSpots = Destination::query()
            ->where(function ($q) {
                $q->where('type', 'Tourist Spot')
                    ->orWhere('name', 'like', '%Museum%')
                    ->orWhere('name', 'like', '%Park%')
                    ->orWhere('name', 'like', '%Shrine%');
            })
            ->active()
            ->limit(25)
            ->get();

        if ($tourismSpots->isEmpty()) {
            return [
                'success' => false,
                'message' => 'No tourism spots found. Run PinPointSeeder first.',
            ];
        }

        $selected = $this->pickSpots($tourismSpots, $mustVisit, $days, $prompt);
        $estimatedCost = 0.0;
        $dailySpots = $this->distributeAcrossDays($selected, $days);

        $totalActivityCount = max(1, collect($dailySpots)->sum(fn (Collection $c) => $c->count()));
        $perActivityBudget = max(80.0, $budget / $totalActivityCount);

        $itineraryDays = collect($dailySpots)->map(function (Collection $chunk, $index) use (&$estimatedCost, $startHour, $endHour, $travelStyle, $groupType, $preferredTransport, $perActivityBudget) {
            $currentHour = $startHour;
            $activitySpanHours = $travelStyle === 'Relaxed' ? 3 : 2;
            $activities = [];
            $daySpots = $chunk->values();

            foreach ($daySpots as $i => $spot) {
                $fromSpot = $i === 0 ? null : $daySpots->get($i - 1);
                $from = $fromSpot ? $fromSpot->name : 'Starting Point';
                $legPlan = $fromSpot ? $this->recommendLegTransport($fromSpot, $spot, $preferredTransport, $travelStyle, $perActivityBudget) : [
                    'vehicle' => 'Jeepney',
                    'route_hint' => 'Start from nearest PUJ route/hub',
                    'fare_estimate' => min(20.0, $perActivityBudget * 0.25),
                ];

                $mealAndEntryEstimate = $this->mealAndEntryEstimate($travelStyle, $perActivityBudget);
                $estimatedCost += $legPlan['fare_estimate'] + $mealAndEntryEstimate;
                $activities[] = [
                    'order' => $i + 1,
                    'from' => $from,
                    'to' => $spot->name,
                    'spot' => $spot->name,
                    'transport' => $legPlan['vehicle'],
                    'route_hint' => $legPlan['route_hint'],
                    'fare_estimate' => round($legPlan['fare_estimate'], 2),
                    'meal_entry_estimate' => round($mealAndEntryEstimate, 2),
                    'time_window' => sprintf('%02d:00-%02d:00', $currentHour, min($endHour, $currentHour + $activitySpanHours)),
                    'stay_minutes' => $activitySpanHours * 45,
                    'experience_note' => $this->experienceNoteForSpot($spot->name),
                ];
                $currentHour += $activitySpanHours;
            }

            return [
                'day' => $index + 1,
                'theme' => $this->dayTheme($index + 1, $travelStyle, $groupType),
                'day_window' => sprintf('%02d:00-%02d:00', $startHour, $endHour),
                'activities' => $activities,
                'ai_day_rationale' => $this->dayRationale($index + 1, $travelStyle, $preferredTransport, $groupType),
            ];
        })->all();

        if ($estimatedCost > $budget) {
            $itineraryDays = $this->trimToBudget($itineraryDays, $budget);
            $estimatedCost = $this->calculateEstimatedCostFromDays($itineraryDays);
        } else {
            $estimatedCost = round($estimatedCost, 2);
        }

        return [
            'success' => true,
            'itinerary' => [
                'title' => $this->buildTitle($prompt, $days, $travelStyle),
                'summary' => 'Your PinPoint travel companion crafted this brochure-style plan with guided pacing, smart transport legs, and budget-aware day themes.',
                'prompt' => $prompt,
                'days' => $itineraryDays,
                'duration_days' => $days,
                'daily_window' => sprintf('%02d:00-%02d:00', $startHour, $endHour),
                'recommended_transport' => $preferredTransport === '' ? 'Auto-selected per route leg' : $preferredTransport,
                'travel_style' => $travelStyle,
                'group_type' => $groupType,
                'ai_generation_notes' => [
                    'This plan is AI-adaptive: day themes, pacing, and vehicle choices are generated from your budget, style, group, and time window.',
                    'I evaluate each leg and pick PUJ, tricycle, or taxi based on actual route/zone connectivity.',
                    "Your {$days}-day request is fully honored with a dedicated schedule for each day.",
                    'Budget control is enforced by per-stop spend limits and optional-stop trimming.',
                ],
                'must_visit_used' => $mustVisit->all(),
                'estimated_cost' => $estimatedCost,
                'budget' => $budget,
                'within_budget' => $estimatedCost <= $budget,
                'budget_status' => $estimatedCost <= $budget ? 'On budget' : 'Over budget (minimum practical plan)',
                'budget_tips' => $this->budgetTips($estimatedCost, $budget),
                'trip_notes' => [
                    'I planned this route flow so transfers stay practical and low-stress.',
                    'Bring cash in small bills for jeepney and tricycle fares.',
                    'Save a PDF copy of this brochure so your plan stays available offline.',
                ],
                'image_gallery' => [
                    ['title' => 'Butuan City View', 'url' => 'https://images.unsplash.com/photo-1469474968028-56623f02e42e?auto=format&fit=crop&w=1200&q=80'],
                    ['title' => 'Museum Theme', 'url' => 'https://images.unsplash.com/photo-1566127992631-137a642a90f4?auto=format&fit=crop&w=1200&q=80'],
                    ['title' => 'Local Travel', 'url' => 'https://images.unsplash.com/photo-1476514525535-07fb3b4ae5f1?auto=format&fit=crop&w=1200&q=80'],
                ],
            ],
        ];
    }

    private function resolveBudget(array $input, string $prompt): float
    {
        if (isset($input['budget']) && is_numeric($input['budget'])) {
            return max(0, (float) $input['budget']);
        }

        if (preg_match('/(?:budget|php|₱)\s*[:=]?\s*([0-9][0-9,\.]*)/i', $prompt, $m)) {
            return max(0, (float) str_replace(',', '', $m[1]));
        }

        return 3000.0;
    }

    private function pickSpots(Collection $spots, Collection $mustVisit, int $days, string $prompt): Collection
    {
        $mustVisitSpots = $spots
            ->filter(fn (Destination $s) => $mustVisit->contains(fn ($m) => Str::contains(Str::lower($s->name), Str::lower($m))))
            ->values();

        $remaining = $spots
            ->reject(fn (Destination $s) => $mustVisitSpots->contains('id', $s->id))
            ->values();

        if (Str::contains(Str::lower($prompt), 'museum')) {
            $remaining = $remaining->sortByDesc(fn (Destination $s) => Str::contains(Str::lower($s->name), 'museum') ? 1 : 0)->values();
        }

        return $mustVisitSpots->concat($remaining)->take(max(3, $days * 3))->values();
    }

    private function distributeAcrossDays(Collection $selected, int $days): array
    {
        $normalized = $selected->values();
        $requiredCount = max($days * 3, 3);

        if ($normalized->isEmpty()) {
            return array_fill(0, $days, collect());
        }

        // Ensure enough activities to populate every requested day.
        while ($normalized->count() < $requiredCount) {
            $normalized = $normalized->concat($normalized)->values();
        }
        $normalized = $normalized->take($requiredCount)->values();

        $chunks = array_fill(0, $days, collect());
        foreach ($normalized as $idx => $spot) {
            $dayIndex = $idx % $days;
            $chunks[$dayIndex] = $chunks[$dayIndex]->push($spot);
        }

        return $chunks;
    }

    private function recommendLegTransport(
        Destination $from,
        Destination $to,
        string $preferredTransport = 'Auto',
        string $travelStyle = 'Balanced',
        float $perActivityBudget = 300.0
    ): array
    {
        $sharedRoute = Route::whereHas('destinations', fn ($q) => $q->where('destinations.id', $from->id))
            ->whereHas('destinations', fn ($q) => $q->where('destinations.id', $to->id))
            ->active()
            ->orderBy('base_fare')
            ->first();

        if ($sharedRoute) {
            return [
                'vehicle' => 'Jeepney',
                'route_hint' => "Take {$sharedRoute->route_number} ({$sharedRoute->name})",
                'fare_estimate' => (float) $sharedRoute->base_fare,
            ];
        }

        $fromZones = $from->tricycleZones()->active()->pluck('tricycle_zones.id');
        $toZones = $to->tricycleZones()->active()->pluck('tricycle_zones.id');
        $sharedZone = $fromZones->intersect($toZones)->first();

        if ($sharedZone) {
            return [
                'vehicle' => 'Tricycle',
                'route_hint' => 'Direct tricycle ride within shared service zone',
                'fare_estimate' => min(45.0, max(25.0, $perActivityBudget * 0.28)),
            ];
        }

        if (Str::lower($preferredTransport) === 'jeepney priority' || Str::lower($travelStyle) === 'budget saver' || $perActivityBudget < 170) {
            return [
                'vehicle' => 'Jeepney + short transfer',
                'route_hint' => 'Budget-optimized: use jeepney corridors with one short transfer.',
                'fare_estimate' => min(28.0, max(18.0, $perActivityBudget * 0.2)),
            ];
        }

        return [
            'vehicle' => 'Taxi',
            'route_hint' => 'No direct PUJ/Tricycle leg; taxi is the most direct fallback',
            'fare_estimate' => min(120.0, max(45.0, $perActivityBudget * 0.38)),
        ];
    }

    private function mealAndEntryEstimate(string $travelStyle, float $perActivityBudget): float
    {
        $style = Str::lower($travelStyle);
        $base = 220.0;

        if ($style === 'budget saver') {
            $base = 140.0;
        } elseif ($style === 'fast-paced') {
            $base = 190.0;
        } elseif ($style === 'relaxed') {
            $base = 240.0;
        }

        return min($base, max(60.0, $perActivityBudget * 0.62));
    }

    private function calculateEstimatedCostFromDays(array $days): float
    {
        $total = 0.0;
        foreach ($days as $day) {
            foreach (($day['activities'] ?? []) as $activity) {
                $total += (float) ($activity['fare_estimate'] ?? 0);
                $total += (float) ($activity['meal_entry_estimate'] ?? 0);
            }
        }

        return round($total, 2);
    }

    private function trimToBudget(array $days, float $budget): array
    {
        $mutated = $days;
        $cost = $this->calculateEstimatedCostFromDays($mutated);
        if ($cost <= $budget) {
            return $mutated;
        }

        // Keep at least one activity per day, trim trailing optional activities first.
        for ($pass = 0; $pass < 30 && $cost > $budget; $pass++) {
            $removedAny = false;
            foreach ($mutated as $dayIndex => $day) {
                $activities = $day['activities'] ?? [];
                if (count($activities) <= 1) {
                    continue;
                }

                array_pop($activities);
                $mutated[$dayIndex]['activities'] = array_values($activities);
                $removedAny = true;
                $cost = $this->calculateEstimatedCostFromDays($mutated);
                if ($cost <= $budget) {
                    break;
                }
            }

            if (!$removedAny) {
                break;
            }
        }

        foreach ($mutated as $dayIndex => $day) {
            $activities = $day['activities'] ?? [];
            foreach ($activities as $idx => $activity) {
                $activities[$idx]['order'] = $idx + 1;
            }
            $mutated[$dayIndex]['activities'] = $activities;
        }

        return $mutated;
    }

    private function resolveHours(array $input): array
    {
        $startHour = (int) substr((string) ($input['start_time'] ?? '09:00'), 0, 2);
        $endHour = (int) substr((string) ($input['end_time'] ?? '18:00'), 0, 2);

        $startHour = max(6, min(20, $startHour));
        $endHour = max($startHour + 1, min(23, $endHour));

        return [$startHour, $endHour];
    }

    private function buildTitle(string $prompt, int $days, string $travelStyle): string
    {
        if (Str::contains(Str::lower($prompt), 'family')) {
            return "PinPoint Family Explorer - {$days} Day Brochure";
        }

        if (Str::contains(Str::lower($prompt), 'budget')) {
            return "PinPoint Budget Smart Tour - {$days} Day Brochure";
        }

        if (Str::lower($travelStyle) === 'relaxed') {
            return "PinPoint Easy Pace Journey - {$days} Day Brochure";
        }

        return "PinPoint Curated Butuan Journey - {$days} Day Brochure";
    }

    private function dayTheme(int $day, string $travelStyle, string $groupType): string
    {
        $style = Str::lower($travelStyle);
        $group = Str::lower($groupType);

        if ($style === 'budget saver') {
            $themes = [
                1 => 'Budget-Friendly Core Stops',
                2 => 'Low-Cost Culture Day',
                3 => 'Savings-Focused Leisure Day',
                4 => 'Efficient Commute Explorer',
                5 => 'Affordable Local Gems',
                6 => 'Flexible Budget Picks',
                7 => 'Best-Value Wrap-up',
            ];
            return $themes[$day] ?? 'Budget Smart Day';
        }

        if ($group === 'family') {
            $themes = [
                1 => 'Family Highlights',
                2 => 'Family Culture Day',
                3 => 'Family Relaxation Day',
                4 => 'Family Museum Day',
                5 => 'Family Parks Day',
                6 => 'Family Flexible Day',
                7 => 'Family Favorites Finale',
            ];
            return $themes[$day] ?? 'Family City Day';
        }

        $themes = [
            1 => 'City Highlights',
            2 => 'Culture and Heritage',
            3 => 'Food and Leisure',
            4 => 'Museums and Local Stories',
            5 => 'Parks and Scenic Stops',
            6 => 'Flexible Exploration',
            7 => 'Best-of-Butuan Wrap-up',
        ];

        return $themes[$day] ?? 'Curated City Day';
    }

    private function dayRationale(int $day, string $travelStyle, string $preferredTransport, string $groupType): string
    {
        return "Day {$day} is optimized for a {$travelStyle} pace, {$groupType} travel context, and {$preferredTransport} preference.";
    }

    private function budgetTips(float $estimatedCost, float $budget): array
    {
        if ($estimatedCost <= $budget) {
            return [
                'Your plan fits the current budget target.',
                'Reserve 10% of your budget for unexpected fare changes.',
                'Use jeepney legs where available to keep costs low.',
            ];
        }

        return [
            'This plan is above budget. Reduce one paid stop or shorten a day.',
            'Prioritize jeepney and tricycle legs before taxi fallback.',
            'Choose budget-friendly meals near terminals to cut daily spend.',
        ];
    }

    private function experienceNoteForSpot(string $spot): string
    {
        if (Str::contains(Str::lower($spot), 'museum')) {
            return 'I suggest spending extra time on the history exhibits and photo-friendly corners.';
        }

        if (Str::contains(Str::lower($spot), 'park')) {
            return 'I added this as a lighter leg so you can rest, walk, and recharge.';
        }

        return 'I recommend a quick orientation and photo stop before moving to the next leg.';
    }
}
