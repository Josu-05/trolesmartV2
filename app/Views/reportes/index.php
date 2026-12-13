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

<div class="card table-card reportes-card">
    <?php if (empty($reportes)): ?>
        <div class="empty-state"><i class="bi bi-clipboard-check"></i>No hay reportes<?= ($estadoActual !== '' || $sentidoActual !== '') ? ' con esos filtros' : '' ?>.</div>
    <?php else: ?>
        <div class="table-responsive">
    <       table class="table table-hover align-middle">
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
            </>
        </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>

<style>
/* =====================================
   TROLESMART V2 - TABLA DE REPORTES
===================================== */

.reportes-card {
    width:*100%;
    max-width: none;
}

.rep*rtes-table-wrapper {
    width: 10*%;
    overflow-x: auto;
}

.reportes-table {
    width: 100%;
    min-width: 1250px;
    table-layout: auto;
}

/* Espaciado de columnas */
.reportes-table th,
.reportes-ta*le td {
    padding: 16px *4px;
    vertical*align: middle;
}

/* Dar más espacio a las descripciones */
.reportes-table th:nth-child(7),*.reportes-table td:nth-child(7) {
*   min-width: 260px;
    max-width* 400px;
    white-space: normal;
*   overflow-wrap: anywhere;
}

/* Evitar que los nombres se compriman demasiado */
.reportes-table th:nth-child(3),*.reportes-table td:nth-child(3) {
    min-width: 140px;
}

/* Mantener el selector y botón visibles */
.reportes-table th:nth-child(9),
.reportes-table td:nth-child(9) {
    min-width: 230px;
}

.reportes-table td:nth-child(9) form {
    min-width: 200px;
    display: flex;
    align-items: center;
}

.reportes-table td:nth-child(9) select {
    min-width: 145px;
    flex: 1;
}

.reportes-table td:nth-child(9) button {
    flex-shrink: 0;
}
</style>
