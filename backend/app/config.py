import os
from dotenv import load_dotenv

load_dotenv()


class Config:
    SECRET_KEY = os.getenv("FLASK_SECRET_KEY", "dev-secret")
    GEOAPIFY_API_KEY = os.getenv("GEOAPIFY_API_KEY", "")
    GEOAPIFY_BASE_URL = "https://api.geoapify.com/v1/routing"
    DATABASE_PATH = os.getenv("SQLITE_DB_PATH", "backend/pinpoint.db")
    CORS_ORIGINS = os.getenv("CORS_ORIGINS", "http://localhost:5173").split(",")
    SOCKET_CORS_ORIGINS = os.getenv("SOCKET_CORS_ORIGINS", "http://localhost:5173").split(",")
