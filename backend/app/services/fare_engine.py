def calculate_fare(distance_km, fare_rule):
    return round(float(fare_rule["base_fare"]) + distance_km * float(fare_rule["per_km"]), 2)
