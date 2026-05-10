import requests


def get_distance_and_time(config, waypoints):
    if not config["GEOAPIFY_API_KEY"] or len(waypoints) < 2:
        return {"distance_km": 3.0, "duration_min": 12.0, "source": "fallback"}

    waypoints_str = "|".join([f"{wp['lon']},{wp['lat']}" for wp in waypoints])
    response = requests.get(
        config["GEOAPIFY_BASE_URL"],
        params={
            "waypoints": waypoints_str,
            "mode": "drive",
            "apiKey": config["GEOAPIFY_API_KEY"],
        },
        timeout=10,
    )
    response.raise_for_status()
    data = response.json()
    first_leg = data["features"][0]["properties"]
    return {
        "distance_km": round(first_leg["distance"] / 1000.0, 2),
        "duration_min": round(first_leg["time"] / 60.0, 1),
        "source": "geoapify",
    }
