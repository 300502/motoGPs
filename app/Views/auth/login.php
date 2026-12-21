<?php $this->layout('layouts/main', ['title' => 'Iniciar Sesión — MotoRuta']); ?>

<div class="container min-vh-100 d-flex align-items-center justify-content-center py-4">
    <div class="card bg-secondary bg-opacity-10 border-secondary text-light shadow-lg" style="max-width: 420px; width: 100%;">
        <div class="card-body p-4">
            <h1 class="h4 fw-bold mb-1">MotoRuta</h1>
            <p class="text-secondary small mb-4">Inicia sesión para ver alertas en vía, locales y rutas.</p>

            <div id="alertBox" class="alert d-none" role="alert"></div>

            <form id="loginForm" autocomplete="on" novalidate>
                <?= csrf_field() ?>

                <div class="mb-3">
                    <label for="email" class="form-label small">Correo electrónico</label>
                    <input type="email" class="form-control bg-dark text-light border-secondary" id="email" name="email" required maxlength="150" autocomplete="email">
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label small">Contraseña</label>
                    <input type="password" class="form-control bg-dark text-light border-secondary" id="password" name="password" required minlength="6" maxlength="128" autocomplete="current-password">
                </div>

                <button type="submit" id="submitBtn" class="btn btn-warning w-100 fw-semibold">Entrar</button>
            </form>

            <p class="text-center text-secondary small mt-3 mb-0">
                ¿Sin cuenta? <a href="<?= $this->e(base_url('register')) ?>" class="link-warning text-decoration-none">Regístrate aquí</a>
            </p>
        </div>
    </div>
</div>

<script>
document.getElementById('loginForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    const form = e.currentTarget;
    const btn = document.getElementById('submitBtn');
    const alertBox = document.getElementById('alertBox');

    alertBox.className = 'alert d-none';
    btn.disabled = true;

    try {
        const payload = Object.fromEntries(new FormData(form).entries());
        const res = await fetch('<?= $this->e(base_url('api/login')) ?>', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': payload._csrf || ''
            },
            body: JSON.stringify(payload)
        });
        const data = await res.json();

        if (!res.ok) {
            alertBox.textContent = data.message || 'No se pudo iniciar sesión.';
            alertBox.className = 'alert alert-danger';
            return;
        }

        window.location.href = data.redirect;
    } catch {
        alertBox.textContent = 'Error de conexión. Intenta de nuevo.';
        alertBox.className = 'alert alert-danger';
    } finally {
        btn.disabled = false;
    }
});
</script>
