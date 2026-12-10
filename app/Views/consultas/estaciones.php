<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Estaciones<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?= page_head('Estaciones', 'Busca una estación y revisa cuántas rutas pasan por ella.') ?>

<div class="card table-card">
    <?php if (empty($estaciones)): ?>
        <div class="empty-state"><i class="bi bi-geo-alt"></i>No hay estaciones disponibles por ahora.</div>
    <?php else: ?>
        <div class="card-body border-bottom py-3">
            <input type="search" class="form-control" style="max-width: 320px" placeholder="Buscar estación…"
                   aria-label="Buscar estación" data-filtro="#tablaEstaciones">
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle" id="tablaEstaciones">
                <thead><tr><th>Estación</th><th>Ubicación</th><th>Rutas</th></tr></thead>
                <tbody>
                <?php foreach ($estaciones as $estacion): ?>
                    <tr>
                        <td><strong><?= esc($estacion['nombre']) ?></strong></td>
                        <td><?= esc($estacion['ubicacion']) ?></td>
                        <td><?= (int) $estacion['total_rutas'] ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
