<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Asignaciones<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
$acciones = '';
if ($rutaSel > 0) {
    $acciones .= '<a class="btn btn-outline-secondary" href="' . base_url('ruta-recorrido/' . (int) $rutaSel) . '"><i class="bi bi-map me-1"></i>Ver recorrido</a>';
}
$acciones .= '<a class="btn btn-primary" href="' . base_url('ruta-estacion/create') . ($rutaSel > 0 ? '?ruta_id=' . (int) $rutaSel : '') . '"><i class="bi bi-plus-lg me-1"></i>Agregar parada</a>';
?>
<?= page_head('Asignaciones', 'Estaciones de cada ruta y el orden en que se recorren.', $acciones) ?>

<form method="get" action="<?= base_url('ruta-estacion') ?>" class="mb-3" style="max-width: 520px">
    <label class="form-label" for="filtroRuta">Filtrar por ruta</label>
    <select class="form-select" id="filtroRuta" name="ruta_id" data-autoenviar>
        <option value="">Todas las rutas</option>
        <?php foreach ($rutas as $ruta): ?>
            <option value="<?= (int) $ruta['id'] ?>" <?= (int) $ruta['id'] === (int) $rutaSel ? 'selected' : '' ?>>
                <?= esc($ruta['nombre']) ?>
            </option>
        <?php endforeach; ?>
    </select>
    <noscript><button type="submit" class="btn btn-secondary btn-sm mt-2">Filtrar</button></noscript>
</form>

<div class="card table-card">
    <?php if (empty($asignaciones)): ?>
        <div class="empty-state">
            <i class="bi bi-diagram-3"></i>
            No hay estaciones asignadas<?= $rutaSel > 0 ? ' a esta ruta' : '' ?> todavía.
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Orden</th>
                        <th>Estación</th>
                        <?php if ($rutaSel === 0): ?><th>Ruta</th><?php endif; ?>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($asignaciones as $fila): ?>
                    <tr>
                        <td><span class="badge text-bg-light border"><?= (int) $fila['orden'] ?></span></td>
                        <td><strong><?= esc($fila['estacion_nombre']) ?></strong></td>
                        <?php if ($rutaSel === 0): ?>
                            <td title="<?= esc($fila['ruta_nombre'], 'attr') ?>"><?= esc(ruta_partes($fila['ruta_nombre'])[0]) ?></td>
                        <?php endif; ?>
                        <td class="text-end text-nowrap">
                            <a class="btn btn-outline-primary btn-sm btn-icon" href="<?= base_url('ruta-estacion/edit/' . (int) $fila['id']) ?>" title="Editar" aria-label="Editar asignación">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <button type="button" class="btn btn-outline-danger btn-sm btn-icon" title="Quitar de la ruta" aria-label="Quitar de la ruta"
                                data-eliminar="<?= base_url('ruta-estacion/delete/' . (int) $fila['id']) ?>"
                                data-mensaje="<?= esc('¿Quitar «' . $fila['estacion_nombre'] . '» de la ruta «' . ruta_partes($fila['ruta_nombre'])[0] . '»?', 'attr') ?>">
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
