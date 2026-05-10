def answer_question(message, context):
    routes = context.get("routes", [])
    tourism = context.get("tourism_spots", [])
    text = message.lower()

    if "route" in text or "jeep" in text:
        return f"Available PUJ routes: {', '.join([r['code'] for r in routes])}."
    if "tour" in text or "attraction" in text:
        return "Suggested spots: " + ", ".join([s["name"] for s in tourism[:4]])
    if "fare" in text:
        return "Use the fare calculator module. Base fares are loaded from the system fare matrix."
    return "I can help with route options, fare planning, and tourism itinerary suggestions based on PINPOINT data."
