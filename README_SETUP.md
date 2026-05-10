# PINPOINT Setup and Run Guide (Windows / XAMPP)

This guide is based on the current project code and config in this repository.

## 1) What stack is actually running now

- Primary app: **Laravel 12 + Vite + SQLite** (this is the system used by your current routes and UI)
- Main web/API routes are in `routes/web.php`
- Main transport logic is in `app/Http/Controllers/TripController.php`
- Seeder with predefined routes is in `database/seeders/PinPointSeeder.php`

There is also a separate `backend/` + `frontend/` Python/React scaffold in this repo, but your active production flow is the Laravel app above.

## 2) Prerequisites

- PHP 8.2+
- Composer
- Node.js + npm
- SQLite (file-based, already supported)

## 3) First-time install

From project root:

```powershell
cd C:\xampp\htdocs\PinPoint
composer install
npm install
```

## 4) Environment file (.env)

Create `.env` from `.env.example` if it does not exist:

```powershell
copy .env.example .env
```

Generate Laravel app key:

```powershell
php artisan key:generate
```

### 4.1 Minimum `.env` (SQLite + local run)

Use at least these values:

```env
APP_NAME=PinPoint
APP_ENV=local
APP_KEY=base64:GENERATED_BY_ARTISAN
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=sqlite
DB_DATABASE=database/database.sqlite

SESSION_DRIVER=database
QUEUE_CONNECTION=database
CACHE_STORE=database

GEOAPIFY_API_KEY=
MAPBOX_ACCESS_TOKEN=
MAP_PROVIDER=mapbox

GOOGLE_CLIENT_ID=
GOOGLE_CLIENT_SECRET=
GOOGLE_REDIRECT_URI=http://localhost:8000/auth/google/callback

OPENAI_API_KEY=
OPENAI_MODEL=gpt-4o-mini
```

### 4.2 Where to paste API keys

- `GEOAPIFY_API_KEY=...`
  - Used by trip distance/routing enhancements and Geoapify proxy endpoints.
- `MAPBOX_ACCESS_TOKEN=...`
  - Used by frontend map overlay config (`resources/views/layouts/app.blade.php` + `resources/js/pinpoint.js`).
- `MAP_PROVIDER=geoapify` (optional)
  - If set, the UI prefers Geoapify tile maps first; otherwise it prefers Mapbox and falls back to Geoapify when Mapbox token is missing.
- `GOOGLE_CLIENT_ID=...` and `GOOGLE_CLIENT_SECRET=...`
  - Used by Socialite login (`AuthController`).
- `GOOGLE_REDIRECT_URI=http://localhost:8000/auth/google/callback`
  - Must match your Google Cloud OAuth redirect URI exactly.
- `OPENAI_API_KEY=...`
  - Optional GPT knowledge fallback for `POST /api/chat`.
- `OPENAI_MODEL=gpt-4o-mini`
  - Optional model override for chatbot fallback.

## 5) Database setup

If `database/database.sqlite` is missing, create it:

```powershell
type nul > database\database.sqlite
```

Then run:

```powershell
php artisan migrate
php artisan db:seed --class=PinPointSeeder
```

Notes:
- Predefined PUJ routes (R1-R7) are seeded from `database/seeders/PinPointSeeder.php`.
- Tricycle mapping is currently city-wide in your seeder (zone attached to all destinations).

## 6) Launch the app

Use two terminals from project root.

Terminal 1:

```powershell
php artisan serve
```

Terminal 2:

```powershell
npm run dev
```

Open:
- `http://localhost:8000`

## 7) Verify core features quickly

### 7.1 Trip planning / vehicle suggestion API

Endpoint:
- `POST /api/trip/plan`

Example body:

```json
{
  "from": "City Proper",
  "to": "Bancasi Airport"
}
```

Expected:
- `success: true`
- `suggestions` includes possible `jeepney`, `tricycle`, and/or `taxi` options depending on mapping/distance.

### 7.2 Other APIs

- `GET /api/autocomplete?q=ban`
- `POST /api/chat` with `{ "message": "How do I get from City Proper to Ampayon?" }`
- `GET /api/vehicles`
- Geoapify proxy:
  - `GET /api/geoapify/autocomplete?text=Butuan`
  - `GET /api/geoapify/geocode?text=Butuan City`
  - `GET /api/geoapify/reverse?lat=8.95&lon=125.54`
  - `GET /api/geoapify/route?from_lat=8.95&from_lon=125.54&to_lat=8.96&to_lon=125.55&mode=drive`

## 8) Optional: Google login setup

In Google Cloud Console (OAuth Web app):
- Authorized JavaScript origins:
  - `http://localhost:8000`
- Authorized redirect URIs:
  - `http://localhost:8000/auth/google/callback`

Then fill:
- `GOOGLE_CLIENT_ID`
- `GOOGLE_CLIENT_SECRET`
- `GOOGLE_REDIRECT_URI`

## 9) Common issues

- **`Class ... not found`**: run `composer dump-autoload`
- **Frontend not updating**: confirm `npm run dev` is running
- **No route suggestions**: reseed data with `php artisan db:seed --class=PinPointSeeder`
- **Geoapify not working**: check `GEOAPIFY_API_KEY` and run `php artisan config:clear`
- **Google login fails**: redirect URI mismatch in Google console vs `.env`

## 10) Useful commands

```powershell
php artisan config:clear
php artisan cache:clear
php artisan route:list
php artisan test
```

## 11) Security reminder

- Never commit real API keys or secrets to git.
- Keep `.env` local/private.
