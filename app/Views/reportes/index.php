<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Reportes<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?= page_head('Reportes', 'Incidencias enviadas por los ciudadanos. Cambia su estado a medida que avances.') ?>

<?php
// Enlaces de filtro que conservan el otro filtro activo
$url = static function (string $estado, string $sentido): string {
    $q = array_filter(['estado' => $estado, 'sentido' => $sentido], static fn (string $v): bool => $v !== '');

    return base_url('reportes') . ($q !== [] ? '?' . http_build_query($q) : '');
};
?>
<nav class="chips" aria-label="Filtrar por estado">
    <a class="chip<?= $estadoActual === '' ? ' active' : '' ?>" href="<?= $url('', $sentidoActual) ?>">
        Todos <small><?= (int) $conteo['total'] ?></small>
    </a>
    <?php foreach ($estados as $estado): ?>
        <a class="chip<?= $estadoActual === $estado ? ' active' : '' ?>" href="<?= $url($estado, $sentidoActual) ?>">
            <?= esc($estado) ?> <small><?= (int) $conteo[$estado] ?></small>
        </a>
    <?php endforeach; ?>
</nav>

<nav class="chips" aria-label="Filtrar por sentido">
    <a class="chip<?= $sentidoActual === '' ? ' active' : '' ?>" href="<?= $url($estadoActual, '') ?>">Todos los sentidos</a>
    <?php foreach ($sentidos as $sentido): ?>
        <a class="chip<?= $sentidoActual === $sentido ? ' active' : '' ?>" href="<?= $url($estadoActual, $sentido) ?>">
            <?= esc($sentido) ?>
        </a>
    <?php endforeach; ?>
</nav>

<div class="card table-card">
    <?php if (empty($reportes)): ?>
        <div class="empty-state"><i class="bi bi-clipboard-check"></i>No hay reportes<?= ($estadoActual !== '' || $sentidoActual !== '') ? ' con esos filtros' : '' ?>.</div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Fecha</th>
                        <th>Usuario</th>
                        <th>Estación</th>
                        <th>Tipo</th>
                        <th>Sentido</th>
                        <th>Descripción</th>
                        <th>Estado</th>
                        <th>Cambiar estado</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($reportes as $reporte): ?>
                    <tr>
                        <td><?= (int) $reporte['id'] ?></td>
                        <td class="text-nowrap"><?= fecha_local($reporte['fecha_reporte']) ?></td>
                        <td><?= esc($reporte['usuario_nombre']) ?></td>
                        <td><?= esc($reporte['estacion_nombre']) ?></td>
                        <td><?= esc($reporte['tipo']) ?></td>
                        <td><?= badge_sentido($reporte['sentido'] ?? null) ?></td>
                        <td class="cell-wrap"><?= esc($reporte['descripcion']) ?></td>
                        <td><?= badge_reporte($reporte['estado']) ?></td>
                        <td>
                            <form method="post" action="<?= base_url('reportes/cambiar-estado/' . (int) $reporte['id']) ?>" class="d-flex gap-1" style="min-width: 190px">
                                <?= csrf_field() ?>
                                <select name="estado" class="form-select form-select-sm" aria-label="Estado del reporte <?= (int) $reporte['id'] ?>">
                                    <?php foreach ($estados as $estado): ?>
                                        <option value="<?= esc($estado, 'attr') ?>" <?= $reporte['estado'] === $estado ? 'selected' : '' ?>><?= esc($estado) ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <button type="submit" class="btn btn-primary btn-sm btn-icon" title="Guardar estado" aria-label="Guardar estado">
                                    <i class="bi bi-check-lg"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
