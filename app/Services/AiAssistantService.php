<?php

namespace App\Services;

use App\Models\Destination;
use App\Models\Route;
use App\Models\User;
use App\Services\DistanceService;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class AiAssistantService
{
    public function answer(string $message, ?User $user = null): array
    {
        $normalized = trim(mb_strtolower($message));
        $detectedPair = $this->extractTwoDestinationsFromMessage($message);

        // Simple intents
        if ($this->looksLikeHowToGetQuery($normalized) || $detectedPair !== null) {
            return $this->handleHowToGetQuery($message, $user, $detectedPair);
        }

        if ($this->looksLikeFareQuery($normalized)) {
            return $this->handleFareQuery($message, $detectedPair);
        }

        if ($this->looksLikeRouteListQuery($normalized)) {
            return $this->handleRouteListQuery();
        }

        if ($this->looksLikeDestinationQuery($normalized)) {
            return $this->handleDestinationQuery($message);
        }

        if ($this->looksLikeTransferQuery($normalized)) {
            return $this->handleTransferQuery($message);
        }

        // If OpenAI is configured, use it as fallback with system constraints.
        $llm = $this->answerViaOpenAi($message);
        if ($llm !== null) {
            return ['answer' => $llm];
        }

        // Generic fallback: describe what PinPoint can do
        return [
            'answer' => "I'm PinPoint Assistant for Butuan City commuters. I can help you:\n\n".
                "- Find jeepney routes (R1–R7) between two named places (no GPS needed).\n".
                "- Estimate jeepney and taxi fares and travel times.\n".
                "- Explain where specific routes pass and what landmarks they cover.\n".
                "- Suggest transfer hubs when no direct route exists.\n".
                "- Recommend tourist spots and transport-friendly plans.\n\n".
                "Try asking for example:\n".
                "- \"How do I get from Bancasi Airport to Provincial Capitol?\"\n".
                "- \"Which route goes to Santo Niño?\"\n".
                "- \"What are the best transfer points in Butuan?\"\n".
                "- \"Estimated fare from City Proper to Ampayon?\"",
        ];
    }

    protected function looksLikeHowToGetQuery(string $normalized): bool
    {
        return Str::contains($normalized, ['how do i get', 'paano pumunta', 'how to go']);
    }

    protected function looksLikeFareQuery(string $normalized): bool
    {
        return Str::contains($normalized, ['fare', 'pamasahe', 'magkano', 'how much']);
    }

    protected function looksLikeRouteListQuery(string $normalized): bool
    {
        return Str::contains($normalized, ['routes', 'r1', 'r2', 'jeepney routes']);
    }

    protected function looksLikeDestinationQuery(string $normalized): bool
    {
        return Str::contains($normalized, ['tourist', 'attraction', 'museum', 'park', 'where to go']);
    }

    protected function looksLikeTransferQuery(string $normalized): bool
    {
        return Str::contains($normalized, ['transfer', 'switch route', 'hub', 'terminal']);
    }

    protected function handleHowToGetQuery(string $message, ?User $user = null, ?array $detectedPair = null): array
    {
        $fromName = null;
        $toName = null;

        if (preg_match('/from\s+(.+?)\s+to\s+(.+)/i', $message, $matches)) {
            $fromName = trim($matches[1]);
            $toName = trim($matches[2]);
        }

        if ((!$fromName || !$toName) && $detectedPair) {
            $fromName = $detectedPair[0];
            $toName = $detectedPair[1];
        }

        if (!$fromName || !$toName) {
            return [
                'answer' => "To help you plan a trip, please phrase it like:\n\n".
                    "\"How do I get from Bancasi Airport to Provincial Capitol?\" or ".
                    "\"City Proper to Ampayon\"",
            ];
        }

        $from = $this->findDestination($fromName);
        $to = $this->findDestination($toName);

        if (!$from || !$to) {
            return [
                'answer' => "I couldn't confidently match one of those places in my database. ".
                    "Please try again using official names or nearby landmarks in Butuan City.",
            ];
        }

        // Find direct jeepney routes that serve both points
        $matchingRoutes = Route::whereHas('destinations', function ($q) use ($from) {
                $q->where('destinations.id', $from->id);
            })
            ->whereHas('destinations', function ($q) use ($to) {
                $q->where('destinations.id', $to->id);
            })
            ->with(['destinations' => function ($q) use ($from, $to) {
                $q->whereIn('destinations.id', [$from->id, $to->id])
                    ->orderByPivot('stop_order');
            }])
            ->active()
            ->get();

        if ($matchingRoutes->isEmpty()) {
            return [
                'answer' => "I don't see a single jeepney route that directly serves both ".
                    "{$from->name} and {$to->name} based on the current ordinance mapping.\n\n".
                    "Likely options:\n".
                    "- Take a jeepney from {$from->name} towards City Proper or Integrated Jeepney Terminal.\n".
                    "- Transfer to another route that serves {$to->name}.\n\n".
                    "You can also consider taking a taxi for a direct trip.",
            ];
        }

        $lines = [];

        foreach ($matchingRoutes as $route) {
            $fromOrder = $route->destinations->firstWhere('id', $from->id)?->pivot->stop_order ?? 0;
            $toOrder = $route->destinations->firstWhere('id', $to->id)?->pivot->stop_order ?? 0;
            $stopsBetween = abs($toOrder - $fromOrder);
            $estimatedMinutes = max(10, $stopsBetween * 2);

            $direction = $route->direction;
            if ($fromOrder > $toOrder && in_array($route->direction, ['Eastbound', 'Westbound'], true)) {
                $direction = $route->direction === 'Eastbound' ? 'Westbound' : 'Eastbound';
            }

            $lines[] = "- Take jeepney route {$route->route_number} ({$direction}) ".
                "from {$from->name} to {$to->name}. Estimated travel time is about ".
                "{$estimatedMinutes} minutes, with a base fare of ₱".number_format((float) $route->base_fare, 2).".";
        }

        $answer = "Here's how you can get from {$from->name} to {$to->name} using jeepneys (PUJ):\n\n".
            implode("\n", $lines).
            "\n\nYou can ask me again if you want to compare with taxi options or different origins.";

        return ['answer' => $answer];
    }

    protected function handleFareQuery(string $message, ?array $detectedPair = null): array
    {
        if ($detectedPair) {
            $from = $this->findDestination($detectedPair[0]);
            $to = $this->findDestination($detectedPair[1]);
            if ($from && $to) {
                $distance = app(DistanceService::class)->getDistance($from, $to);
                $km = isset($distance['distance_meters']) ? ((float) $distance['distance_meters'] / 1000.0) : null;
                $taxiFare = $km !== null ? round(50 + ($km * 13.5), 2) : null;

                return [
                    'answer' => "Estimated fares from {$from->name} to {$to->name}:\n\n".
                        "- Jeepney base fare: around ₱13.00 to ₱15.00 (depends on matched route)\n".
                        "- Tricycle: usually zone-based, about ₱20.00 to ₱70.00\n".
                        ($taxiFare !== null ? "- Taxi estimate: around ₱".number_format($taxiFare, 2)."\n" : '').
                        (isset($distance['distance_text']) ? "- Distance: {$distance['distance_text']}\n" : ''),
                ];
            }
        }

        // Very lightweight explanation, not full NLP
        $answer = "Jeepney fares in PinPoint are based on the official route base fares and distance heuristics:\n\n".
            "- Each route (R1–R7) has a base fare (typically ₱10–₱15) stored from the city ordinance.\n".
            "- For longer trips, we estimate time and distance using the stop order and optional distance APIs.\n".
            "- Taxi estimates use a ₱50 flag-down and about ₱13.50 per km.\n\n".
            "For an exact estimate, you can ask like: \"Estimated fare from City Proper to Ampayon?\" ".
            "or use the trip planner fields above.";

        return ['answer' => $answer];
    }

    protected function handleRouteListQuery(): array
    {
        $routes = Route::active()
            ->orderBy('route_number')
            ->get(['route_number', 'name', 'direction', 'origin_terminal', 'destination_terminal', 'base_fare']);

        if ($routes->isEmpty()) {
            return [
                'answer' => "I don't have any active jeepney routes loaded right now. ".
                    "Please run the database seeder (PinPointSeeder) to populate R1–R7.",
            ];
        }

        $lines = $routes->map(function (Route $route) {
            $terminals = '';
            if ($route->origin_terminal && $route->destination_terminal) {
                $terminals = " from {$route->origin_terminal} to {$route->destination_terminal}";
            }

            return "- {$route->route_number}: {$route->name} ({$route->direction}){$terminals}, ".
                "base fare ₱".number_format((float) $route->base_fare, 2);
        })->all();

        $answer = "Here are the active Butuan City jeepney routes I know:\n\n".
            implode("\n", $lines).
            "\n\nYou can ask about any specific route, for example: \"What does R3 cover?\"";

        return ['answer' => $answer];
    }

    protected function handleDestinationQuery(string $message): array
    {
        $spots = Destination::query()
            ->where(function ($q) {
                $q->where('type', 'Tourist Spot')
                    ->orWhere('name', 'like', '%Museum%')
                    ->orWhere('name', 'like', '%Park%')
                    ->orWhere('name', 'like', '%Shrine%');
            })
            ->active()
            ->limit(8)
            ->get(['name', 'type']);

        if ($spots->isEmpty()) {
            return ['answer' => 'I do not have tourism spots loaded yet. Please run the PinPoint seeder first.'];
        }

        $spotList = $spots->map(fn ($s) => "- {$s->name} ({$s->type})")->implode("\n");
        return [
            'answer' => "Here are good Butuan places to include in your trip:\n\n{$spotList}\n\n".
                "If you want, tell me your budget and I can help build a route-friendly plan.",
        ];
    }

    protected function handleTransferQuery(string $message): array
    {
        $hubs = [
            'City Proper',
            'Integrated Jeepney Terminal',
            'Ampayon Triangle Terminal',
            'Provincial Capitol',
        ];

        return [
            'answer' => "When no direct route exists, these are the best transfer hubs in your current dataset:\n\n- ".
                implode("\n- ", $hubs).
                "\n\nShare your exact origin and destination and I will suggest a specific transfer sequence.",
        ];
    }

    protected function answerViaOpenAi(string $message): ?string
    {
        $apiKey = (string) config('services.openai.api_key');
        if ($apiKey === '') {
            return null;
        }

        $model = (string) config('services.openai.model', 'gpt-4o-mini');

        $routes = Route::active()->orderBy('route_number')->pluck('route_number')->implode(', ');
        $popular = Destination::popular()->active()->limit(20)->pluck('name')->implode(', ');

        $systemPrompt = "You are PinPoint Assistant for Butuan City transport and tourism.\n".
            "Use only the local system context below; do not invent routes.\n".
            "If uncertain, clearly say data is unavailable.\n".
            "Keep answers concise, practical, and commuter-friendly.\n\n".
            "Known active routes: {$routes}\n".
            "Known popular destinations: {$popular}";

        try {
            $response = Http::withToken($apiKey)
                ->timeout(20)
                ->post('https://api.openai.com/v1/chat/completions', [
                    'model' => $model,
                    'messages' => [
                        ['role' => 'system', 'content' => $systemPrompt],
                        ['role' => 'user', 'content' => $message],
                    ],
                    'temperature' => 0.2,
                ]);
        } catch (\Throwable $e) {
            return null;
        }

        if (!$response->ok()) {
            return null;
        }

        $content = $response->json('choices.0.message.content');
        if (!is_string($content) || trim($content) === '') {
            return null;
        }

        return trim($content);
    }

    protected function findDestination(string $input): ?Destination
    {
        $trimmed = trim($input);

        $destination = Destination::where('name', $trimmed)
            ->orWhere('slug', Str::slug($trimmed))
            ->active()
            ->first();

        if ($destination) {
            return $destination;
        }

        return Destination::where('name', 'like', "%{$trimmed}%")
            ->active()
            ->first();
    }

    protected function extractTwoDestinationsFromMessage(string $message): ?array
    {
        $lower = Str::lower($message);
        $all = Destination::active()->get(['name']);
        $matched = [];

        foreach ($all as $destination) {
            $name = Str::lower($destination->name);
            if (Str::contains($lower, $name)) {
                $matched[] = $destination->name;
            }
        }

        $matched = array_values(array_unique($matched));
        if (count($matched) >= 2) {
            return [$matched[0], $matched[1]];
        }

        if (preg_match('/([a-z0-9\s\.\-]+)\s+to\s+([a-z0-9\s\.\-]+)/i', $message, $m)) {
            return [trim($m[1]), trim($m[2])];
        }

        return null;
    }
}

