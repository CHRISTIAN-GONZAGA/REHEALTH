from pathlib import Path
from flask import Flask
from flask_cors import CORS
from flask_socketio import SocketIO

from app.config import Config
from app.db import close_db, get_db, query_all
from app.models.seed import seed_default_data
from app.routes.api import api_bp
from app.simulation.engine import SimulationEngine

socketio = SocketIO(cors_allowed_origins="*")
simulation_engine = SimulationEngine()


def _init_db(app):
    db_path = Path(app.config["DATABASE_PATH"])
    db_path.parent.mkdir(parents=True, exist_ok=True)
    with app.app_context():
        db = get_db()
        schema_path = Path(__file__).parent / "models" / "schema.sql"
        db.executescript(schema_path.read_text(encoding="utf-8"))
        seed_default_data()


def create_app():
    app = Flask(__name__)
    app.config.from_object(Config)

    CORS(app, resources={r"/api/*": {"origins": app.config["CORS_ORIGINS"]}})
    socketio.init_app(app, cors_allowed_origins=app.config["SOCKET_CORS_ORIGINS"])

    app.register_blueprint(api_bp)
    app.teardown_appcontext(close_db)
    _init_db(app)

    @socketio.on("simulation:start")
    def simulation_start(payload=None):
        payload = payload or {}
        count = int(payload.get("vehicle_count", 7))
        speed = float(payload.get("speed", 1.0))
        routes = query_all("SELECT code, vehicle_type, stops_json FROM routes ORDER BY code")
        simulation_engine.setup(routes, count=count)
        simulation_engine.speed = speed
        simulation_engine.start(lambda vehicles: socketio.emit("vehicles:update", vehicles))
        socketio.emit("simulation:status", {"running": True, "speed": speed, "vehicle_count": count})

    @socketio.on("simulation:stop")
    def simulation_stop():
        simulation_engine.stop()
        socketio.emit("simulation:status", {"running": False})

    @app.get("/health")
    def health():
        return {"status": "ok"}

    return app
