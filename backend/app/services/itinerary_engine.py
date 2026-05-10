import io
from reportlab.lib.pagesizes import letter
from reportlab.pdfgen import canvas


def generate_itinerary(payload, spots):
    budget = float(payload.get("budget", 0))
    preferred = payload.get("preferred_categories", [])
    filtered = [s for s in spots if not preferred or s["category"] in preferred]
    filtered.sort(key=lambda s: float(s["average_cost"]))

    picked = []
    total_cost = 0.0
    for spot in filtered:
        cost = float(spot["average_cost"])
        if total_cost + cost <= budget:
            picked.append(spot)
            total_cost += cost

    day_plan = []
    current_time = 9
    for idx, spot in enumerate(picked):
        day_plan.append(
            {
                "order": idx + 1,
                "spot": spot["name"],
                "transport": payload.get("preferred_transport", "PUJ"),
                "stay_hours": 2,
                "time_window": f"{current_time:02d}:00-{current_time + 2:02d}:00",
            }
        )
        current_time += 2
    return {
        "summary": "AI-generated Butuan itinerary brochure",
        "total_cost": round(total_cost, 2),
        "days": [{"day": 1, "activities": day_plan}],
    }


def itinerary_to_pdf_bytes(itinerary):
    buffer = io.BytesIO()
    pdf = canvas.Canvas(buffer, pagesize=letter)
    pdf.drawString(72, 760, itinerary["summary"])
    y = 730
    for day in itinerary["days"]:
        pdf.drawString(72, y, f"Day {day['day']}")
        y -= 20
        for item in day["activities"]:
            line = f"{item['order']}. {item['spot']} ({item['time_window']}) via {item['transport']}"
            pdf.drawString(88, y, line)
            y -= 18
    pdf.drawString(72, y - 8, f"Estimated total cost: PHP {itinerary['total_cost']}")
    pdf.save()
    buffer.seek(0)
    return buffer.read()
