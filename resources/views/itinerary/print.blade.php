<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $itinerary['title'] ?? 'PinPoint Itinerary Brochure' }}</title>
    <style>
        :root {
            --ink: #0f172a;
            --muted: #475569;
            --brand: #0ea5e9;
            --brand-soft: #e0f2fe;
            --card: #ffffff;
            --paper: #f1f5f9;
        }

        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: "Segoe UI", Arial, sans-serif;
            color: var(--ink);
            background: linear-gradient(180deg, #dbeafe 0%, #f8fafc 100%);
        }

        .page {
            max-width: 1024px;
            margin: 0 auto;
            padding: 24px;
        }

        .print-btn {
            margin: 0 0 14px;
            padding: 10px 14px;
            border: 0;
            border-radius: 8px;
            background: #111827;
            color: #fff;
            cursor: pointer;
            font-weight: 600;
        }

        .brochure {
            background: var(--card);
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 18px 60px rgba(15, 23, 42, 0.14);
        }

        .hero {
            position: relative;
            padding: 26px;
            color: #e2e8f0;
            background:
                radial-gradient(circle at 5% 10%, rgba(34, 211, 238, 0.45), transparent 40%),
                radial-gradient(circle at 90% 80%, rgba(167, 139, 250, 0.35), transparent 35%),
                linear-gradient(135deg, #020617 0%, #0f172a 45%, #1e293b 100%);
        }

        .hero:after {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(120deg, rgba(255,255,255,0.06), transparent 45%, rgba(255,255,255,0.04));
            pointer-events: none;
        }

        .hero-kicker {
            font-size: 11px;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: #7dd3fc;
            margin: 0 0 8px;
            position: relative;
            z-index: 1;
        }

        .hero h1 {
            margin: 0;
            font-size: 34px;
            line-height: 1.1;
            position: relative;
            z-index: 1;
        }

        .hero p {
            margin: 10px 0 0;
            font-size: 14px;
            max-width: 760px;
            position: relative;
            z-index: 1;
            color: #cbd5e1;
        }

        .content {
            padding: 20px;
            background: linear-gradient(180deg, #f8fafc, #ffffff);
        }

        h2, h3 {
            margin: 0;
            color: #0f172a;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 10px;
            margin-bottom: 14px;
        }

        .stat {
            border-radius: 12px;
            border: 1px solid #dbeafe;
            background: linear-gradient(180deg, #f0f9ff, #ffffff);
            padding: 10px;
        }

        .stat .label {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #0369a1;
        }

        .stat .value {
            margin-top: 6px;
            font-size: 16px;
            font-weight: 700;
            color: #0f172a;
        }

        .quick-facts {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 10px;
            margin-bottom: 14px;
        }

        .chip {
            border-radius: 999px;
            border: 1px solid #cbd5e1;
            background: #fff;
            padding: 8px 10px;
            font-size: 12px;
            color: #1e293b;
        }

        .gallery {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 10px;
            margin-bottom: 16px;
        }

        .gallery-item {
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid #e2e8f0;
            background: #fff;
        }

        .gallery img {
            width: 100%;
            height: 150px;
            object-fit: cover;
            display: block;
        }

        .gallery-caption {
            font-size: 11px;
            color: var(--muted);
            padding: 7px 9px;
        }

        .day-card {
            margin-top: 12px;
            border-radius: 14px;
            border: 1px solid #dbeafe;
            background: #ffffff;
            overflow: hidden;
        }

        .day-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 11px 13px;
            border-bottom: 1px solid #e2e8f0;
            background: linear-gradient(180deg, #f8fafc, #f1f5f9);
        }

        .day-theme {
            font-size: 18px;
            font-weight: 700;
        }

        .day-window {
            font-size: 12px;
            color: var(--muted);
        }

        .timeline {
            padding: 12px;
        }

        .leg {
            position: relative;
            margin-bottom: 10px;
            padding: 10px 10px 10px 14px;
            border: 1px solid #e2e8f0;
            border-left: 4px solid var(--brand);
            border-radius: 10px;
            background: #ffffff;
        }

        .leg:last-child { margin-bottom: 0; }

        .leg-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 8px;
        }

        .leg-route {
            font-size: 13px;
            font-weight: 600;
            color: #0f172a;
        }

        .badge {
            font-size: 11px;
            border-radius: 999px;
            padding: 3px 8px;
            background: var(--brand-soft);
            color: #075985;
            border: 1px solid #7dd3fc;
            white-space: nowrap;
        }

        .leg-note {
            margin-top: 6px;
            color: #334155;
            font-size: 12px;
        }

        .leg-metrics {
            margin-top: 7px;
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 6px;
            font-size: 12px;
            color: var(--muted);
        }

        .experience {
            margin-top: 6px;
            border-radius: 8px;
            border: 1px dashed #cbd5e1;
            background: #f8fafc;
            padding: 6px 8px;
            font-size: 12px;
            color: #334155;
        }

        .notes-grid {
            margin-top: 16px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }

        .notes-card {
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            background: #ffffff;
            padding: 12px;
        }

        .notes-card h3 {
            font-size: 14px;
            margin-bottom: 8px;
            color: #0f172a;
        }

        .notes-card ul {
            margin: 0;
            padding-left: 18px;
            color: #334155;
            font-size: 12px;
            line-height: 1.5;
        }

        .footer {
            margin-top: 14px;
            text-align: center;
            color: #64748b;
            font-size: 11px;
        }

        @media (max-width: 900px) {
            .stats-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .quick-facts { grid-template-columns: 1fr; }
            .gallery { grid-template-columns: 1fr; }
            .notes-grid { grid-template-columns: 1fr; }
            .hero h1 { font-size: 28px; }
        }

        @media print {
            body { background: #fff; }
            .print-btn { display: none; }
            .page { max-width: none; padding: 0; }
            .brochure { box-shadow: none; border-radius: 0; }
            .day-card { page-break-inside: avoid; }
        }
    </style>
</head>
<body>
    <div class="page">
        <button class="print-btn" onclick="window.print()">Print / Save as PDF</button>
        <article class="brochure">
            <section class="hero">
                <p class="hero-kicker">PinPoint AI Brochure</p>
                <h1>{{ $itinerary['title'] ?? 'PinPoint Itinerary Brochure' }}</h1>
                <p>{{ $itinerary['summary'] ?? '' }}</p>
            </section>

            <section class="content">
                <div class="stats-grid">
                    <div class="stat">
                        <div class="label">Budget</div>
                        <div class="value">PHP {{ number_format((float) ($itinerary['budget'] ?? 0), 2) }}</div>
                    </div>
                    <div class="stat">
                        <div class="label">Estimated Cost</div>
                        <div class="value">PHP {{ number_format((float) ($itinerary['estimated_cost'] ?? 0), 2) }}</div>
                    </div>
                    <div class="stat">
                        <div class="label">Duration</div>
                        <div class="value">{{ $itinerary['duration_days'] ?? count($itinerary['days'] ?? []) }} day(s)</div>
                    </div>
                    <div class="stat">
                        <div class="label">Daily Window</div>
                        <div class="value">{{ $itinerary['daily_window'] ?? '09:00-18:00' }}</div>
                    </div>
                </div>

                <div class="quick-facts">
                    <div class="chip">Style: <strong>{{ $itinerary['travel_style'] ?? 'Balanced' }}</strong></div>
                    <div class="chip">Group: <strong>{{ $itinerary['group_type'] ?? 'Solo' }}</strong></div>
                    <div class="chip">Transport: <strong>{{ $itinerary['recommended_transport'] ?? 'Auto' }}</strong></div>
                </div>

                @if(!empty($itinerary['image_gallery']))
                    <div class="gallery">
                        @foreach($itinerary['image_gallery'] as $image)
                            <div class="gallery-item">
                                <img src="{{ $image['url'] }}" alt="{{ $image['title'] ?? 'Itinerary image' }}">
                                <div class="gallery-caption">{{ $image['title'] ?? '' }}</div>
                            </div>
                        @endforeach
                    </div>
                @endif

                @foreach(($itinerary['days'] ?? []) as $day)
                    <section class="day-card">
                        <header class="day-head">
                            <div class="day-theme">Day {{ $day['day'] }} - {{ $day['theme'] ?? 'City Plan' }}</div>
                            <div class="day-window">{{ $day['day_window'] ?? '' }}</div>
                        </header>
                        <div class="timeline">
                            @foreach(($day['activities'] ?? []) as $activity)
                                <article class="leg">
                                    <div class="leg-top">
                                        <div class="leg-route">
                                            {{ $activity['order'] }}. {{ $activity['from'] }} to {{ $activity['to'] }}
                                        </div>
                                        <span class="badge">{{ $activity['transport'] }}</span>
                                    </div>
                                    <div class="leg-note">{{ $activity['route_hint'] ?? '' }}</div>
                                    <div class="leg-metrics">
                                        <span>{{ $activity['time_window'] ?? '' }}</span>
                                        <span>Fare est: PHP {{ number_format((float) ($activity['fare_estimate'] ?? 0), 2) }}</span>
                                    </div>
                                    @if(!empty($activity['experience_note']))
                                        <div class="experience">{{ $activity['experience_note'] }}</div>
                                    @endif
                                </article>
                            @endforeach
                        </div>
                    </section>
                @endforeach

                @if(!empty($itinerary['budget_tips']) || !empty($itinerary['trip_notes']))
                    <section class="notes-grid">
                        <div class="notes-card">
                            <h3>Budget Tips</h3>
                            <ul>
                                @foreach(($itinerary['budget_tips'] ?? []) as $tip)
                                    <li>{{ $tip }}</li>
                                @endforeach
                            </ul>
                        </div>
                        <div class="notes-card">
                            <h3>Trip Notes</h3>
                            <ul>
                                @foreach(($itinerary['trip_notes'] ?? []) as $note)
                                    <li>{{ $note }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </section>
                @endif

                <p class="footer">Generated by PinPoint AI Itinerary Planner • Optimized for printing or PDF export</p>
            </section>
        </article>
    </div>
</body>
</html>
