<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Rutas y recorridos<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?= page_head('Rutas y recorridos', 'Elige una ruta para ver sus paradas en orden.') ?>

<?php if (empty($rutas)): ?>
    <div class="card"><div class="empty-state"><i class="bi bi-signpost-split"></i>No hay rutas disponibles por ahora.</div></div>
<?php else: ?>
    <div class="row g-3">
        <?php foreach ($rutas as $ruta): ?>
            <?php [$codigo, $detalle] = ruta_partes($ruta['nombre']); ?>
            <div class="col-md-6 col-xl-4">
                <div class="card h-100">
                    <div class="card-body d-flex flex-column">
                        <h2 class="h5 mb-1"><?= esc($codigo) ?></h2>
                        <p class="text-muted mb-3"><?= esc($detalle) ?></p>
                        <div class="d-flex flex-wrap gap-2 mb-3">
                            <span class="badge text-bg-light border"><i class="bi bi-clock me-1"></i><?= (int) $ruta['tiempo_estimado'] ?> min</span>
                            <span class="badge text-bg-light border"><i class="bi bi-geo-alt me-1"></i><?= pluralizar((int) $ruta['total_estaciones'], 'estación', 'estaciones') ?></span>
                        </div>
                        <a class="btn btn-outline-primary mt-auto" href="<?= base_url('ruta-recorrido/' . (int) $ruta['id']) ?>">
                            <i class="bi bi-map me-1"></i>Ver recorrido
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
<?= $this->endSection() ?>
