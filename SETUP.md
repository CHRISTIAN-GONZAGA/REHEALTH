# PinPoint Setup Guide

## Quick Start

1. **Install Dependencies**
   ```bash
   composer install
   npm install
   ```

2. **Configure Environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

3. **Setup Database**
   ```bash
   php artisan migrate
   php artisan db:seed --class=PinPointSeeder
   ```

4. **Build Assets**
   ```bash
   npm run build
   ```

5. **Start Server**
   ```bash
   php artisan serve
   ```

## Database Seeding

The `PinPointSeeder` creates:
- 7 routes (R1-R7) with complete information
- 15+ destinations including popular locations
- Route-destination mappings based on Butuan City transport ordinance

## API Integration (Optional)

To enable map features and enhanced autocomplete:

1. **Google Maps API**
   - Get API key from [Google Cloud Console](https://console.cloud.google.com/)
   - Add to `.env`: `GOOGLE_MAPS_API_KEY=your_key`

2. **Mapbox (Alternative)**
   - Get access token from [Mapbox](https://www.mapbox.com/)
   - Add to `.env`: `MAPBOX_ACCESS_TOKEN=your_token`

3. **Update JavaScript**
   - Edit `resources/js/pinpoint.js` to initialize map with your API key
   - Add map initialization code in the `initMap()` function

## Troubleshooting

### PHP Version Issue
If you encounter PHP version errors:
- The application structure is complete and can work with PHP 8.2+
- For full Laravel 12 compatibility, upgrade to PHP 8.4
- Alternatively, downgrade Laravel to version 11 in `composer.json`

### Database Issues
- Ensure SQLite file exists: `database/database.sqlite`
- Or configure MySQL/PostgreSQL in `.env`

### Asset Compilation
- Run `npm install` if node_modules are missing
- Use `npm run dev` for development with hot reloading

## Testing the Application

1. Visit `http://localhost:8000` - Should see splash screen
2. After 3 seconds, redirects to home page
3. Try searching for destinations:
   - "Bancasi Airport"
   - "Provincial Capitol"
   - "Ampayon"
4. Click on popular destination cards
5. View routes at `/routes`
6. Check safety information at `/safety`

## Next Steps

- Add your API keys for map integration
- Customize routes and destinations in the seeder
- Add real-time tracking (requires GPS integration)
- Implement traffic alerts (requires traffic API)

