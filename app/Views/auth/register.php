<?php $this->layout('layouts/main', ['title' => 'Registro — MotoRuta']); ?>

<div class="container min-vh-100 d-flex align-items-center justify-content-center py-4">
    <div class="card bg-secondary bg-opacity-10 border-secondary text-light shadow-lg" style="max-width: 460px; width: 100%;">
        <div class="card-body p-4">
            <h1 class="h4 fw-bold mb-1">Únete a MotoRuta</h1>
            <p class="text-secondary small mb-4">Crea tu perfil de motero para reportar y consultar la vía.</p>

            <div id="alertBox" class="alert d-none" role="alert"></div>

            <form id="registerForm" novalidate>
                <?= csrf_field() ?>

                <div class="row g-2 mb-3">
                    <div class="col-sm-6">
                        <label for="name" class="form-label small">Nombre</label>
                        <input type="text" class="form-control bg-dark text-light border-secondary" id="name" name="name" required maxlength="120">
                    </div>
                    <div class="col-sm-6">
                        <label for="nickname" class="form-label small">Apodo / Alias</label>
                        <input type="text" class="form-control bg-dark text-light border-secondary" id="nickname" name="nickname" required maxlength="60">
                    </div>
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label small">Correo electrónico</label>
                    <input type="email" class="form-control bg-dark text-light border-secondary" id="email" name="email" required maxlength="150" autocomplete="email">
                </div>

                <div class="row g-2 mb-3">
                    <div class="col-sm-6">
                        <label for="motorcycle" class="form-label small">Moto (opcional)</label>
                        <input type="text" class="form-control bg-dark text-light border-secondary" id="motorcycle" name="motorcycle" placeholder="Ej: KLR 650" maxlength="120">
                    </div>
                    <div class="col-sm-6">
                        <label for="city" class="form-label small">Ciudad (opcional)</label>
                        <input type="text" class="form-control bg-dark text-light border-secondary" id="city" name="city" placeholder="Ej: Caracas" maxlength="80">
                    </div>
                </div>

                <div class="row g-2 mb-3">
                    <div class="col-sm-6">
                        <label for="password" class="form-label small">Contraseña</label>
                        <input type="password" class="form-control bg-dark text-light border-secondary" id="password" name="password" required minlength="8" maxlength="128" autocomplete="new-password">
                    </div>
                    <div class="col-sm-6">
                        <label for="password_confirm" class="form-label small">Confirmar</label>
                        <input type="password" class="form-control bg-dark text-light border-secondary" id="password_confirm" name="password_confirm" required minlength="8" maxlength="128" autocomplete="new-password">
                    </div>
                </div>

                <button type="submit" id="submitBtn" class="btn btn-warning w-100 fw-semibold">Crear cuenta</button>
            </form>

            <p class="text-center text-secondary small mt-3 mb-0">
                ¿Ya tienes cuenta? <a href="<?= $this->e(base_url('login')) ?>" class="link-warning text-decoration-none">Inicia sesión</a>
            </p>
        </div>
    </div>
</div>

<script>
document.getElementById('registerForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    const form = e.currentTarget;
    const btn = document.getElementById('submitBtn');
    const alertBox = document.getElementById('alertBox');

    alertBox.className = 'alert d-none';
    btn.disabled = true;

    try {
        const payload = Object.fromEntries(new FormData(form).entries());
        const res = await fetch('<?= $this->e(base_url('api/register')) ?>', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': payload._csrf || ''
            },
            body: JSON.stringify(payload)
        });
        const data = await res.json();

        if (!res.ok) {
            const firstError = data.errors ? Object.values(data.errors)[0] : null;
            alertBox.textContent = firstError || data.message || 'No se pudo completar el registro.';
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
