import json
from flask import Blueprint, current_app, jsonify, request, send_file

from app.db import query_all, get_db
from app.services.chatbot import answer_question
from app.services.fare_engine import calculate_fare
from app.services.geoapify import get_distance_and_time
from app.services.itinerary_engine import generate_itinerary, itinerary_to_pdf_bytes

api_bp = Blueprint("api", __name__, url_prefix="/api")


@api_bp.get("/routes")
def list_routes():
    routes = query_all("SELECT code, vehicle_type, stops_json FROM routes ORDER BY code")
    for route in routes:
        route["stops"] = json.loads(route.pop("stops_json"))
    return jsonify(routes)


@api_bp.post("/fare/calculate")
def fare_calculate():
    payload = request.get_json() or {}
    waypoints = payload.get("waypoints", [])
    vehicle_type = payload.get("vehicle_type", "PUJ")
    metric = get_distance_and_time(current_app.config, waypoints)
    fare_rule = query_all("SELECT base_fare, per_km FROM fare_matrix WHERE vehicle_type = ?", (vehicle_type,))
    if not fare_rule:
        return jsonify({"error": "Unknown vehicle type"}), 400
    fare = calculate_fare(metric["distance_km"], fare_rule[0])
    return jsonify({**metric, "vehicle_type": vehicle_type, "fare": fare})


@api_bp.post("/chat")
def chat():
    payload = request.get_json() or {}
    message = payload.get("message", "")
    context = {
        "routes": query_all("SELECT code FROM routes ORDER BY code"),
        "tourism_spots": query_all("SELECT name FROM tourism_spots ORDER BY name"),
    }
    return jsonify({"reply": answer_question(message, context)})


@api_bp.post("/itinerary/generate")
def itinerary_generate():
    payload = request.get_json() or {}
    spots = query_all(
        "SELECT name, category, open_time, close_time, average_cost, lat, lng FROM tourism_spots ORDER BY name"
    )
    itinerary = generate_itinerary(payload, spots)
    get_db().execute(
        "INSERT INTO itinerary_history(request_json, response_json) VALUES(?, ?)",
        (json.dumps(payload), json.dumps(itinerary)),
    )
    get_db().commit()
    return jsonify(itinerary)


@api_bp.post("/itinerary/pdf")
def itinerary_pdf():
    payload = request.get_json() or {}
    spots = query_all(
        "SELECT name, category, open_time, close_time, average_cost, lat, lng FROM tourism_spots ORDER BY name"
    )
    itinerary = generate_itinerary(payload, spots)
    pdf_bytes = itinerary_to_pdf_bytes(itinerary)
    from io import BytesIO

    return send_file(
        BytesIO(pdf_bytes),
        mimetype="application/pdf",
        as_attachment=True,
        download_name="pinpoint-itinerary.pdf",
    )
