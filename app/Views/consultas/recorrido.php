<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Recorrido<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
[$codigo, $detalle] = ruta_partes($ruta['nombre']);
$total    = count($paradas);
$volver   = esAdmin() ? base_url('rutas') : base_url('consultar-rutas');
$etiqueta = esAdmin() ? 'Volver a rutas' : 'Todas las rutas';
?>
<?= page_head($codigo, $detalle, '<a class="btn btn-light" href="' . $volver . '"><i class="bi bi-arrow-left me-1"></i>' . $etiqueta . '</a>') ?>

<?php if ($total === 0): ?>
    <div class="alert alert-warning">Esta ruta todavía no tiene estaciones asignadas.</div>
<?php else: ?>
    <div class="row g-3">
        <div class="col-lg-7">
            <div class="card">
                <div class="card-body p-4">
                    <ol class="linea">
                        <?php foreach ($paradas as $i => $parada): ?>
                            <li class="parada<?= ($i === 0 || $i === $total - 1) ? ' terminal' : '' ?>">
                                <span class="punto"></span>
                                <strong><?= esc($parada['estacion_nombre']) ?></strong>
                                <small><?= esc($parada['estacion_ubicacion']) ?></small>
                            </li>
                        <?php endforeach; ?>
                    </ol>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card">
                <div class="card-body">
                    <dl class="mb-0">
                        <dt class="text-muted small fw-semibold">Sale de</dt>
                        <dd class="fw-bold"><?= esc($paradas[0]['estacion_nombre']) ?></dd>
                        <dt class="text-muted small fw-semibold">Llega a</dt>
                        <dd class="fw-bold"><?= esc($paradas[$total - 1]['estacion_nombre']) ?></dd>
                        <dt class="text-muted small fw-semibold">Paradas</dt>
                        <dd class="fw-bold"><?= $total ?></dd>
                        <dt class="text-muted small fw-semibold">Tiempo estimado</dt>
                        <dd class="fw-bold mb-0"><?= (int) $ruta['tiempo_estimado'] ?> minutos</dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>
<?= $this->endSection() ?>
