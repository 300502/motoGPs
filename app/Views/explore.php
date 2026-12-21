<?php $this->layout('layouts/main', ['title' => 'Explorar Rutas y Locales — MotoRuta', 'bodyClass' => 'bg-light text-dark']); ?>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>
    body {
        background-color: #f8fafc !important;
        color: #1e293b !important;
        padding-bottom: 76px;
    }
    .bottom-nav {
        position: fixed;
        bottom: 0;
        left: 0;
        right: 0;
        height: 60px;
        background: #ffffff;
        border-top: 1px solid #e2e8f0;
        z-index: 1030;
        display: flex;
        justify-content: center;
        align-items: center;
    }
    .bottom-nav-inner {
        width: 100%;
        max-width: 320px;
        display: flex;
        justify-content: space-around;
        align-items: center;
    }
    .bottom-nav a {
        text-decoration: none;
        color: #64748b;
        font-size: 0.78rem;
        font-weight: 600;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 2px;
        min-width: 68px;
    }
    .bottom-nav a.active { color: #1a73e8; }

    .nav-plus-wrap {
        position: relative;
        display: flex;
        justify-content: center;
    }
    .nav-plus-btn {
        width: 52px;
        height: 52px;
        border-radius: 50%;
        border: 4px solid #ffffff;
        background: #1a73e8;
        color: #ffffff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        margin-top: -22px;
        box-shadow: 0 4px 12px rgba(26, 115, 232, 0.4);
        cursor: pointer;
        transition: transform 0.2s;
    }
    .nav-plus-btn.open {
        transform: rotate(45deg);
    }

    .plus-backdrop {
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, 0.25);
        z-index: 1025;
        display: none;
    }
    .plus-backdrop.open { display: block; }

    .plus-menu {
        position: fixed;
        bottom: 76px;
        left: 50%;
        transform: translateX(-50%) scale(0.92);
        opacity: 0;
        pointer-events: none;
        z-index: 1035;
        display: flex;
        gap: 12px;
        transition: opacity 0.16s ease, transform 0.16s ease;
    }
    .plus-menu.open {
        opacity: 1;
        pointer-events: auto;
        transform: translateX(-50%) scale(1);
    }
    .plus-action-btn {
        background: #ffffff;
        color: #1e293b;
        border: 1px solid #e2e8f0;
        border-radius: 999px;
        padding: 10px 18px;
        font-size: 0.88rem;
        font-weight: 600;
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.15);
        display: inline-flex;
        align-items: center;
        gap: 8px;
        white-space: nowrap;
        cursor: pointer;
    }
    .plus-action-btn:hover {
        background: #eff6ff;
        border-color: #1a73e8;
        color: #1a73e8;
    }
</style>

<div class="bg-white border-bottom sticky-top">
    <div class="container py-3" style="max-width: 900px;">
        <div class="mb-2">
            <h1 class="h5 fw-bold mb-0 text-dark">Explorar</h1>
            <small class="text-secondary">Rutas y locales recomendados por moteros</small>
        </div>

        <form method="GET" action="<?= $this->e(base_url('explore')) ?>" class="d-flex gap-2">
            <input type="search" name="q" value="<?= $this->e($searchQuery) ?>" class="form-control form-control-sm rounded-pill px-3" placeholder="Buscar ciudad, ruta, taller o posada...">
            <button type="submit" class="btn btn-dark btn-sm rounded-pill px-3">Buscar</button>
        </form>
    </div>
</div>

<div class="container py-3" style="max-width: 900px;">
    <ul class="nav nav-pills nav-fill bg-white p-1 rounded-pill border mb-3" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active rounded-pill fw-semibold" data-bs-toggle="pill" data-bs-target="#tabRoutes" type="button">
                <i class="bi bi-signpost-split me-1"></i> Rutas (<?= count($routes) ?>)
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link rounded-pill fw-semibold" data-bs-toggle="pill" data-bs-target="#tabSpots" type="button">
                <i class="bi bi-shop-window me-1"></i> Locales (<?= count($spots) ?>)
            </button>
        </li>
    </ul>

    <div class="tab-content">
        <!-- Rutas -->
        <div class="tab-pane fade show active" id="tabRoutes">
            <?php if (empty($routes)): ?>
                <div class="text-center text-secondary py-5 bg-white rounded-4 border">
                    <i class="bi bi-signpost-2 fs-1 d-block mb-2"></i>
                    No hay rutas publicadas todavía. ¡Agrega la primera!
                </div>
            <?php else: ?>
                <div class="row g-3">
                    <?php foreach ($routes as $r): ?>
                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm rounded-4 h-100">
                                <div class="card-body d-flex flex-column">
                                    <div class="d-flex justify-content-between align-items-start mb-1">
                                        <h2 class="h6 fw-bold mb-0"><?= $this->e($r->title) ?></h2>
                                        <span class="badge bg-primary-subtle text-primary rounded-pill"><?= $this->e($difficulties[$r->difficulty] ?? $r->difficulty) ?></span>
                                    </div>
                                    <div class="small text-secondary mb-2">
                                        <i class="bi bi-geo-alt"></i> <?= $this->e($r->origin) ?> → <?= $this->e($r->destination) ?>
                                        <?php if ($r->distance_km): ?>
                                            · <strong><?= $this->e((string) $r->distance_km) ?> km</strong>
                                        <?php endif; ?>
                                    </div>
                                    <?php if ($r->description): ?>
                                        <p class="small text-muted mb-3"><?= $this->e($r->description) ?></p>
                                    <?php endif; ?>
                                    <div class="mt-auto d-flex justify-content-between align-items-center pt-2 border-top">
                                        <small class="text-secondary">Por <?= $this->e($r->author) ?></small>
                                        <a href="<?= $this->e(base_url('dashboard')) ?>?dest_lat=<?= $this->e((string) $r->dest_latitude) ?>&dest_lng=<?= $this->e((string) $r->dest_longitude) ?>&dest_name=<?= $this->e(urlencode($r->title)) ?>"
                                           class="btn btn-primary btn-sm rounded-pill px-3">
                                            <i class="bi bi-navigation-fill me-1"></i> Ir en mapa
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Locales -->
        <div class="tab-pane fade" id="tabSpots">
            <div class="d-flex gap-2 overflow-auto pb-2 mb-2">
                <a href="<?= $this->e(base_url('explore')) ?>?category=all" class="btn btn-sm rounded-pill <?= $activeCat === 'all' ? 'btn-primary' : 'btn-outline-secondary' ?>">Todos</a>
                <?php foreach ($categories as $k => $lbl): ?>
                    <a href="<?= $this->e(base_url('explore')) ?>?category=<?= $this->e($k) ?>" class="btn btn-sm rounded-pill text-nowrap <?= $activeCat === $k ? 'btn-primary' : 'btn-outline-secondary' ?>">
                        <?= $this->e($lbl) ?>
                    </a>
                <?php endforeach; ?>
            </div>

            <?php if (empty($spots)): ?>
                <div class="text-center text-secondary py-5 bg-white rounded-4 border">
                    <i class="bi bi-shop fs-1 d-block mb-2"></i>
                    No hay locales recomendados todavía. ¡Agrega un taller, posada o parada!
                </div>
            <?php else: ?>
                <div class="row g-3">
                    <?php foreach ($spots as $s): ?>
                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm rounded-4 h-100">
                                <div class="card-body d-flex flex-column">
                                    <div class="d-flex justify-content-between align-items-start mb-1">
                                        <h2 class="h6 fw-bold mb-0"><?= $this->e($s->name) ?></h2>
                                        <span class="badge bg-warning-subtle text-warning-emphasis rounded-pill"><?= $this->e($categories[$s->category] ?? $s->category) ?></span>
                                    </div>
                                    <div class="small text-secondary mb-2">
                                        <i class="bi bi-pin-map"></i> <?= $this->e($s->city) ?>
                                        <?= $s->address ? ' · ' . $this->e($s->address) : '' ?>
                                    </div>
                                    <?php if ($s->payment_methods): ?>
                                        <div class="small text-success mb-1"><i class="bi bi-cash-coin"></i> <?= $this->e($s->payment_methods) ?></div>
                                    <?php endif; ?>
                                    <?php if ($s->description): ?>
                                        <p class="small text-muted mb-3"><?= $this->e($s->description) ?></p>
                                    <?php endif; ?>
                                    <div class="mt-auto d-flex justify-content-between align-items-center pt-2 border-top">
                                        <small class="text-secondary">Recomendado por <?= $this->e($s->author) ?></small>
                                        <a href="<?= $this->e(base_url('dashboard')) ?>?dest_lat=<?= $this->e((string) $s->latitude) ?>&dest_lng=<?= $this->e((string) $s->longitude) ?>&dest_name=<?= $this->e(urlencode($s->name)) ?>"
                                           class="btn btn-primary btn-sm rounded-pill px-3">
                                            <i class="bi bi-navigation-fill me-1"></i> Ir en mapa
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Modal Publicar Ruta -->
<div class="modal fade" id="routeModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold">Publicar Ruta</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="routeForm">
                <div class="modal-body">
                    <div id="routeAlert" class="alert d-none small py-2"></div>
                    <div class="mb-2">
                        <label class="form-label small">Nombre de la ruta</label>
                        <input type="text" name="title" class="form-control form-control-sm" placeholder="Ej: Subida a El Ávila / Galipán" required maxlength="120">
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-6">
                            <label class="form-label small">Origen</label>
                            <input type="text" name="origin" class="form-control form-control-sm" placeholder="Caracas" required maxlength="100">
                        </div>
                        <div class="col-6">
                            <label class="form-label small">Destino</label>
                            <input type="text" name="destination" id="routeDestText" class="form-control form-control-sm" placeholder="La Guaira" required maxlength="100">
                        </div>
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-6">
                            <label class="form-label small">Distancia (km)</label>
                            <input type="number" step="0.1" name="distance_km" class="form-control form-control-sm" placeholder="35">
                        </div>
                        <div class="col-6">
                            <label class="form-label small">Dificultad</label>
                            <select name="difficulty" class="form-select form-select-sm">
                                <?php foreach ($difficulties as $k => $lbl): ?>
                                    <option value="<?= $this->e($k) ?>"><?= $this->e($lbl) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small d-flex justify-content-between">
                            <span>Ubicación destino (GPS)</span>
                            <button type="button" class="btn btn-link btn-sm p-0 text-decoration-none" id="useGpsRoute">Usar mi GPS</button>
                        </label>
                        <div class="row g-2">
                            <div class="col-6"><input type="number" step="any" name="dest_latitude" id="routeLat" class="form-control form-control-sm" placeholder="Latitud" required></div>
                            <div class="col-6"><input type="number" step="any" name="dest_longitude" id="routeLng" class="form-control form-control-sm" placeholder="Longitud" required></div>
                        </div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small">Notas de la vía</label>
                        <textarea name="description" rows="2" class="form-control form-control-sm" placeholder="Curvas buenas, hay estación de servicio al inicio..." maxlength="400"></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="submit" class="btn btn-primary rounded-pill px-4 w-100">Publicar ruta</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Agregar Local -->
<div class="modal fade" id="spotModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold">Recomendar Local</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="spotForm">
                <div class="modal-body">
                    <div id="spotAlert" class="alert d-none small py-2"></div>
                    <div class="mb-2">
                        <label class="form-label small">Nombre del local</label>
                        <input type="text" name="name" class="form-control form-control-sm" placeholder="Ej: Taller El Chino" required maxlength="120">
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-6">
                            <label class="form-label small">Categoría</label>
                            <select name="category" class="form-select form-select-sm">
                                <?php foreach ($categories as $k => $lbl): ?>
                                    <option value="<?= $this->e($k) ?>"><?= $this->e($lbl) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label small">Ciudad / Zona</label>
                            <input type="text" name="city" class="form-control form-control-sm" placeholder="Ej: Mérida" required maxlength="80">
                        </div>
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-6">
                            <label class="form-label small">Teléfono / WhatsApp</label>
                            <input type="text" name="phone" class="form-control form-control-sm" placeholder="0414-0000000" maxlength="30">
                        </div>
                        <div class="col-6">
                            <label class="form-label small">Métodos de pago</label>
                            <input type="text" name="payment_methods" class="form-control form-control-sm" placeholder="Pago Móvil, USD, Zelle" maxlength="120">
                        </div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small d-flex justify-content-between">
                            <span>Ubicación (GPS)</span>
                            <button type="button" class="btn btn-link btn-sm p-0 text-decoration-none" id="useGpsSpot">Usar mi GPS</button>
                        </label>
                        <div class="row g-2">
                            <div class="col-6"><input type="number" step="any" name="latitude" id="spotLat" class="form-control form-control-sm" placeholder="Latitud" required></div>
                            <div class="col-6"><input type="number" step="any" name="longitude" id="spotLng" class="form-control form-control-sm" placeholder="Longitud" required></div>
                        </div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small">¿Por qué lo recomiendas?</label>
                        <textarea name="description" rows="2" class="form-control form-control-sm" placeholder="Buenos precios, parqueo seguro para motos..." maxlength="300"></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="submit" class="btn btn-primary rounded-pill px-4 w-100">Guardar local</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Menú desplegable del botón + central -->
<div id="plusBackdrop" class="plus-backdrop"></div>
<div id="plusMenu" class="plus-menu">
    <button type="button" class="plus-action-btn" data-open-modal="#routeModal">
        <i class="bi bi-signpost-2-fill text-primary"></i> Rutas
    </button>
    <button type="button" class="plus-action-btn" data-open-modal="#spotModal">
        <i class="bi bi-shop text-primary"></i> Locales
    </button>
</div>

<!-- Navegación inferior -->
<nav class="bottom-nav">
    <div class="bottom-nav-inner">
        <a href="<?= $this->e(base_url('dashboard')) ?>">
            <i class="bi bi-map fs-5"></i>
            <span>Mapa</span>
        </a>
        <div class="nav-plus-wrap">
            <button type="button" id="plusToggleBtn" class="nav-plus-btn" aria-label="Agregar ruta o local">
                <i class="bi bi-plus-lg"></i>
            </button>
        </div>
        <a href="<?= $this->e(base_url('explore')) ?>" class="active">
            <i class="bi bi-compass-fill fs-5"></i>
            <span>Explorar</span>
        </a>
    </div>
</nav>

<script>
(() => {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';
    const plusToggleBtn = document.getElementById('plusToggleBtn');
    const plusMenu = document.getElementById('plusMenu');
    const plusBackdrop = document.getElementById('plusBackdrop');

    function closePlusMenu() {
        plusToggleBtn.classList.remove('open');
        plusMenu.classList.remove('open');
        plusBackdrop.classList.remove('open');
    }

    plusToggleBtn.addEventListener('click', () => {
        const isOpen = plusMenu.classList.contains('open');
        if (isOpen) {
            closePlusMenu();
        } else {
            plusToggleBtn.classList.add('open');
            plusMenu.classList.add('open');
            plusBackdrop.classList.add('open');
        }
    });

    plusBackdrop.addEventListener('click', closePlusMenu);

    document.querySelectorAll('[data-open-modal]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const target = btn.getAttribute('data-open-modal');
            closePlusMenu();
            const modalEl = document.querySelector(target);
            if (modalEl && window.bootstrap) {
                bootstrap.Modal.getOrCreateInstance(modalEl).show();
            }
        });
    });

    function fillCurrentGps(latInput, lngInput) {
        if (!('geolocation' in navigator)) return;
        navigator.geolocation.getCurrentPosition((pos) => {
            latInput.value = pos.coords.latitude.toFixed(6);
            lngInput.value = pos.coords.longitude.toFixed(6);
        });
    }

    document.getElementById('useGpsRoute').addEventListener('click', () => {
        fillCurrentGps(document.getElementById('routeLat'), document.getElementById('routeLng'));
    });
    document.getElementById('useGpsSpot').addEventListener('click', () => {
        fillCurrentGps(document.getElementById('spotLat'), document.getElementById('spotLng'));
    });

    async function submitJsonForm(formEl, alertEl, endpoint) {
        alertEl.className = 'alert d-none';
        const payload = Object.fromEntries(new FormData(formEl).entries());
        try {
            const res = await fetch(endpoint, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
                body: JSON.stringify(payload)
            });
            const data = await res.json();
            if (!res.ok) {
                const firstErr = data.errors ? Object.values(data.errors)[0] : null;
                alertEl.textContent = firstErr || data.message || 'Error al guardar.';
                alertEl.className = 'alert alert-danger small py-2';
                return;
            }
            window.location.reload();
        } catch {
            alertEl.textContent = 'Error de conexión.';
            alertEl.className = 'alert alert-danger small py-2';
        }
    }

    document.getElementById('routeForm').addEventListener('submit', (e) => {
        e.preventDefault();
        submitJsonForm(e.currentTarget, document.getElementById('routeAlert'), '<?= $this->e(base_url('api/routes')) ?>');
    });

    document.getElementById('spotForm').addEventListener('submit', (e) => {
        e.preventDefault();
        submitJsonForm(e.currentTarget, document.getElementById('spotAlert'), '<?= $this->e(base_url('api/spots')) ?>');
    });
})();
</script>
