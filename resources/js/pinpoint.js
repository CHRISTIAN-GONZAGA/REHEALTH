// PinPoint Cinematic Frontend Initialisation

// Lightweight particle background for the global layout
function initBackgroundParticles() {
    const canvas = document.getElementById('pp-particle-canvas');
    if (!canvas) return;

    const ctx = canvas.getContext('2d');
    let width = (canvas.width = window.innerWidth);
    let height = (canvas.height = window.innerHeight);

    const particles = Array.from({ length: 70 }).map(() => ({
        x: Math.random() * width,
        y: Math.random() * height,
        vx: (Math.random() - 0.5) * 0.2,
        vy: (Math.random() - 0.5) * 0.2,
        r: 0.7 + Math.random() * 1.3,
    }));

    function render() {
        ctx.clearRect(0, 0, width, height);

        particles.forEach((p) => {
            p.x += p.vx;
            p.y += p.vy;

            if (p.x < -10) p.x = width + 10;
            if (p.x > width + 10) p.x = -10;
            if (p.y < -10) p.y = height + 10;
            if (p.y > height + 10) p.y = -10;

            const gradient = ctx.createRadialGradient(p.x, p.y, 0, p.x, p.y, p.r * 4);
            gradient.addColorStop(0, 'rgba(15, 246, 230, 0.85)');
            gradient.addColorStop(1, 'rgba(5, 11, 24, 0)');
            ctx.fillStyle = gradient;
            ctx.beginPath();
            ctx.arc(p.x, p.y, p.r * 3.2, 0, Math.PI * 2);
            ctx.fill();
        });

        requestAnimationFrame(render);
    }

    window.addEventListener('resize', () => {
        width = canvas.width = window.innerWidth;
        height = canvas.height = window.innerHeight;
    });

    render();
}

// Placeholder / hook for real map provider
let _ppMap = null;
let _ppMapProvider = null;
let _ppMapReady = false;
let _ppMapPendingGeoJson = null;
let _ppVehicleMarkers = [];
let _ppSimulatedVehicleMarkers = [];
let _ppSimulationTimer = null;
let _ppSimulationRouteCoords = [];
let _ppUserMarker = null;
let _ppDestinationStartMarker = null;
let _ppDestinationEndMarker = null;
let _ppLeafletRouteLayer = null;
let _ppRouteSourceId = 'pp-route';
let _ppRouteLayerId = 'pp-route-line';
let _ppUserLat = null;
let _ppUserLng = null;

function getMapConfig() {
    const cfg = window.PinPointConfig?.map || {};
    return {
        provider: cfg.provider || 'mapbox',
        defaultZoom: cfg.defaultZoom ?? 13,
        defaultCenter: cfg.defaultCenter || { lat: 8.9475, lng: 125.5406 },
        mapboxToken: cfg.mapboxToken || null,
        geoapifyKey: cfg.geoapifyKey || null,
    };
}

function loadScript(src) {
    return new Promise((resolve, reject) => {
        const existing = document.querySelector(`script[data-pp-src="${src}"]`);
        if (existing) {
            existing.addEventListener('load', () => resolve());
            existing.addEventListener('error', () => reject(new Error(`Failed to load ${src}`)));
            // If already loaded, resolve quickly
            if (existing.dataset.ppLoaded === 'true') resolve();
            return;
        }

        const s = document.createElement('script');
        s.src = src;
        s.async = true;
        s.dataset.ppSrc = src;
        s.addEventListener('load', () => {
            s.dataset.ppLoaded = 'true';
            resolve();
        });
        s.addEventListener('error', () => reject(new Error(`Failed to load ${src}`)));
        document.head.appendChild(s);
    });
}

function loadCss(href) {
    return new Promise((resolve) => {
        const existing = document.querySelector(`link[data-pp-href="${href}"]`);
        if (existing) return resolve();

        const l = document.createElement('link');
        l.rel = 'stylesheet';
        l.href = href;
        l.dataset.ppHref = href;
        l.addEventListener('load', () => resolve());
        l.addEventListener('error', () => resolve());
        document.head.appendChild(l);
    });
}

function renderMapOfflineNotice(mapContainer) {
    mapContainer.innerHTML = `
        <div class="w-full h-full flex flex-col items-center justify-center text-slate-400 text-xs sm:text-sm">
            <div class="mb-2 text-cyan-300 font-semibold tracking-[0.18em] uppercase">Map layer offline</div>
            <p class="max-w-xs text-center text-slate-500">
                Add <code class="text-cyan-300">MAPBOX_ACCESS_TOKEN</code> or <code class="text-cyan-300">GEOAPIFY_API_KEY</code> in your
                <code class="text-cyan-300">.env</code> to enable the live map overlay.
            </p>
        </div>
    `;
}

async function ensureGeoapifyMap(mapContainer, config) {
    _ppMapProvider = 'geoapify';

    if (!config.geoapifyKey) {
        renderMapOfflineNotice(mapContainer);
        _ppMapReady = false;
        return;
    }

    await loadCss('https://unpkg.com/leaflet@1.9.4/dist/leaflet.css');
    await loadScript('https://unpkg.com/leaflet@1.9.4/dist/leaflet.js');

    if (!window.L) {
        renderMapOfflineNotice(mapContainer);
        _ppMapReady = false;
        return;
    }

    if (_ppMap) {
        try { _ppMap.remove(); } catch (_) {}
    }

    _ppMap = window.L.map(mapContainer).setView(
        [config.defaultCenter.lat, config.defaultCenter.lng],
        config.defaultZoom
    );

    window.L.tileLayer(
        `https://maps.geoapify.com/v1/tile/dark-matter/{z}/{x}/{y}.png?apiKey=${config.geoapifyKey}`,
        {
            maxZoom: 20,
            attribution: '&copy; OpenStreetMap contributors &copy; Geoapify',
        }
    ).addTo(_ppMap);

    _ppMapReady = true;

    const storedLat = parseFloat(localStorage.getItem('userLat') || 'NaN');
    const storedLng = parseFloat(localStorage.getItem('userLng') || 'NaN');
    if (!Number.isNaN(storedLat) && !Number.isNaN(storedLng)) {
        _ppUserLat = storedLat;
        _ppUserLng = storedLng;
        renderUserMarker(storedLat, storedLng);
    }

    if (_ppMapPendingGeoJson) {
        renderRouteGeoJson(_ppMapPendingGeoJson);
        _ppMapPendingGeoJson = null;
    } else {
        startAmbientTraffic();
    }
}

async function ensureMapbox(mapContainer, config) {
    _ppMapProvider = 'mapbox';

    if (!config.mapboxToken) {
        renderMapOfflineNotice(mapContainer);
        _ppMapReady = false;
        return;
    }

    await loadCss('https://api.mapbox.com/mapbox-gl-js/v2.15.0/mapbox-gl.css');
    await loadScript('https://api.mapbox.com/mapbox-gl-js/v2.15.0/mapbox-gl.js');

    if (!window.mapboxgl) {
        renderMapOfflineNotice(mapContainer);
        _ppMapReady = false;
        return;
    }

    window.mapboxgl.accessToken = config.mapboxToken;

    _ppMap = new window.mapboxgl.Map({
        container: mapContainer,
        style: 'mapbox://styles/mapbox/dark-v11',
        center: [config.defaultCenter.lng, config.defaultCenter.lat],
        zoom: config.defaultZoom,
        attributionControl: false,
    });

    _ppMap.addControl(new window.mapboxgl.NavigationControl({ visualizePitch: true }), 'top-right');

    _ppMap.on('load', () => {
        _ppMapReady = true;

        // Render stored user location (if any) once the map is ready.
        const storedLat = parseFloat(localStorage.getItem('userLat') || 'NaN');
        const storedLng = parseFloat(localStorage.getItem('userLng') || 'NaN');
        if (!Number.isNaN(storedLat) && !Number.isNaN(storedLng)) {
            _ppUserLat = storedLat;
            _ppUserLng = storedLng;
            renderUserMarker(storedLat, storedLng);
        }

        if (_ppMapPendingGeoJson) {
            renderRouteGeoJson(_ppMapPendingGeoJson);
            _ppMapPendingGeoJson = null;
        } else {
            startAmbientTraffic();
        }
    });
}

function renderRouteGeoJson(geojson) {
    if (!_ppMap || !_ppMapReady || !_ppMapProvider) {
        _ppMapPendingGeoJson = geojson;
        return;
    }

    if (_ppMapProvider === 'mapbox') {
        const sourceId = _ppRouteSourceId;
        const layerId = _ppRouteLayerId;

        if (_ppMap.getLayer(layerId)) {
            _ppMap.removeLayer(layerId);
        }
        if (_ppMap.getSource(sourceId)) {
            _ppMap.removeSource(sourceId);
        }

        _ppMap.addSource(sourceId, {
            type: 'geojson',
            data: geojson,
        });

        _ppMap.addLayer({
            id: layerId,
            type: 'line',
            source: sourceId,
            layout: {
                'line-join': 'round',
                'line-cap': 'round',
            },
            paint: {
                'line-color': '#00A8FF',
                'line-width': 5,
                'line-opacity': 0.9,
            },
        });

        // Fit bounds and mark endpoints if available
        try {
            const coords = geojson?.geometry?.coordinates;
            if (Array.isArray(coords) && coords.length > 1) {
                const bounds = coords.reduce(
                    (b, c) => b.extend(c),
                    new window.mapboxgl.LngLatBounds(coords[0], coords[0])
                );
                _ppMap.fitBounds(bounds, { padding: 48, duration: 900 });

                const start = coords[0];
                const end = coords[coords.length - 1];
                renderDestinationMarkers(start, end);
                startSimulatedVehicles(coords);
            }
        } catch (_) {
            // ignore
        }
    }

    if (_ppMapProvider === 'geoapify' && window.L) {
        if (_ppLeafletRouteLayer) {
            try { _ppMap.removeLayer(_ppLeafletRouteLayer); } catch (_) {}
            _ppLeafletRouteLayer = null;
        }

        _ppLeafletRouteLayer = window.L.geoJSON(geojson, {
            style: {
                color: '#00A8FF',
                weight: 5,
                opacity: 0.9,
            },
        }).addTo(_ppMap);

        try {
            const bounds = _ppLeafletRouteLayer.getBounds();
            if (bounds && bounds.isValid()) {
                _ppMap.fitBounds(bounds, { padding: [32, 32] });
            }
        } catch (_) {
            // ignore
        }

        try {
            const coords = geojson?.geometry?.coordinates;
            if (Array.isArray(coords) && coords.length > 1) {
                startSimulatedVehicles(coords);
            }
        } catch (_) {
            // ignore
        }
    }
}

async function initMap() {
    const mapContainer = document.getElementById('map');
    if (!mapContainer) return;

    const config = getMapConfig();

    // Prefer configured provider, but gracefully fall back between Mapbox and Geoapify.
    if (config.provider === 'mapbox') {
        await ensureMapbox(mapContainer, config);
        if (_ppMapReady) return;
        await ensureGeoapifyMap(mapContainer, config);
        return;
    }

    if (config.provider === 'geoapify') {
        await ensureGeoapifyMap(mapContainer, config);
        if (_ppMapReady) return;
        await ensureMapbox(mapContainer, config);
        return;
    }

    renderMapOfflineNotice(mapContainer);
}

function renderRouteOnMap(geojson) {
    if (!geojson) return;
    renderRouteGeoJson(geojson);
}

function renderUserMarker(lat, lng) {
    if (!_ppMap || !_ppMapReady) return;

    _ppUserLat = lat;
    _ppUserLng = lng;

    if (_ppUserMarker) {
        try {
            _ppUserMarker.setLngLat([lng, lat]);
            return;
        } catch (_) {
            // fall through and recreate
        }
    }

    const el = document.createElement('div');
    el.style.width = '14px';
    el.style.height = '14px';
    el.style.borderRadius = '999px';
    el.style.background = '#0FF6E6';
    el.style.boxShadow = '0 0 18px rgba(15,246,230,0.9)';
    el.title = 'Your location';

    if (_ppMapProvider === 'mapbox') {
        _ppUserMarker = new window.mapboxgl.Marker({ element: el })
            .setLngLat([lng, lat])
            .addTo(_ppMap);
        return;
    }

    if (_ppMapProvider === 'geoapify' && window.L) {
        _ppUserMarker = window.L.circleMarker([lat, lng], {
            radius: 6,
            color: '#0FF6E6',
            fillColor: '#0FF6E6',
            fillOpacity: 1,
        }).addTo(_ppMap);
    }
}

function renderDestinationMarkers(startLngLat, endLngLat) {
    if (!_ppMap || !_ppMapReady) return;
    if (!Array.isArray(startLngLat) || !Array.isArray(endLngLat)) return;

    // Clear previous destination markers
    try { if (_ppDestinationStartMarker) _ppDestinationStartMarker.remove(); } catch (_) {}
    try { if (_ppDestinationEndMarker) _ppDestinationEndMarker.remove(); } catch (_) {}

    const makeMarkerElement = (color, title) => {
        const el = document.createElement('div');
        el.style.width = '12px';
        el.style.height = '12px';
        el.style.borderRadius = '999px';
        el.style.background = color;
        el.style.boxShadow = `0 0 16px ${color}`;
        el.title = title;
        return el;
    };

    const startEl = makeMarkerElement('rgba(0,168,255,1)', 'Trip origin');
    const endEl = makeMarkerElement('rgba(244,114,182,1)', 'Trip destination');

    if (_ppMapProvider === 'mapbox') {
        _ppDestinationStartMarker = new window.mapboxgl.Marker({ element: startEl })
            .setLngLat(startLngLat)
            .addTo(_ppMap);

        _ppDestinationEndMarker = new window.mapboxgl.Marker({ element: endEl })
            .setLngLat(endLngLat)
            .addTo(_ppMap);
        return;
    }

    if (_ppMapProvider === 'geoapify' && window.L) {
        _ppDestinationStartMarker = window.L.circleMarker([startLngLat[1], startLngLat[0]], {
            radius: 5,
            color: '#00A8FF',
            fillColor: '#00A8FF',
            fillOpacity: 1,
        }).addTo(_ppMap);

        _ppDestinationEndMarker = window.L.circleMarker([endLngLat[1], endLngLat[0]], {
            radius: 5,
            color: '#F472B6',
            fillColor: '#F472B6',
            fillOpacity: 1,
        }).addTo(_ppMap);
    }
}

function clearVehicleMarkers() {
    if ((_ppMapProvider === 'mapbox' || _ppMapProvider === 'geoapify') && _ppVehicleMarkers.length) {
        _ppVehicleMarkers.forEach((m) => {
            try { m.remove(); } catch (_) {}
        });
    }
    _ppVehicleMarkers = [];
}

function clearSimulatedVehicles() {
    if (_ppSimulationTimer) {
        clearInterval(_ppSimulationTimer);
        _ppSimulationTimer = null;
    }

    if ((_ppMapProvider === 'mapbox' || _ppMapProvider === 'geoapify') && _ppSimulatedVehicleMarkers.length) {
        _ppSimulatedVehicleMarkers.forEach((m) => {
            try { m.remove(); } catch (_) {}
        });
    }
    _ppSimulatedVehicleMarkers = [];
    _ppSimulationRouteCoords = [];
}

function coordinateAtProgress(coords, progress) {
    if (!Array.isArray(coords) || coords.length === 0) return null;
    if (coords.length === 1) return coords[0];

    const clamped = Math.max(0, Math.min(0.999999, progress));
    const segmentFloat = clamped * (coords.length - 1);
    const segmentIndex = Math.floor(segmentFloat);
    const localT = segmentFloat - segmentIndex;

    const a = coords[segmentIndex];
    const b = coords[Math.min(coords.length - 1, segmentIndex + 1)];
    if (!Array.isArray(a) || !Array.isArray(b)) return null;

    return [
        a[0] + (b[0] - a[0]) * localT,
        a[1] + (b[1] - a[1]) * localT,
    ];
}

function setMarkerLngLat(marker, lng, lat) {
    if (!marker) return;
    try {
        if (_ppMapProvider === 'mapbox' && typeof marker.setLngLat === 'function') {
            marker.setLngLat([lng, lat]);
            return;
        }
        if (_ppMapProvider === 'geoapify' && typeof marker.setLatLng === 'function') {
            marker.setLatLng([lat, lng]);
        }
    } catch (_) {
        // ignore marker update failures
    }
}

function computeHeadingAtProgress(coords, progress, direction) {
    const base = coordinateAtProgress(coords, progress);
    const lookAhead = coordinateAtProgress(coords, Math.max(0, Math.min(0.999999, progress + (0.004 * direction))));
    if (!base || !lookAhead) return 0;

    const dx = lookAhead[0] - base[0];
    const dy = lookAhead[1] - base[1];
    const angleRad = Math.atan2(dy, dx);
    return (angleRad * 180) / Math.PI;
}

function setMarkerHeading(marker, headingDeg) {
    if (!marker) return;

    if (_ppMapProvider === 'mapbox') {
        const markerEl = marker.getElement?.();
        const iconEl = markerEl?.querySelector?.('[data-pp-vehicle-icon]');
        if (iconEl) {
            iconEl.style.transform = `rotate(${headingDeg}deg)`;
        }
        return;
    }

    if (_ppMapProvider === 'geoapify') {
        const markerEl = marker.getElement?.();
        const iconEl = markerEl?.querySelector?.('[data-pp-vehicle-icon]');
        if (iconEl) {
            iconEl.style.transform = `rotate(${headingDeg}deg)`;
        }
    }
}

function createSimVehicleMarker(symbol, color, lng, lat, label, routeLabel = null) {
    const routeBadge = routeLabel
        ? `<span style="position:absolute; bottom:-15px; left:50%; transform:translateX(-50%); font-size:9px; font-weight:700; color:#e2e8f0; background:rgba(2,6,23,0.85); border:1px solid rgba(148,163,184,0.45); border-radius:8px; padding:1px 5px; white-space:nowrap;">${routeLabel}</span>`
        : '';

    if (_ppMapProvider === 'mapbox') {
        const el = document.createElement('div');
        el.style.width = '28px';
        el.style.height = '28px';
        el.style.borderRadius = '999px';
        el.style.background = color;
        el.style.border = '1px solid rgba(255,255,255,0.55)';
        el.style.display = 'flex';
        el.style.alignItems = 'center';
        el.style.justifyContent = 'center';
        el.style.fontSize = '16px';
        el.style.boxShadow = `0 0 18px ${color}`;
        el.style.position = 'relative';
        el.innerHTML = `
            <div style="position:relative; width:100%; height:100%; display:flex; align-items:center; justify-content:center;">
                <span data-pp-vehicle-icon style="display:inline-block; transform-origin:center;">${symbol}</span>
                ${routeBadge}
            </div>
        `;
        el.title = label;

        return new window.mapboxgl.Marker({ element: el })
            .setLngLat([lng, lat])
            .addTo(_ppMap);
    }

    if (_ppMapProvider === 'geoapify' && window.L) {
        const icon = window.L.divIcon({
            className: 'pp-sim-vehicle',
            html: `<div title="${label}" style="position:relative;width:28px;height:28px;border-radius:999px;background:${color};border:1px solid rgba(255,255,255,0.55);display:flex;align-items:center;justify-content:center;font-size:16px;box-shadow:0 0 14px ${color};"><span data-pp-vehicle-icon style="display:inline-block; transform-origin:center;">${symbol}</span>${routeBadge}</div>`,
            iconSize: [28, 28],
            iconAnchor: [14, 14],
        });
        return window.L.marker([lat, lng], { icon }).addTo(_ppMap);
    }

    return null;
}

function startSimulatedVehicles(routeCoords) {
    clearSimulatedVehicles();
    if (!_ppMap || !_ppMapReady || !Array.isArray(routeCoords) || routeCoords.length < 2) return;

    _ppSimulationRouteCoords = routeCoords;

    const multicabConfigs = Array.from({ length: 7 }, (_, idx) => ({
        type: `Multicab R${idx + 1}`,
        symbol: '🚐',
        color: '#22d3ee',
        speed: 0.0018 + (idx * 0.00012),
        offset: (0.08 + idx * 0.12) % 0.98,
        routeLabel: `R${idx + 1}`,
    }));

    const configs = [
        ...multicabConfigs,
        { type: 'Taxi', symbol: '🚕', color: '#fbbf24', speed: 0.0032, offset: 0.46, routeLabel: 'Express' },
        { type: 'Tricycle', symbol: '🛺', color: '#f472b6', speed: 0.0019, offset: 0.78, routeLabel: 'Feeder' },
    ];

    const state = configs.map((cfg) => {
        const start = coordinateAtProgress(routeCoords, cfg.offset);
        if (!start) return null;
        const marker = createSimVehicleMarker(
            cfg.symbol,
            cfg.color,
            start[0],
            start[1],
            `${cfg.type} • ${cfg.routeLabel} (simulated)`,
            cfg.routeLabel
        );
        if (!marker) return null;

        _ppSimulatedVehicleMarkers.push(marker);
        return {
            ...cfg,
            marker,
            progress: cfg.offset,
            direction: 1,
            dwellTicks: 0,
        };
    }).filter(Boolean);

    if (!state.length) return;

    _ppSimulationTimer = setInterval(() => {
        state.forEach((v) => {
            if (v.dwellTicks > 0) {
                v.dwellTicks -= 1;
                return;
            }

            v.progress += v.speed * v.direction;

            if (v.progress >= 1) {
                v.progress = 1;
                v.direction = -1;
                v.dwellTicks = 4;
            } else if (v.progress <= 0) {
                v.progress = 0;
                v.direction = 1;
                v.dwellTicks = 4;
            }

            const next = coordinateAtProgress(_ppSimulationRouteCoords, v.progress);
            if (!next) return;
            setMarkerLngLat(v.marker, next[0], next[1]);
            setMarkerHeading(v.marker, computeHeadingAtProgress(_ppSimulationRouteCoords, v.progress, v.direction));
        });
    }, 120);
}

function startAmbientTraffic() {
    if (!_ppMap || !_ppMapReady) return;

    let centerLng = getMapConfig().defaultCenter.lng;
    let centerLat = getMapConfig().defaultCenter.lat;

    try {
        if (_ppMapProvider === 'mapbox' && typeof _ppMap.getCenter === 'function') {
            const center = _ppMap.getCenter();
            centerLng = center.lng;
            centerLat = center.lat;
        } else if (_ppMapProvider === 'geoapify' && typeof _ppMap.getCenter === 'function') {
            const center = _ppMap.getCenter();
            centerLng = center.lng;
            centerLat = center.lat;
        }
    } catch (_) {
        // keep default center
    }

    const spanLng = 0.03;
    const spanLat = 0.018;
    const ambientLoop = [
        [centerLng - spanLng, centerLat - spanLat],
        [centerLng - spanLng * 0.2, centerLat + spanLat * 0.8],
        [centerLng + spanLng, centerLat + spanLat * 0.2],
        [centerLng + spanLng * 0.3, centerLat - spanLat],
    ];

    startSimulatedVehicles(ambientLoop);
}

function clearRouteFromMap() {
    if (!_ppMap || !_ppMapReady) return;

    const sourceId = _ppRouteSourceId;
    const layerId = _ppRouteLayerId;

    if (_ppMapProvider === 'mapbox') {
        if (_ppMap.getLayer(layerId)) {
            try { _ppMap.removeLayer(layerId); } catch (_) {}
        }
        if (_ppMap.getSource(sourceId)) {
            try { _ppMap.removeSource(sourceId); } catch (_) {}
        }
    }

    if (_ppMapProvider === 'geoapify' && _ppLeafletRouteLayer) {
        try { _ppMap.removeLayer(_ppLeafletRouteLayer); } catch (_) {}
        _ppLeafletRouteLayer = null;
    }

    try { if (_ppDestinationStartMarker) _ppDestinationStartMarker.remove(); } catch (_) {}
    try { if (_ppDestinationEndMarker) _ppDestinationEndMarker.remove(); } catch (_) {}

    _ppDestinationStartMarker = null;
    _ppDestinationEndMarker = null;
    clearSimulatedVehicles();
    startAmbientTraffic();
}

function renderVehiclesOnMap(vehicles) {
    if (!_ppMap || !_ppMapReady) return;
    if (!Array.isArray(vehicles)) return;

    clearVehicleMarkers();

    vehicles.forEach((v) => {
        if (typeof v?.lng !== 'number' || typeof v?.lat !== 'number') return;

        const el = document.createElement('div');
        el.style.width = '10px';
        el.style.height = '10px';
        el.style.borderRadius = '999px';
        el.style.background = '#0FF6E6';
        el.style.boxShadow = '0 0 14px rgba(15,246,230,0.85)';
        el.title = v.label || 'Vehicle';

        let marker = null;
        if (_ppMapProvider === 'mapbox') {
            marker = new window.mapboxgl.Marker({ element: el })
                .setLngLat([v.lng, v.lat])
                .addTo(_ppMap);
        } else if (_ppMapProvider === 'geoapify' && window.L) {
            marker = window.L.circleMarker([v.lat, v.lng], {
                radius: 4,
                color: '#0FF6E6',
                fillColor: '#0FF6E6',
                fillOpacity: 1,
            }).addTo(_ppMap);
        }

        if (marker) _ppVehicleMarkers.push(marker);
    });
}

async function pollVehiclesOnce() {
    try {
        const res = await fetch('/api/vehicles', { headers: { 'Accept': 'application/json' } });
        const data = await res.json();
        if (data?.success && Array.isArray(data.vehicles)) {
            renderVehiclesOnMap(data.vehicles);
        }
    } catch (_) {
        // ignore (graceful degradation)
    }
}

function startVehiclePolling() {
    pollVehiclesOnce();
    setInterval(pollVehiclesOnce, 10_000);
}

// Request location permission (optional enhancement)
function requestLocationPermission() {
    if (!navigator.geolocation) return;

    navigator.geolocation.getCurrentPosition(
        function (position) {
            const lat = position.coords.latitude;
            const lng = position.coords.longitude;

            console.log('Location accessed:', position.coords);
            localStorage.setItem('userLat', lat);
            localStorage.setItem('userLng', lng);

            if (_ppMap && _ppMapReady) {
                renderUserMarker(lat, lng);
            }
        },
        function (error) {
            console.log('Location access denied:', error);
        }
    );
}

document.addEventListener('DOMContentLoaded', function () {
    requestLocationPermission();
    initBackgroundParticles();
    initMap();
    startVehiclePolling();
});

window.PinPoint = {
    initBackgroundParticles,
    initMap,
    requestLocationPermission,
    renderRouteOnMap,
    startAmbientTraffic,
    renderVehiclesOnMap,
    clearRouteFromMap,
    centerOnUser: function () {
        if (_ppMap && _ppMapReady && typeof _ppUserLat === 'number' && typeof _ppUserLng === 'number') {
            if (_ppMapProvider === 'mapbox') {
                _ppMap.flyTo({
                    center: [_ppUserLng, _ppUserLat],
                    zoom: 15,
                    speed: 1.2,
                });
            } else if (_ppMapProvider === 'geoapify') {
                _ppMap.setView([_ppUserLat, _ppUserLng], 15, { animate: true });
            }
        }
    },
};

