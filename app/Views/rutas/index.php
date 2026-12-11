<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Rutas<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?= page_head(
    'Rutas',
    'Recorridos del sistema y su tiempo estimado.',
    '<a class="btn btn-primary" href="' . base_url('rutas/create') . '"><i class="bi bi-plus-lg me-1"></i>Nueva ruta</a>'
) ?>

<div class="card table-card">
    <?php if (empty($rutas)): ?>
        <div class="empty-state">
            <i class="bi bi-signpost-split"></i>
            Aún no hay rutas. <a href="<?= base_url('rutas/create') ?>">Crea la primera</a>.
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Ruta</th>
                        <th>Sentido</th>
                        <th>Tiempo</th>
                        <th>Estaciones</th>
                        <th>Unidades</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($rutas as $ruta): ?>
                    <?php [$codigo, $detalle] = ruta_partes($ruta['nombre']); ?>
                    <tr>
                        <td class="cell-wrap">
                            <strong><?= esc($codigo) ?></strong>
                            <?php if ($detalle !== ''): ?><div class="small text-muted"><?= esc($detalle) ?></div><?php endif; ?>
                        </td>
                        <td><?= badge_sentido($ruta['sentido'] ?? null) ?></td>
                        <td><?= (int) $ruta['tiempo_estimado'] ?> min</td>
                        <td><?= (int) $ruta['total_estaciones'] ?></td>
                        <td><?= (int) $ruta['total_unidades'] ?></td>
                        <td class="text-end text-nowrap">
                            <a class="btn btn-outline-secondary btn-sm btn-icon" href="<?= base_url('ruta-recorrido/' . (int) $ruta['id']) ?>" title="Ver recorrido" aria-label="Ver recorrido">
                                <i class="bi bi-map"></i>
                            </a>
                            <a class="btn btn-outline-primary btn-sm btn-icon" href="<?= base_url('rutas/edit/' . (int) $ruta['id']) ?>" title="Editar" aria-label="Editar ruta">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <button type="button" class="btn btn-outline-danger btn-sm btn-icon" title="Eliminar" aria-label="Eliminar ruta"
                                data-eliminar="<?= base_url('rutas/delete/' . (int) $ruta['id']) ?>"
                                data-mensaje="<?= esc('¿Eliminar la ruta «' . $ruta['nombre'] . '»? Esta acción no se puede deshacer.', 'attr') ?>">
                                <i class="bi bi-trash"></i>
                            </button>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
