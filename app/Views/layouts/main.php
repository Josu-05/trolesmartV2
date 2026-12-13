<?php
$esAdmin = esAdmin();
$nombre  = (string) session('nombre');
$inicial = mb_strtoupper(mb_substr($nombre !== '' ? $nombre : 'U', 0, 1));

// [url, texto, icono, prefijos de URL que marcan el ítem como activo]
$menu = $esAdmin
    ? [
        ['grupo' => null, 'items' => [
            ['', 'Panel', 'bi-speedometer2', ['']],
        ]],
        ['grupo' => 'Gestión', 'items' => [
            ['rutas', 'Rutas', 'bi-signpost-split', ['rutas', 'ruta-recorrido']],
            ['estaciones', 'Estaciones', 'bi-geo-alt', ['estaciones']],
            ['ruta-estacion', 'Asignaciones', 'bi-diagram-3', ['ruta-estacion']],
            ['unidades', 'Unidades', 'bi-bus-front', ['unidades']],
            ['expresos', 'Expresos', 'bi-lightning-charge', ['expresos']],
            ['reportes', 'Reportes', 'bi-exclamation-triangle', ['reportes']],
        ]],
    ]
    : [
        ['grupo' => null, 'items' => [
            ['', 'Inicio', 'bi-house-door', ['']],
        ]],
        ['grupo' => 'Consultar', 'items' => [
            ['consultar-rutas', 'Rutas y recorridos', 'bi-signpost-split', ['consultar-rutas', 'ruta-recorrido']],
            ['consultar-estaciones', 'Estaciones', 'bi-geo-alt', ['consultar-estaciones']],
        ]],
        ['grupo' => 'Incidencias', 'items' => [
            ['reportes/create', 'Reportar un problema', 'bi-megaphone', ['reportes/create']],
            ['mis-reportes', 'Mis reportes', 'bi-clipboard-check', ['mis-reportes']],
        ]],
    ];
?>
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

<div class="ts-scrim" id="scrim"></div>

<aside class="ts-sidebar" id="sidebar" aria-label="Navegación principal">
    <a class="ts-brand" href="<?= base_url() ?>">
        <span class="ts-mark"><i class="bi bi-bus-front-fill"></i></span>
        <span class="ts-brand-text"><strong>TroleSmart</strong><small>Trolebús inteligente</small></span>
    </a>

    <nav class="ts-nav">
        <?php foreach ($menu as $bloque): ?>
            <?php if ($bloque['grupo']): ?>
                <div class="ts-group"><?= esc($bloque['grupo']) ?></div>
            <?php endif; ?>

            <?php foreach ($bloque['items'] as [$url, $texto, $icono, $prefijos]): ?>
                <a class="ts-link<?= nav_activa(...$prefijos) ?>" href="<?= base_url($url) ?>">
                    <i class="bi <?= $icono ?>"></i><span><?= esc($texto) ?></span>
                </a>
            <?php endforeach; ?>
        <?php endforeach; ?>
    </nav>

    <div class="ts-user">
        <span class="ts-avatar"><?= esc($inicial) ?></span>
        <div class="ts-user-info">
            <strong><?= esc($nombre) ?></strong>
            <small><?= $esAdmin ? 'Administrador' : 'Ciudadano' ?></small>
        </div>
        <form method="post" action="<?= base_url('logout') ?>">
            <?= csrf_field() ?>
            <button type="submit" class="ts-logout" title="Cerrar sesión" aria-label="Cerrar sesión">
                <i class="bi bi-box-arrow-right"></i>
            </button>
        </form>
    </div>
</aside>

<div class="ts-main">
    <header class="ts-topbar">
        <button type="button" class="ts-menu-btn" id="menuBtn" aria-controls="sidebar" aria-expanded="false" aria-label="Abrir menú">
            <i class="bi bi-list"></i>
        </button>
        <strong>TroleSmart</strong>
    </header>

    <main class="ts-content<?= service('uri')->getSegment(1) === 'reportes' ? ' ts-content-wide' : '' ?>">
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-2"></i><?= esc(session()->getFlashdata('success')) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-octagon me-2"></i><?= esc(session()->getFlashdata('error')) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
            </div>
        <?php endif; ?>

        <?= $this->renderSection('content') ?>
    </main>
</div>

<?php if ($esAdmin): ?>
    <!-- Confirmación única para todos los borrados (se envía por POST con CSRF) -->
    <div class="modal fade" id="modalEliminar" tabindex="-1" aria-labelledby="modalEliminarTitulo" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form method="post" id="formEliminar" class="modal-content">
                <?= csrf_field() ?>
                <div class="modal-header">
                    <h2 class="modal-title fs-5" id="modalEliminarTitulo">Eliminar registro</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                <div class="modal-body"><p class="mb-0" id="modalEliminarTexto"></p></div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-danger">Eliminar</button>
                </div>
            </form>
        </div>
    </div>
<?php endif; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= base_url('assets/js/trolesmart.js') ?>"></script>
</body>
</html>
