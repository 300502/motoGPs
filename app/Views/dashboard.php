<?php $this->layout('layouts/main', ['title' => 'MotoRuta']); ?>

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>
    html, body {
        margin: 0;
        padding: 0;
        height: 100%;
        width: 100%;
        overflow: hidden;
        font-family: 'Segoe UI', Roboto, system-ui, -apple-system, sans-serif;
    }

    #map {
        position: fixed;
        inset: 0;
        width: 100vw;
        height: 100dvh;
        z-index: 1;
    }

    #map .leaflet-tile-pane {
        filter: saturate(0.88) contrast(0.96) brightness(1.03);
    }

    /* Buscador flotante limpio */
    .gm-top-wrap {
        position: fixed;
        top: 14px;
        left: 50%;
        transform: translateX(-50%);
        width: min(92vw, 480px);
        z-index: 1000;
    }

    .gm-search-pill {
        background: #ffffff;
        border-radius: 999px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.16);
        padding: 8px 14px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .gm-search-input {
        border: none;
        outline: none;
        background: transparent;
        font-size: 0.94rem;
        color: #111827;
        width: 100%;
    }
    .gm-search-input::placeholder {
        color: #6b7280;
    }

    .gm-search-results {
        margin-top: 6px;
        background: #ffffff;
        border-radius: 16px;
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.18);
        overflow: hidden;
        display: none;
        max-height: 220px;
        overflow-y: auto;
    }
    .gm-search-results.open { display: block; }

    .gm-search-item {
        width: 100%;
        border: none;
        background: #ffffff;
        text-align: left;
        padding: 10px 14px;
        display: flex;
        align-items: flex-start;
        gap: 10px;
        cursor: pointer;
        border-bottom: 1px solid #f1f5f9;
        font-size: 0.84rem;
        color: #1f2937;
    }
    .gm-search-item:hover { background: #f8fafc; }
    .gm-search-item:last-child { border-bottom: none; }

    /* Botones flotantes mínimos */
    .gm-fabs {
        position: fixed;
        right: 16px;
        bottom: 24px;
        z-index: 1000;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 12px;
    }

    .gm-fab-gps {
        width: 46px;
        height: 46px;
        border-radius: 50%;
        border: none;
        background: #ffffff;
        color: #1a73e8;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.22);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        cursor: pointer;
    }

    .gm-fab-report {
        width: 54px;
        height: 54px;
        border-radius: 50%;
        border: none;
        background: #1a73e8;
        color: #ffffff;
        box-shadow: 0 4px 14px rgba(26, 115, 232, 0.38);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.35rem;
        cursor: pointer;
    }

    /* Banner compacto de navegación */
    .gm-nav-banner {
        position: fixed;
        top: 14px;
        left: 50%;
        transform: translateX(-50%);
        width: min(92vw, 480px);
        background: #0f766e;
        color: #ffffff;
        border-radius: 16px;
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.24);
        padding: 10px 14px;
        z-index: 1020;
        display: none;
    }
    .gm-nav-banner.open {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
    }

    /* Tarjeta compacta de destino */
    .gm-trip-card {
        position: fixed;
        left: 16px;
        bottom: 24px;
        width: min(calc(100vw - 96px), 320px);
        background: #ffffff;
        color: #1f2937;
        border-radius: 18px;
        box-shadow: 0 4px 18px rgba(0, 0, 0, 0.2);
        padding: 12px 14px;
        z-index: 1000;
        display: none;
    }
    .gm-trip-card.open { display: block; }

    /* Bottom Sheet */
    .gm-sheet-backdrop {
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.25);
        z-index: 1040;
        display: none;
    }
    .gm-sheet-backdrop.open { display: block; }

    .gm-sheet {
        position: fixed;
        left: 50%;
        bottom: 0;
        transform: translate(-50%, 105%);
        width: min(100vw, 480px);
        background: #ffffff;
        color: #1f2937;
        border-radius: 22px 22px 0 0;
        box-shadow: 0 -4px 24px rgba(0, 0, 0, 0.18);
        padding: 12px 18px 22px;
        z-index: 1050;
        transition: transform 0.22s ease-out;
    }
    .gm-sheet.open { transform: translate(-50%, 0); }

    .gm-sheet-handle {
        width: 38px;
        height: 4px;
        background: #d1d5db;
        border-radius: 999px;
        margin: 0 auto 12px;
    }

    .gm-report-tile {
        border: 1px solid #e5e7eb;
        background: #f8fafc;
        border-radius: 14px;
        padding: 12px 8px;
        text-align: center;
        cursor: pointer;
        width: 100%;
    }
    .gm-report-tile:hover {
        background: #eff6ff;
        border-color: #1a73e8;
    }

    .gm-user-dot {
        width: 18px;
        height: 18px;
        border-radius: 50%;
        background: #1a73e8;
        border: 3px solid #ffffff;
        box-shadow: 0 0 0 6px rgba(26, 115, 232, 0.24), 0 2px 6px rgba(0, 0, 0, 0.28);
    }

    .gm-alert-pin {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        border: 2.5px solid #ffffff;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.28);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #ffffff;
        font-size: 0.95rem;
    }
</style>

<!-- Buscador superior -->
<div class="gm-top-wrap">
    <div class="gm-search-pill">
        <i class="bi bi-search text-secondary"></i>
        <input type="search" id="placeSearch" class="gm-search-input" placeholder="¿A dónde vas?" autocomplete="off">
        <button type="button" id="clearSearchBtn" class="btn btn-sm p-0 text-secondary d-none" title="Limpiar">
            <i class="bi bi-x-circle-fill"></i>
        </button>
        <a href="<?= $this->e(base_url('explore')) ?>" class="btn btn-sm p-0 text-primary" title="Explorar rutas y locales">
            <i class="bi bi-compass-fill"></i>
        </a>
        <form method="POST" action="<?= $this->e(base_url('logout')) ?>" class="m-0">
            <?= csrf_field() ?>
            <button type="submit" class="btn btn-sm p-0 text-secondary" title="Cerrar sesión">
                <i class="bi bi-box-arrow-right"></i>
            </button>
        </form>
    </div>
    <div id="searchResults" class="gm-search-results"></div>
</div>

<!-- Banner navegación -->
<div id="navBanner" class="gm-nav-banner">
    <div class="d-flex align-items-center gap-2 min-w-0">
        <i class="bi bi-sign-turn-right-fill fs-4 flex-shrink-0"></i>
        <div class="min-w-0">
            <div id="navStepText" class="fw-semibold small text-truncate">En ruta</div>
            <div id="navEtaText" class="small opacity-75" style="font-size: 0.76rem;">Calculando...</div>
        </div>
    </div>
    <button type="button" id="stopTripBtn" class="btn btn-light btn-sm rounded-pill fw-semibold text-danger flex-shrink-0">
        Salir
    </button>
</div>

<!-- Tarjeta destino -->
<div id="tripCard" class="gm-trip-card">
    <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
        <div id="tripDestName" class="fw-bold small text-truncate">Destino</div>
        <button type="button" id="cancelTripCardBtn" class="btn-close btn-sm" aria-label="Cerrar"></button>
    </div>
    <div id="tripMeta" class="small text-secondary mb-2">Calculando ruta...</div>
    <button type="button" id="startTripBtn" class="btn btn-primary btn-sm w-100 rounded-pill fw-semibold">
        <i class="bi bi-navigation-fill me-1"></i> Iniciar viaje
    </button>
</div>

<!-- Mapa -->
<div id="map"></div>

<!-- Solo 2 botones flotantes -->
<div class="gm-fabs">
    <button type="button" id="centerBtn" class="gm-fab-gps" title="Mi ubicación">
        <i class="bi bi-crosshair"></i>
    </button>
    <button type="button" id="openReportBtn" class="gm-fab-report" title="Reportar alerta en vía">
        <i class="bi bi-plus-lg"></i>
    </button>
</div>

<!-- Bottom Sheet -->
<div id="sheetBackdrop" class="gm-sheet-backdrop"></div>
<div id="reportSheet" class="gm-sheet" role="dialog" aria-label="Reportar vía">
    <div class="gm-sheet-handle"></div>
    <div class="d-flex justify-content-between align-items-center mb-2">
        <h2 class="h6 fw-bold mb-0">Reportar en la vía</h2>
        <div class="d-flex align-items-center gap-2">
            <button type="button" id="voiceToggle" class="btn btn-outline-primary btn-sm rounded-pill">
                <i class="bi bi-volume-up-fill"></i> Voz ON
            </button>
            <button type="button" id="closeSheetBtn" class="btn-close" aria-label="Cerrar"></button>
        </div>
    </div>
    <input type="text" id="alertNote" class="form-control form-control-sm rounded-pill mb-3 px-3" placeholder="Nota opcional..." maxlength="200">
    <div class="row g-2">
        <?php
        $chipIcons = [
            'oil'        => 'bi-droplet-fill',
            'pothole'    => 'bi-exclamation-triangle-fill',
            'landslide'  => 'bi-cone-striped',
            'checkpoint' => 'bi-shield-fill-exclamation',
            'accident'   => 'bi-car-front-fill',
            'rain'       => 'bi-cloud-rain-heavy-fill',
        ];
        foreach ($alertTypes as $key => $label):
        ?>
            <div class="col-4">
                <button type="button" class="gm-report-tile report-btn" data-type="<?= $this->e($key) ?>">
                    <div class="fs-5 mb-1 text-primary">
                        <i class="bi <?= $this->e($chipIcons[$key] ?? 'bi-geo-alt-fill') ?>"></i>
                    </div>
                    <div class="small fw-semibold text-dark"><?= $this->e(explode(' / ', $label)[0]) ?></div>
                </button>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
<script>
(() => {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';
    const voiceBtn = document.getElementById('voiceToggle');
    const centerBtn = document.getElementById('centerBtn');
    const noteInput = document.getElementById('alertNote');

    const reportSheet = document.getElementById('reportSheet');
    const sheetBackdrop = document.getElementById('sheetBackdrop');
    const openReportBtn = document.getElementById('openReportBtn');
    const closeSheetBtn = document.getElementById('closeSheetBtn');

    const placeSearch = document.getElementById('placeSearch');
    const clearSearchBtn = document.getElementById('clearSearchBtn');
    const searchResults = document.getElementById('searchResults');
    const tripCard = document.getElementById('tripCard');
    const tripDestName = document.getElementById('tripDestName');
    const tripMeta = document.getElementById('tripMeta');
    const startTripBtn = document.getElementById('startTripBtn');
    const cancelTripCardBtn = document.getElementById('cancelTripCardBtn');
    const navBanner = document.getElementById('navBanner');
    const navStepText = document.getElementById('navStepText');
    const navEtaText = document.getElementById('navEtaText');
    const stopTripBtn = document.getElementById('stopTripBtn');
    const topWrap = document.querySelector('.gm-top-wrap');

    const typeLabels = <?= json_encode($alertTypes, JSON_UNESCAPED_UNICODE) ?>;
    const typeColors = {
        oil: '#f59e0b',
        pothole: '#ea4335',
        landslide: '#b45309',
        checkpoint: '#1a73e8',
        accident: '#d93025',
        rain: '#0284c7'
    };
    const typeIcons = {
        oil: 'bi-droplet-fill',
        pothole: 'bi-exclamation-triangle-fill',
        landslide: 'bi-cone-striped',
        checkpoint: 'bi-shield-fill-exclamation',
        accident: 'bi-car-front-fill',
        rain: 'bi-cloud-rain-heavy-fill'
    };

    let currentLat = 10.4806;
    let currentLng = -66.9036;
    let hasFix = false;
    let voiceEnabled = true;
    let searchMarker = null;
    let searchTimer = null;
    let routeLine = null;
    let destCoords = null;
    let destLabel = '';
    let isNavigating = false;
    let lastRouteCalcAt = 0;

    const announcedIds = new Set();
    const alertMarkers = new Map();

    const map = L.map('map', { zoomControl: false }).setView([currentLat, currentLng], 15);
    L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Street_Map/MapServer/tile/{z}/{y}/{x}', {
        maxZoom: 19,
        attribution: 'Tiles &copy; Esri'
    }).addTo(map);

    const userMarker = L.marker([currentLat, currentLng], {
        icon: L.divIcon({
            className: '',
            html: '<div class="gm-user-dot"></div>',
            iconSize: [18, 18],
            iconAnchor: [9, 9]
        })
    }).addTo(map);

    function escapeHtml(str) {
        return String(str ?? '').replace(/[&<>"']/g, (c) => ({
            '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
        }[c]));
    }

    function speakAlert(text) {
        if (!voiceEnabled || !('speechSynthesis' in window)) return;
        const utter = new SpeechSynthesisUtterance(text);
        utter.lang = 'es-ES';
        window.speechSynthesis.speak(utter);
    }

    openReportBtn.addEventListener('click', () => {
        reportSheet.classList.add('open');
        sheetBackdrop.classList.add('open');
    });
    function closeSheet() {
        reportSheet.classList.remove('open');
        sheetBackdrop.classList.remove('open');
    }
    closeSheetBtn.addEventListener('click', closeSheet);
    sheetBackdrop.addEventListener('click', closeSheet);

    voiceBtn.addEventListener('click', () => {
        voiceEnabled = !voiceEnabled;
        voiceBtn.innerHTML = voiceEnabled
            ? '<i class="bi bi-volume-up-fill"></i> Voz ON'
            : '<i class="bi bi-volume-mute-fill"></i> Voz OFF';
    });

    centerBtn.addEventListener('click', () => {
        map.flyTo([currentLat, currentLng], isNavigating ? 17 : 16, { duration: 0.5 });
        fetchNearbyAlerts(currentLat, currentLng);
    });

    function clearTrip() {
        isNavigating = false;
        destCoords = null;
        destLabel = '';
        if (routeLine) { map.removeLayer(routeLine); routeLine = null; }
        if (searchMarker) { map.removeLayer(searchMarker); searchMarker = null; }
        tripCard.classList.remove('open');
        navBanner.classList.remove('open');
        topWrap.classList.remove('d-none');
        placeSearch.value = '';
        clearSearchBtn.classList.add('d-none');
        searchResults.classList.remove('open');
    }

    async function calculateRoute(fromLat, fromLng, toLat, toLng, fitBounds = true) {
        try {
            const url = `https://router.project-osrm.org/route/v1/driving/${fromLng},${fromLat};${toLng},${toLat}?overview=full&geometries=geojson&steps=true`;
            const res = await fetch(url);
            if (!res.ok) return false;
            const data = await res.json();
            const route = data.routes?.[0];
            if (!route) return false;

            const coords = route.geometry.coordinates.map(([lng, lat]) => [lat, lng]);
            if (routeLine) map.removeLayer(routeLine);
            routeLine = L.polyline(coords, { color: '#1a73e8', weight: 6, opacity: 0.85 }).addTo(map);

            if (fitBounds) map.fitBounds(routeLine.getBounds(), { padding: [70, 70] });

            const km = (route.distance / 1000).toFixed(1);
            const mins = Math.max(1, Math.round(route.duration / 60));
            const nextStep = route.legs?.[0]?.steps?.[1]?.name || route.legs?.[0]?.steps?.[0]?.name || destLabel;

            tripMeta.textContent = `${km} km · ~${mins} min`;
            navStepText.textContent = nextStep ? `Hacia ${nextStep}` : destLabel;
            navEtaText.textContent = `${km} km · ~${mins} min`;
            return true;
        } catch {
            tripMeta.textContent = 'No se pudo calcular la ruta';
            return false;
        }
    }

    startTripBtn.addEventListener('click', () => {
        if (!destCoords) return;
        isNavigating = true;
        tripCard.classList.remove('open');
        topWrap.classList.add('d-none');
        navBanner.classList.add('open');
        map.flyTo([currentLat, currentLng], 17, { duration: 0.6 });
        speakAlert(`Iniciando viaje hacia ${destLabel}`);
        fetchNearbyAlerts(currentLat, currentLng);
    });

    stopTripBtn.addEventListener('click', () => {
        clearTrip();
        map.flyTo([currentLat, currentLng], 15, { duration: 0.5 });
        fetchNearbyAlerts(currentLat, currentLng);
    });

    cancelTripCardBtn.addEventListener('click', () => {
        clearTrip();
        map.flyTo([currentLat, currentLng], 15, { duration: 0.5 });
        fetchNearbyAlerts(currentLat, currentLng);
    });

    async function runPlaceSearch(query) {
        if (query.length < 3) {
            searchResults.classList.remove('open');
            searchResults.innerHTML = '';
            return;
        }
        try {
            const url = `https://nominatim.openstreetmap.org/search?format=json&limit=5&addressdetails=1&q=${encodeURIComponent(query)}`;
            const res = await fetch(url, { headers: { 'Accept-Language': 'es' } });
            if (!res.ok) return;
            const places = await res.json();

            if (!places.length) {
                searchResults.innerHTML = '<div class="p-3 small text-secondary">Sin resultados.</div>';
                searchResults.classList.add('open');
                return;
            }

            searchResults.innerHTML = places.map((p) => `
                <button type="button" class="gm-search-item" data-lat="${escapeHtml(p.lat)}" data-lon="${escapeHtml(p.lon)}" data-name="${escapeHtml(p.display_name)}">
                    <i class="bi bi-geo-alt-fill text-danger mt-1"></i>
                    <span>${escapeHtml(p.display_name)}</span>
                </button>
            `).join('');
            searchResults.classList.add('open');

            searchResults.querySelectorAll('.gm-search-item').forEach((item) => {
                item.addEventListener('click', async () => {
                    const lat = parseFloat(item.dataset.lat);
                    const lon = parseFloat(item.dataset.lon);
                    const name = item.dataset.name;

                    destCoords = { lat, lng: lon };
                    destLabel = name.split(',')[0];
                    placeSearch.value = destLabel;
                    searchResults.classList.remove('open');
                    clearSearchBtn.classList.remove('d-none');

                    if (searchMarker) map.removeLayer(searchMarker);
                    searchMarker = L.marker([lat, lon]).addTo(map);

                    tripDestName.textContent = destLabel;
                    tripMeta.textContent = 'Calculando ruta...';
                    tripCard.classList.add('open');

                    await calculateRoute(currentLat, currentLng, lat, lon, true);
                    fetchNearbyAlerts(lat, lon);
                });
            });
        } catch {}
    }

    placeSearch.addEventListener('input', () => {
        const q = placeSearch.value.trim();
        clearSearchBtn.classList.toggle('d-none', q === '');
        clearTimeout(searchTimer);
        searchTimer = setTimeout(() => runPlaceSearch(q), 400);
    });

    placeSearch.addEventListener('keydown', (e) => {
        if (e.key === 'Enter') {
            e.preventDefault();
            clearTimeout(searchTimer);
            runPlaceSearch(placeSearch.value.trim());
        }
    });

    clearSearchBtn.addEventListener('click', () => {
        clearTrip();
        map.flyTo([currentLat, currentLng], 15, { duration: 0.5 });
        fetchNearbyAlerts(currentLat, currentLng);
    });

    function renderAlerts(alerts) {
        const activeIds = new Set();
        alerts.forEach((a) => {
            activeIds.add(a.id);
            const label = typeLabels[a.type] || a.type;
            const dist = Number(a.distance_km).toFixed(1);

            const popupHtml = `
                <div style="min-width:185px;font-family:inherit">
                    <div style="font-weight:700;font-size:0.92rem;color:#111827">${escapeHtml(label)}</div>
                    <div style="font-size:0.75rem;color:#5f6368;margin-bottom:4px">
                        A ${escapeHtml(dist)} km · ${escapeHtml(a.reporter)}
                    </div>
                    ${a.description ? `<div style="font-size:0.8rem;margin-bottom:6px;color:#374151">${escapeHtml(a.description)}</div>` : ''}
                    <div class="d-flex gap-1 mt-2">
                        <button class="btn btn-primary btn-sm flex-fill rounded-pill" onclick="voteAlert(${Number(a.id)}, 'confirm')">Sigue ahí</button>
                        <button class="btn btn-outline-danger btn-sm flex-fill rounded-pill" onclick="voteAlert(${Number(a.id)}, 'clear')">Ya pasó</button>
                    </div>
                </div>
            `;

            if (alertMarkers.has(a.id)) {
                alertMarkers.get(a.id).setPopupContent(popupHtml);
            } else {
                const color = typeColors[a.type] || '#f59e0b';
                const iconCls = typeIcons[a.type] || 'bi-geo-alt-fill';
                const marker = L.marker([a.latitude, a.longitude], {
                    icon: L.divIcon({
                        className: '',
                        html: `<div class="gm-alert-pin" style="background:${color}"><i class="bi ${iconCls}"></i></div>`,
                        iconSize: [32, 32],
                        iconAnchor: [16, 16]
                    })
                }).addTo(map).bindPopup(popupHtml);
                alertMarkers.set(a.id, marker);
            }
        });

        for (const [id, marker] of alertMarkers.entries()) {
            if (!activeIds.has(id)) {
                map.removeLayer(marker);
                alertMarkers.delete(id);
            }
        }
    }

    let lastAlertsFetchAt = 0;

    async function fetchNearbyAlerts(targetLat = null, targetLng = null, force = false) {
        const now = Date.now();
        if (!force && now - lastAlertsFetchAt < 15000) {
            return;
        }
        lastAlertsFetchAt = now;

        try {
            const qLat = targetLat ?? (searchMarker ? searchMarker.getLatLng().lat : currentLat);
            const qLng = targetLng ?? (searchMarker ? searchMarker.getLatLng().lng : currentLng);
            const url = `<?= $this->e(base_url('api/alerts/nearby')) ?>?lat=${encodeURIComponent(qLat)}&lng=${encodeURIComponent(qLng)}&radius=15`;
            const res = await fetch(url);
            if (!res.ok) return;
            const data = await res.json();
            const alerts = data.alerts || [];

            alerts.forEach((a) => {
                if (!announcedIds.has(a.id) && Number(a.distance_km) <= 2.0) {
                    announcedIds.add(a.id);
                    const label = typeLabels[a.type] || a.type;
                    speakAlert(`Precaución: ${label} a ${Number(a.distance_km).toFixed(1)} kilómetros`);
                }
            });

            renderAlerts(alerts);
        } catch {}
    }

    window.voteAlert = async (id, action) => {
        try {
            const res = await fetch(`<?= $this->e(base_url('api/alerts')) ?>/${id}/vote`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
                body: JSON.stringify({ action })
            });
            if (res.ok) fetchNearbyAlerts(null, null, true);
        } catch {}
    };

    document.querySelectorAll('.report-btn').forEach((btn) => {
        btn.addEventListener('click', async () => {
            const type = btn.dataset.type;
            const center = hasFix ? { lat: currentLat, lng: currentLng } : map.getCenter();
            btn.disabled = true;

            try {
                const res = await fetch('<?= $this->e(base_url('api/alerts')) ?>', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
                    body: JSON.stringify({
                        type,
                        latitude: center.lat,
                        longitude: center.lng,
                        description: noteInput.value.trim()
                    })
                });
                if (res.ok) {
                    noteInput.value = '';
                    closeSheet();
                    fetchNearbyAlerts(null, null, true);
                }
            } catch {} finally {
                btn.disabled = false;
            }
        });
    });

    if ('geolocation' in navigator) {
        navigator.geolocation.watchPosition(
            (pos) => {
                currentLat = pos.coords.latitude;
                currentLng = pos.coords.longitude;
                userMarker.setLatLng([currentLat, currentLng]);
                const isFirstFix = !hasFix;
                if (!hasFix) {
                    hasFix = true;
                    map.setView([currentLat, currentLng], 15);
                }
                if (isNavigating && destCoords) {
                    map.panTo([currentLat, currentLng], { animate: true });
                    const now = Date.now();
                    if (now - lastRouteCalcAt > 15000) {
                        lastRouteCalcAt = now;
                        calculateRoute(currentLat, currentLng, destCoords.lat, destCoords.lng, false);
                    }
                    fetchNearbyAlerts(currentLat, currentLng, isFirstFix);
                } else {
                    fetchNearbyAlerts(null, null, isFirstFix);
                }
            },
            () => fetchNearbyAlerts(null, null, true),
            { enableHighAccuracy: true, maximumAge: 10000, timeout: 10000 }
        );
    } else {
        fetchNearbyAlerts(null, null, true);
    }

    setInterval(() => fetchNearbyAlerts(), 15000);

    // Si viene destino desde /explore (?dest_lat=...&dest_lng=...&dest_name=...)
    const urlParams = new URLSearchParams(window.location.search);
    const paramLat = parseFloat(urlParams.get('dest_lat') || '');
    const paramLng = parseFloat(urlParams.get('dest_lng') || '');
    const paramName = urlParams.get('dest_name') || 'Destino seleccionado';
    if (!Number.isNaN(paramLat) && !Number.isNaN(paramLng)) {
        destCoords = { lat: paramLat, lng: paramLng };
        destLabel = paramName;
        placeSearch.value = destLabel;
        clearSearchBtn.classList.remove('d-none');
        searchMarker = L.marker([paramLat, paramLng]).addTo(map);
        tripDestName.textContent = destLabel;
        tripMeta.textContent = 'Calculando ruta...';
        tripCard.classList.add('open');
        calculateRoute(currentLat, currentLng, paramLat, paramLng, true);
        fetchNearbyAlerts(paramLat, paramLng, true);
    }
})();
</script>
