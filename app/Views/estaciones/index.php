<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Estaciones<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?= page_head(
    'Estaciones',
    'Paradas registradas en el sistema.',
    '<a class="btn btn-primary" href="' . base_url('estaciones/create') . '"><i class="bi bi-plus-lg me-1"></i>Nueva estación</a>'
) ?>

<div class="card table-card">
    <?php if (empty($estaciones)): ?>
        <div class="empty-state">
            <i class="bi bi-geo-alt"></i>
            Aún no hay estaciones. <a href="<?= base_url('estaciones/create') ?>">Registra la primera</a>.
        </div>
    <?php else: ?>
        <div class="card-body border-bottom py-3">
            <input type="search" class="form-control" style="max-width: 320px" placeholder="Buscar estación…"
                   aria-label="Buscar estación" data-filtro="#tablaEstaciones">
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle" id="tablaEstaciones">
                <thead>
                    <tr>
                        <th>Estación</th>
                        <th>Ubicación</th>
                        <th>Rutas</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($estaciones as $estacion): ?>
                    <tr>
                        <td>
                            <strong><?= esc($estacion['nombre']) ?></strong>
                            <?php if (! empty($estacion['es_terminal'])): ?><span class="badge text-bg-primary ms-1">Terminal</span><?php endif; ?>
                        </td>
                        <td><?= esc($estacion['ubicacion']) ?></td>
                        <td><?= (int) $estacion['total_rutas'] ?></td>
                        <td class="text-end text-nowrap">
                            <a class="btn btn-outline-primary btn-sm btn-icon" href="<?= base_url('estaciones/edit/' . (int) $estacion['id']) ?>" title="Editar" aria-label="Editar estación">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <button type="button" class="btn btn-outline-danger btn-sm btn-icon" title="Eliminar" aria-label="Eliminar estación"
                                data-eliminar="<?= base_url('estaciones/delete/' . (int) $estacion['id']) ?>"
                                data-mensaje="<?= esc('¿Eliminar la estación «' . $estacion['nombre'] . '»? Esta acción no se puede deshacer.', 'attr') ?>">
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
