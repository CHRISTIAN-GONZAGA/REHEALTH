# PINPOINT Full-Stack Redesign (React + Flask + SQLite + WebSocket)

This implementation adds a production-oriented modular stack in two folders:

- `frontend` - React + Tailwind mobile-first UI
- `backend` - Flask REST APIs, WebSocket simulation, SQLite, AI modules

## Features Implemented

- Real-time vehicle simulation via Socket.IO with start/stop and speed controls hooks
- Route and fare APIs with Geoapify proxy/fallback logic
- AI chatbot module constrained to system data
- AI itinerary generator with budget and preference-aware planning
- Itinerary PDF export endpoint
- SQLite schema + default seed data (PUJ routes R1-R7, fare matrix, tricycle zones, tourism spots)
- Unit and integration tests for fare engine, itinerary engine, and backend health

## Folder Structure

- `backend/app/routes` - REST API endpoints
- `backend/app/services` - fare, Geoapify, chatbot, itinerary business logic
- `backend/app/simulation` - live vehicle simulation engine
- `backend/app/models` - schema and seed scripts
- `backend/tests` - unit and integration tests
- `frontend/src` - app UI, API client, modules

## Setup

### Backend

1. `cd backend`
2. `python -m venv .venv`
3. `.venv\Scripts\activate`
4. `pip install -r requirements.txt`
5. `copy .env.example .env`
6. `python run.py`

Backend runs on `http://localhost:5000`.

### Frontend

1. `cd frontend`
2. `npm install`
3. `copy .env.example .env`
4. `npm run dev`

Frontend runs on `http://localhost:5173`.

## Core Endpoints

- `GET /health`
- `GET /api/routes`
- `POST /api/fare/calculate`
- `POST /api/chat`
- `POST /api/itinerary/generate`
- `POST /api/itinerary/pdf`

## Simulation Events (Socket.IO)

- Client -> Server: `simulation:start`, `simulation:stop`
- Server -> Client: `vehicles:update`, `simulation:status`

## Testing

From `backend`:

- `pytest -q`

## Security and API Keys

- API keys are stored in backend `.env` and never exposed to frontend.
- CORS and Socket CORS are configurable via environment variables.

## Docker Notes

Use separate service containers for `backend` and `frontend`; mount `.env` at runtime and publish ports `5000` and `5173`.
