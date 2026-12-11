<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Mis reportes<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?= page_head(
    'Mis reportes',
    'Historial de lo que has reportado y su estado actual.',
    '<a class="btn btn-primary" href="' . base_url('reportes/create') . '"><i class="bi bi-megaphone me-1"></i>Reportar un problema</a>'
) ?>

<div class="card table-card">
    <?php if (empty($reportes)): ?>
        <div class="empty-state">
            <i class="bi bi-clipboard"></i>
            Todavía no has enviado reportes. <a href="<?= base_url('reportes/create') ?>">Envía el primero</a>.
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr><th>#</th><th>Fecha</th><th>Estación</th><th>Tipo</th><th>Sentido</th><th>Descripción</th><th>Estado</th></tr>
                </thead>
                <tbody>
                <?php foreach ($reportes as $reporte): ?>
                    <tr>
                        <td><?= (int) $reporte['id'] ?></td>
                        <td class="text-nowrap"><?= fecha_local($reporte['fecha_reporte']) ?></td>
                        <td><?= esc($reporte['estacion_nombre']) ?></td>
                        <td><?= esc($reporte['tipo']) ?></td>
                        <td><?= badge_sentido($reporte['sentido'] ?? null) ?></td>
                        <td class="cell-wrap"><?= esc($reporte['descripcion']) ?></td>
                        <td><?= badge_reporte($reporte['estado']) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
