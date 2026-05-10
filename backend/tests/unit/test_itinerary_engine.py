from app.services.itinerary_engine import generate_itinerary


def test_itinerary_respects_budget():
    payload = {"budget": 100, "preferred_transport": "PUJ"}
    spots = [
        {"name": "A", "category": "Park", "average_cost": 60},
        {"name": "B", "category": "Museum", "average_cost": 80},
    ]
    itinerary = generate_itinerary(payload, spots)
    assert itinerary["total_cost"] <= 100
