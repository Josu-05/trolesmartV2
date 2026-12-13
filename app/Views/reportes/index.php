<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>
Reportes
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<style>
/* =====================================
   TROLESMART V2 - TABLA DE REPORTES
===================================== */

.reportes-card {
    width: 100%;
    max-width: none;
}

/* Contenedor con desplazamiento horizontal */
.reportes-table-wrapper {
    width: 100%;
    max-width: 100%;
    overflow-x: auto;
}

/* Tabla principal */
.reportes-table {
    width: 100%;
    min-width: 1250px;
    table-layout: auto;
}

/* Espaciado de columnas */
.reportes-table th,
.reportes-table td {
    padding: 16px 14px;
    vertical-align: middle;
}

/* Encabezados */
.reportes-table th {
    white-space: nowrap;
}

/* Columna de fecha */
.reportes-table th:nth-child(2),
.reportes-table td:nth-child(2) {
    min-width: 155px;
    white-space: nowrap;
}

/* Columna de usuario */
.reportes-table th:nth-child(3),
.reportes-table td:nth-child(3) {
    min-width: 150px;
}

/* Columna de estación */
.reportes-table th:nth-child(4),
.reportes-table td:nth-child(4) {
    min-width: 130px;
}

/* Columna de tipo */
.reportes-table th:nth-child(5),
.reportes-table td:nth-child(5) {
    min-width: 125px;
}

/* Columna de sentido */
.reportes-table th:nth-child(6),
.reportes-table td:nth-child(6) {
    min-width: 130px;
}

/* Columna de descripción */
.reportes-table th:nth-child(7),
.reportes-table td:nth-child(7) {
    min-width: 260px;
    max-width: 400px;
    white-space: normal;
    overflow-wrap: anywhere;
}

/* Columna de estado */
.reportes-table th:nth-child(8),
.reportes-table td:nth-child(8) {
    min-width: 100px;
}

/* Columna de acciones */
.reportes-table th:nth-child(9),
.reportes-table td:nth-child(9) {
    min-width: 230px;
}

/* Formulario para cambiar estado */
.reportes-table td:nth-child(9) form {
    min-width: 200px;
    display: flex;
    align-items: center;
    gap: 8px;
}

/* Selector */
.reportes-table td:nth-child(9) select {
    min-width: 145px;
    flex: 1;
}

/* Botón guardar */
.reportes-table td:nth-child(9) button {
    flex-shrink: 0;
}

/* Ajustes para pantallas pequeñas */
@media (max-width: 768px) {
    .reportes-table {
        min-width: 1250px;
    }

    .reportes-table th,
    .reportes-table td {
        padding: 12px 10px;
    }
}
</style>

<?= page_head(
    'Reportes',
    'Incidencias enviadas por los ciudadanos. Cambia su estado a medida que avances.'
) ?>

<?php
// Enlaces de filtro que conservan el otro filtro activo
$url = static function (string $estado, string $sentido): string {
    $q = array_filter(
        [
            'estado'  => $estado,
            'sentido' => $sentido
        ],
        static fn (string $v): bool => $v !== ''
    );

    return base_url('reportes')
        . ($q !== [] ? '?' . http_build_query($q) : '');
};
?>

<!-- =====================================
     FILTROS POR ESTADO
===================================== -->

<nav class="chips" aria-label="Filtrar por estado">

    <a
        class="chip<?= $estadoActual === '' ? ' active' : '' ?>"
        href="<?= $url('', $sentidoActual) ?>"
    >
        Todos
        <small><?= (int) $conteo['total'] ?></small>
    </a>

    <?php foreach ($estados as $estado): ?>

        <a
            class="chip<?= $estadoActual === $estado ? ' active' : '' ?>"
            href="<?= $url($estado, $sentidoActual) ?>"
        >
            <?= esc($estado) ?>
            <small><?= (int) $conteo[$estado] ?></small>
        </a>

    <?php endforeach; ?>

</nav>

<!-- =====================================
     FILTROS POR SENTIDO
===================================== -->

<nav class="chips" aria-label="Filtrar por sentido">

    <a
        class="chip<?= $sentidoActual === '' ? ' active' : '' ?>"
        href="<?= $url($estadoActual, '') ?>"
    >
        Todos los sentidos
    </a>

    <?php foreach ($sentidos as $sentido): ?>

        <a
            class="chip<?= $sentidoActual === $sentido ? ' active' : '' ?>"
            href="<?= $url($estadoActual, $sentido) ?>"
        >
            <?= esc($sentido) ?>
        </a>

    <?php endforeach; ?>

</nav>

<!-- =====================================
     TABLA DE REPORTES
===================================== -->

<div class="card table-card reportes-card">

    <?php if (empty($reportes)): ?>

        <div class="empty-state">
            <i class="bi bi-clipboard-check"></i>

            No hay reportes<?= ($estadoActual !== '' || $sentidoActual !== '')
                ? ' con esos filtros'
                : '' ?>.
        </div>

    <?php else: ?>

        <div class="table-responsive reportes-table-wrapper">

            <table class="table table-hover align-middle reportes-table">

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

                            <!-- ID -->
                            <td>
                                <?= (int) $reporte['id'] ?>
                            </td>

                            <!-- Fecha -->
                            <td class="text-nowrap">
                                <?= fecha_local($reporte['fecha_reporte']) ?>
                            </td>

                            <!-- Usuario -->
                            <td>
                                <?= esc($reporte['usuario_nombre']) ?>
                            </td>

                            <!-- Estación -->
                            <td>
                                <?= esc($reporte['estacion_nombre']) ?>
                            </td>

                            <!-- Tipo -->
                            <td>
                                <?= esc($reporte['tipo']) ?>
                            </td>

                            <!-- Sentido -->
                            <td>
                                <?= badge_sentido($reporte['sentido'] ?? null) ?>
                            </td>

                            <!-- Descripción -->
                            <td class="cell-wrap">
                                <?= esc($reporte['descripcion']) ?>
                            </td>

                            <!-- Estado actual -->
                            <td>
                                <?= badge_reporte($reporte['estado']) ?>
                            </td>

                            <!-- Cambiar estado -->
                            <td>

                                <form
                                    method="post"
                                    action="<?= base_url('reportes/cambiar-estado/' . (int) $reporte['id']) ?>"
                                    class="d-flex gap-1"
                                >

                                    <?= csrf_field() ?>

                                    <select
                                        name="estado"
                                        class="form-select form-select-sm"
                                        aria-label="Estado del reporte <?= (int) $reporte['id'] ?>"
                                    >

                                        <?php foreach ($estados as $estado): ?>

                                            <option
                                                value="<?= esc($estado, 'attr') ?>"
                                                <?= $reporte['estado'] === $estado ? 'selected' : '' ?>
                                            >
                                                <?= esc($estado) ?>
                                            </option>

                                        <?php endforeach; ?>

                                    </select>

                                    <button
                                        type="submit"
                                        class="btn btn-primary btn-sm btn-icon"
                                        title="Guardar estado"
                                        aria-label="Guardar estado"
                                    >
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