from app.services.fare_engine import calculate_fare


def test_calculate_fare():
    rule = {"base_fare": 13.0, "per_km": 1.5}
    assert calculate_fare(5, rule) == 20.5
