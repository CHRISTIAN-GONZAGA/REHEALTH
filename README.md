# PinPoint - Butuan City Commuter Guide

A web-based application to assist commuters in navigating Butuan City efficiently by showing real-time jeepney availability, suggesting optimal routes based on city-specific PUJ routes (R1-R7), displaying traffic conditions, and tracking approaching vehicles.

## Features

1. **Splash Screen** - Animated globe zooming into Butuan City
2. **Trip Planner** - Input origin and destination to find optimal routes
3. **Route Suggestions** - Smart matching of destinations to R1-R7 routes
4. **Common Destinations** - Quick access to popular locations
5. **Route Database** - Complete information for all routes
6. **Fare Estimator** - Calculate estimated fare based on route
7. **Safety & Complaints** - Information on commuter rights and complaint procedures
8. **Autocomplete** - Location name autocomplete for easy input

## Service Area

Butuan City, Agusan del Norte, 8600

## Requirements

- **PHP** >= 8.2
- **Composer**
- **Node.js & npm**
- **SQLite** (default, already configured) or **MySQL/PostgreSQL**
- **XAMPP** (for local PHP/Apache/MySQL on Windows – optional but recommended)

> **Note:** Some older global tools on Windows (like a globally installed `phpunit` or PowerShell’s script execution policy) can conflict with this project. The instructions below use the Laravel-provided tooling and are safe on Windows.

## Installation & Setup

1. **Clone or open the project directory**

   In PowerShell or CMD:

   ```bash
   cd C:\xampp\htdocs\PinPoint
   ```

2. **Install PHP dependencies**

   ```bash
   composer install
   ```

3. **Install Node.js dependencies**

   If you are in **PowerShell** and get an execution policy error for `npm`, you can either:

   - Open **Command Prompt (CMD)** and run the same commands there, or
   - Temporarily relax the policy (run PowerShell as Administrator and execute `Set-ExecutionPolicy RemoteSigned` once).

   Then install dependencies:

   ```bash
   npm install
   ```

4. **Create your `.env` file**

   - On **Windows (PowerShell/CMD)**:

     ```bash
     copy .env.example .env
     ```

   - On **Linux/macOS**:

     ```bash
     cp .env.example .env
     ```

5. **Generate the application key**

   ```bash
   php artisan key:generate
   ```

6. **Run database migrations**

   By default the app uses the SQLite file under `database/database.sqlite`. If you prefer MySQL/PostgreSQL, update `.env` first (see **Database Configuration** below), then run:

   ```bash
   php artisan migrate
   ```

7. **Seed the database with routes and destinations**

   This populates the R1–R7 routes and the common destinations mapping:

   ```bash
   php artisan db:seed --class=PinPointSeeder
   ```

8. **Run the frontend build tools**

   For **development** (recommended while coding):

   ```bash
   npm run dev
   ```

   This starts the Vite dev server and rebuilds CSS/JS on save.

   For a **production build**:

   ```bash
   npm run build
   ```

9. **Start the Laravel development server**

   In another terminal window (or tab), from the project root:

   ```bash
   php artisan serve
   ```

   Then open your browser and visit:

   - `http://localhost:8000` → Splash screen (auto-redirects to Home)
   - `http://127.0.0.1:8000` also works

## Configuration

### API Keys

The core trip planner, route matching (R1–R7), autocomplete, and basic distance/ETA estimates all work **entirely from the local database** and do **not** require any external API keys.

External APIs are used only for enhancements:

- **Geoapify Routing API** – Free‑tier friendly distance & time between origin and destination, used to:
  - Show how many **kilometers** separate two destinations.
  - Refine trip **ETA**.
  - Power the **Taxi** fare estimator (₱50 start + ₱13.50/km).
- **Google OAuth (Login)** – Used only for sign‑in with Google to:
  - Save per‑user favorite destinations / common places.
  - Personalize the experience across sessions.

#### Geoapify (Distance / ETA)

1. Sign up at Geoapify and create a project.
2. Get your API key and add it to `.env`:

```env
GEOAPIFY_API_KEY=your_geoapify_key_here
```

3. Clear config cache:

```bash
php artisan config:clear
```

The app will then:

- Call the **Geoapify Routing API** server‑side to get distance in meters and time in seconds.
- Use those values in:
  - `POST /api/trip/plan` response (`distance.distance_meters`, `distance.distance_text`, `duration_*`).
  - The homepage UI to display `X.X km` between locations.
  - The **Taxi** suggestion to compute its meter‑based fare.

If `GEOAPIFY_API_KEY` is missing or the request fails, the app falls back to a local heuristic estimate so it still works without any external services.

#### Google Login (Optional, for favorites)

1. Create a Google Cloud project and OAuth 2.0 Web Client.
2. In the Google console, set:
   - Authorized JavaScript origin: `http://localhost:8000`
   - Authorized redirect URI: `http://localhost:8000/auth/google/callback`
3. Put the client credentials into `.env`:

```env
GOOGLE_CLIENT_ID=your_google_oauth_client_id
GOOGLE_CLIENT_SECRET=your_google_oauth_client_secret
GOOGLE_REDIRECT_URI=http://localhost:8000/auth/google/callback
```

With this configured:

- `/login` shows a cinematic **“Continue with Google”** button.
- After signing in, the app stores the user in the local database and tracks which destinations they use most, so common places can be surfaced to that user later.

### Database Configuration

The application uses **SQLite** by default (see `database/database.sqlite`). No additional server setup is required for local testing.

To use **MySQL** (example configuration) or **PostgreSQL**, update your `.env` file accordingly:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=pinpoint
DB_USERNAME=root
DB_PASSWORD=
```

## Routes

- `/` - Splash screen (auto-redirects to home after 3 seconds)
- `/home` - Homepage with trip planner
- `/routes` - List of all jeepney routes (R1-R7)
- `/routes/{routeNumber}` - Detailed route information
- `/safety` - Safety information and complaint procedures

## API Endpoints

- `POST /api/trip/plan` – Plan a trip (JSON `{ "from": "City Proper", "to": "Bancasi Airport" }`)
  - Uses the local R1–R7 mapping plus optional Geoapify distances.
  - Returns **jeepney**, **tricycle** (zone-based), and **Taxi** options when distance is known.
- `GET /api/autocomplete?q={query}` – Get location autocomplete suggestions from the local destinations table
- `POST /api/chat` – Ask the **PinPoint Assistant** questions like “How do I get from Bancasi Airport to Provincial Capitol?”
- `GET /api/vehicles` – Vehicle tracking hook (currently returns an empty list but is ready for future GPS/WebSocket data)

These APIs are JSON-only and are safe to call from future Android/iOS apps.

---

## Quick start – run PinPoint with APIs & AI Assistant

The steps below assume **Windows + SQLite** (no MySQL needed). You can adapt paths for Linux/macOS.

### 1. Open the project and install dependencies

In PowerShell or CMD:

```bash
cd C:\PinPoint

composer install
npm install
```

### 2. Create `.env` and app key

```bash
copy .env.example .env
php artisan key:generate
```

By default, `.env` is already configured for **SQLite**:

```env
DB_CONNECTION=sqlite
DB_DATABASE=database/database.sqlite
```

If `database/database.sqlite` does not exist, create an empty file there (right‑click → New → Text Document → rename to `database.sqlite` with no extension).

### 3. Run migrations and seed PinPoint data

From the project root:

```bash
php artisan migrate
php artisan db:seed --class=PinPointSeeder
```

This will create:

- All base tables
- Destinations (landmarks, terminals, barangays)
- Jeepney routes R1–R7 and their stop lists
- Destination ↔ route mappings
- Tricycle zones and their basic mappings

> You can safely re-run `PinPointSeeder` – it is **idempotent** and will update existing rows instead of duplicating them.

### 4. (Optional but recommended) Configure distance & map APIs

1. **Geoapify Routing API** – for better distance/ETA and taxi fare:

   ```env
   GEOAPIFY_API_KEY=your_geoapify_key_here
   ```

2. **Mapbox GL JS** – for live map & route overlay:

   ```env
   MAPBOX_ACCESS_TOKEN=your_mapbox_token_here
   MAP_PROVIDER=mapbox
   ```

3. Clear config cache:

   ```bash
   php artisan config:clear
   ```

If these keys are missing, the app still works; it just uses heuristic distance and shows a static “map offline” placeholder.

### 5. (Optional) Enable Google Login for favorites

Configure Google OAuth as described earlier (`GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET`, `GOOGLE_REDIRECT_URI`). This is not required for the APIs or AI assistant to work.

### 6. Build frontend assets

For development:

```bash
npm run dev
```

For production:

```bash
npm run build
```

### 7. Start the Laravel server

```bash
php artisan serve
```

Then open:

- `http://localhost:8000` – Splash screen → Home

The homepage includes:

- Trip planner form (text-only locations)
- Route suggestions (jeepney, tricycle, taxi)
- Bottom-right **PinPoint Assistant** chat widget

---

## Using the APIs & AI Assistant

### Test APIs quickly (for future mobile apps)

From another terminal (or tools like Postman/Insomnia):

```bash
curl -X POST http://localhost:8000/api/trip/plan ^
  -H "Content-Type: application/json" ^
  -d "{\"from\":\"City Proper\",\"to\":\"Bancasi Airport\"}"
```

```bash
curl "http://localhost:8000/api/autocomplete?q=Bancasi"
```

```bash
curl -X POST http://localhost:8000/api/chat ^
  -H "Content-Type: application/json" ^
  -d "{\"message\":\"How do I get from Bancasi Airport to Provincial Capitol?\"}"
```

The responses from these endpoints are exactly what a future Android/iOS client would consume.

### Using the AI Assistant from the browser

1. Go to `http://localhost:8000/home`.
2. On mobile, tap the **PinPoint Assistant** bar at the bottom; on desktop, the side panel is visible on the right.
3. Ask questions such as:
   - “How do I get from Bancasi Airport to Provincial Capitol?”
   - “Estimated fare from City Proper to Ampayon?”
   - “Which routes go to Santo Niño?”

The assistant uses your **local route and destination data** (no external LLM is required) and the same business logic used by `/api/trip/plan`.

---

## Database Structure

### Routes Table
- Route number (R1-R7)
- Name and description
- Direction (Eastbound/Westbound/Both)
- Stops and landmarks
- Base fare
- Origin and destination terminals

### Destinations Table
- Location names
- Type (terminal, landmark, area, etc.)
- Popular destinations flag
- Coordinates (optional)

### Route-Destination Pivot Table
- Maps routes to destinations
- Includes stop order

## Route Mapping

The application includes a comprehensive mapping of destinations to routes:

- **Bancasi Airport**: R1, R2, R4
- **Ampayon Triangle Terminal**: R3, R5, R6
- **Integrated Jeepney Terminal**: R2, R4, R5
- **Provincial Capitol**: R6, R7
- **City Proper**: R1, R4, R5
- And more...

## Future Enhancements

- Real-time vehicle tracking via GPS/WebSockets
- Live traffic integration (Google Maps Traffic Layer, Waze)
- Dynamic fare calculation based on time of day
- Interactive map with route visualization
- Mobile app version

## Contributing

This is a community project for Butuan City commuters. Contributions are welcome!

## License

MIT License

## Support

For issues or questions, please contact the development team or file an issue in the repository.

---

**PinPoint** - Making Butuan City commutes easier, one route at a time.
