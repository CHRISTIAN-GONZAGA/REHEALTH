import json
from app.db import get_db


def seed_default_data():
    db = get_db()
    routes = [
        ("R1", "PUJ", ["City Proper", "Bancasi Airport", "Robinsons"]),
        ("R2", "PUJ", ["Integrated Terminal", "City Proper", "Capitol"]),
        ("R3", "PUJ", ["Ampayon", "SM Butuan", "City Proper"]),
        ("R4", "PUJ", ["Libertad", "City Proper", "Bancasi Airport"]),
        ("R5", "PUJ", ["Doongan", "City Proper", "Ampayon"]),
        ("R6", "PUJ", ["Capitol", "City Proper", "Buenavista Road"]),
        ("R7", "PUJ", ["Golden Ribbon", "City Proper", "Capitol"]),
    ]
    for code, vehicle_type, stops in routes:
        db.execute(
            "INSERT OR IGNORE INTO routes(code, vehicle_type, stops_json) VALUES(?,?,?)",
            (code, vehicle_type, json.dumps(stops)),
        )

    fare_rows = [("PUJ", 13.0, 1.5), ("Tricycle", 20.0, 2.0), ("Taxi", 50.0, 13.5)]
    for row in fare_rows:
        db.execute(
            "INSERT OR IGNORE INTO fare_matrix(vehicle_type, base_fare, per_km) VALUES(?,?,?)",
            row,
        )

    zones = [("Zone A", 20.0), ("Zone B", 25.0), ("Zone C", 30.0)]
    for zone in zones:
        db.execute("INSERT OR IGNORE INTO tricycle_zones(zone_name, base_fare) VALUES(?,?)", zone)

    spots = [
        ("Guingona Park", "Park", "08:00", "20:00", 0, 8.9498, 125.5433),
        ("National Museum Butuan", "Museum", "09:00", "17:00", 100, 8.9513, 125.5415),
        ("Bood Promontory", "Historical", "08:00", "18:00", 150, 8.9792, 125.6058),
        ("Delta Discovery Park", "Adventure", "08:00", "17:00", 350, 8.9058, 125.5146),
    ]
    for spot in spots:
        db.execute(
            """
            INSERT OR IGNORE INTO tourism_spots
            (name, category, open_time, close_time, average_cost, lat, lng)
            VALUES(?,?,?,?,?,?,?)
            """,
            spot,
        )
    db.commit()
