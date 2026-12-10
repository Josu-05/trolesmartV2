<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $this->renderSection('title') ?> · TroleSmart</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= base_url('assets/css/trolesmart.css') ?>" rel="stylesheet">
</head>
<body>

<div class="auth-shell">
    <section class="auth-brand">
        <div class="ts-brand">
            <span class="ts-mark"><i class="bi bi-bus-front-fill"></i></span>
            <span class="ts-brand-text"><strong>TroleSmart</strong><small>Trolebús inteligente</small></span>
        </div>

        <div class="d-none d-lg-block">
            <h2 class="auth-title">Rutas, estaciones e incidencias del trolebús en un solo lugar.</h2>
            <svg class="auth-line" viewBox="0 0 380 40" aria-hidden="true">
                <line x1="12" y1="20" x2="368" y2="20" stroke="#ffb400" stroke-width="4" stroke-linecap="round"/>
                <g fill="#0b1f3a" stroke="#ffb400" stroke-width="4">
                    <circle cx="12" cy="20" r="9"/><circle cx="101" cy="20" r="7"/><circle cx="190" cy="20" r="7"/>
                    <circle cx="279" cy="20" r="7"/><circle cx="368" cy="20" r="9"/>
                </g>
            </svg>
        </div>

        <small class="d-none d-lg-block auth-foot">TroleSmart V2 © 2026</small>
    </section>

    <section class="auth-panel">
        <div class="auth-card">
            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success" role="alert"><?= esc(session()->getFlashdata('success')) ?></div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger" role="alert"><?= esc(session()->getFlashdata('error')) ?></div>
            <?php endif; ?>

            <?= $this->renderSection('content') ?>
        </div>
    </section>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= base_url('assets/js/trolesmart.js') ?>"></script>
</body>
</html>
