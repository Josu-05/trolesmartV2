<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?><?= esAdmin() ? 'Panel' : 'Inicio' ?><?= $this->endSection() ?>

<?= $this->section('content') ?>

<?php if (esAdmin()): ?>

    <?= page_head('Panel de administración', 'Hola, ' . session('nombre') . '. Este es el estado actual del sistema.') ?>

    <div class="row g-3 mb-3">
        <?php
        $totales = [
            ['Rutas', $totalRutas, 'bi-signpost-split', '', 'rutas'],
            ['Estaciones', $totalEstaciones, 'bi-geo-alt', '', 'estaciones'],
            ['Reportes', $conteo['total'], 'bi-exclamation-triangle', 'is-warn', 'reportes'],
            ['Usuarios registrados', $totalUsuarios, 'bi-people', 'is-info', null],
        ];
        ?>
        <?php foreach ($totales as [$etiqueta, $valor, $icono, $clase, $destino]): ?>
            <div class="col-6 col-xl-3">
                <?php if ($destino): ?>
                    <a href="<?= base_url($destino) ?>" class="card action-card text-decoration-none text-reset">
                <?php else: ?>
                    <div class="card">
                <?php endif; ?>
                    <div class="stat <?= $clase ?>">
                        <span class="stat-icon"><i class="bi <?= $icono ?>"></i></span>
                        <div>
                            <div class="stat-num"><?= (int) $valor ?></div>
                            <div class="stat-label"><?= esc($etiqueta) ?></div>
                        </div>
                    </div>
                <?php if ($destino): ?></a><?php else: ?></div><?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="row g-3 mb-4">
        <?php
        $porEstado = [
            ['Pendiente', 'Pendientes', 'bi-hourglass-split', 'is-warn'],
            ['En Proceso', 'En proceso', 'bi-arrow-repeat', 'is-info'],
            ['Resuelto', 'Resueltos', 'bi-check2-circle', 'is-ok'],
        ];
        ?>
        <?php foreach ($porEstado as [$estado, $etiqueta, $icono, $clase]): ?>
            <div class="col-12 col-md-4">
                <a href="<?= base_url('reportes') . '?estado=' . rawurlencode($estado) ?>" class="card action-card text-decoration-none text-reset">
                    <div class="stat <?= $clase ?>">
                        <span class="stat-icon"><i class="bi <?= $icono ?>"></i></span>
                        <div>
                            <div class="stat-num"><?= (int) $conteo[$estado] ?></div>
                            <div class="stat-label"><?= esc($etiqueta) ?></div>
                        </div>
                    </div>
                </a>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-lg-7">
            <div class="card table-card h-100">
                <div class="card-header">Incidencias abiertas por estación</div>
                <?php if (empty($reportesPorEstacion)): ?>
                    <div class="empty-state"><i class="bi bi-emoji-smile"></i>No hay incidencias abiertas.</div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead><tr><th>Estación</th><th>Abiertas</th><th>Nivel</th></tr></thead>
                            <tbody>
                            <?php foreach ($reportesPorEstacion as $fila): ?>
                                <?php $n = (int) $fila['total_reportes']; ?>
                                <tr>
                                    <td><?= esc($fila['nombre']) ?></td>
                                    <td><?= $n ?></td>
                                    <td>
                                        <?php if ($n >= 10): ?>
                                            <span class="badge text-bg-danger">Crítico</span>
                                        <?php elseif ($n >= 5): ?>
                                            <span class="badge text-bg-warning">Atención</span>
                                        <?php else: ?>
                                            <span class="badge text-bg-success">Normal</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="col-lg-5 d-flex flex-column gap-3">
            <div class="card">
                <div class="card-header">Estación más crítica</div>
                <div class="card-body">
                    <?php if ($estacionCritica): ?>
                        <?php $n = (int) $estacionCritica['total_reportes']; ?>
                        <h2 class="h5 mb-1"><?= esc($estacionCritica['nombre']) ?></h2>
                        <p class="text-muted"><?= pluralizar($n, 'reporte activo', 'reportes activos') ?></p>
                        <?php if ($n >= 10): ?>
                            <div class="alert alert-danger mb-0">Acción recomendada: asignar unidades adicionales.</div>
                        <?php elseif ($n >= 5): ?>
                            <div class="alert alert-warning mb-0">Acción recomendada: supervisar la estación.</div>
                        <?php else: ?>
                            <div class="alert alert-success mb-0">Operación normal.</div>
                        <?php endif; ?>
                    <?php else: ?>
                        <div class="alert alert-secondary mb-0">No hay reportes activos.</div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="card">
                <div class="card-header">Gestión de congestión</div>
                <div class="card-body">
                    <?php if ($congestionCritica): ?>
                        <?php $n = (int) $congestionCritica['total_congestion']; ?>
                        <h2 class="h5 mb-1"><?= esc($congestionCritica['nombre']) ?></h2>
                        <p class="mb-1"><?= badge_sentido($congestionCritica['sentido']) ?></p>
                        <p class="text-muted">
                            <?= pluralizar($n, 'reporte de congestión', 'reportes de congestión') ?>
                            <?php if ($congestionCritica['sin_sentido'] > 0): ?>
                                <br><small>Incluye <?= (int) $congestionCritica['sin_sentido'] ?> sin sentido especificado.</small>
                            <?php endif; ?>
                        </p>

                        <?php if ($despacho['recomendados'] === 0): ?>
                            <div class="alert alert-success mb-0">Operación normal.</div>
                        <?php else: ?>
                            <div class="alert alert-<?= $despacho['recomendados'] === 2 ? 'danger' : 'warning' ?> mb-3">
                                Recomendación: enviar <?= pluralizar($despacho['recomendados'], 'expreso', 'expresos') ?>.
                            </div>

                            <?php if ($despacho['enCamino'] > 0): ?>
                                <p class="small text-muted mb-2">
                                    <i class="bi bi-bus-front me-1"></i><?= pluralizar($despacho['enCamino'], 'expreso ya va', 'expresos ya van') ?> en camino directo.
                                </p>
                            <?php endif; ?>

                            <?php if ($despacho['faltan'] === 0): ?>
                                <div class="alert alert-info mb-0">Ya hay suficientes expresos en camino a esta estación.</div>
                            <?php elseif ($despacho['puedenLlegar'] === 0): ?>
                                <div class="alert alert-secondary mb-0">
                                    <?= $despacho['disponibles'] === 0
                                        ? 'No hay expresos disponibles.'
                                        : 'Hay ' . pluralizar($despacho['disponibles'], 'expreso disponible', 'expresos disponibles')
                                            . ', pero ninguno puede llegar a esta estación en este sentido. Reubica uno en una terminal desde el módulo Expresos.' ?>
                                </div>
                            <?php else: ?>
                                <?php $enviar = min($despacho['faltan'], $despacho['puedenLlegar']); ?>
                                <form method="post" action="<?= base_url('expresos/enviar-congestion') ?>">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="estacion_id" value="<?= (int) $congestionCritica['estacion_id'] ?>">
                                    <input type="hidden" name="sentido" value="<?= esc($congestionCritica['sentido'], 'attr') ?>">
                                    <button type="submit" class="btn btn-warning w-100 fw-semibold">
                                        <i class="bi bi-lightning-charge me-1"></i>Enviar <?= pluralizar($enviar, 'expreso', 'expresos') ?>
                                    </button>
                                </form>
                                <?php if ($enviar < $despacho['faltan']): ?>
                                    <p class="form-text mb-0 mt-2">Solo <?= $enviar ?> puede llegar; los demás no tienen ruta hasta esta estación.</p>
                                <?php endif; ?>
                            <?php endif; ?>
                        <?php endif; ?>
                    <?php else: ?>
                        <div class="alert alert-secondary mb-0">No hay reportes de congestión activos.</div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-3" data-flota-url="<?= base_url('unidades/estado') ?>">
        <div class="col-lg-6">
            <div class="card table-card h-100">
                <div class="card-header d-flex justify-content-between">
                    <span>Flota en ruta</span>
                    <small class="text-muted fw-normal"><?= (int) $enServicio ?> de <?= (int) $totalUnidades ?> unidades en servicio</small>
                </div>
                <?php if (empty($flotaEnRuta)): ?>
                    <div class="empty-state">
                        <i class="bi bi-bus-front"></i>No hay unidades en recorrido.<br>
                        <a href="<?= base_url('unidades') ?>">Inicia un recorrido desde Unidades</a>.
                    </div>
                <?php else: ?>
                    <ul class="list-group list-group-flush">
                        <?php foreach ($flotaEnRuta as $unidad): ?>
                            <?php $v = $unidad['viaje']; ?>
                            <li class="list-group-item" data-viaje-id="<?= (int) $unidad['id'] ?>">
                                <div class="d-flex justify-content-between align-items-center">
                                    <strong>
                                        <?= esc($unidad['codigo']) ?>
                                        <?php if ($unidad['tipo'] === 'Expreso'): ?><span class="badge text-bg-warning ms-1">Expreso</span><?php endif; ?>
                                    </strong>
                                    <small class="text-muted"><?= esc(ruta_partes($unidad['ruta_nombre'])[0]) ?></small>
                                </div>
                                <div class="small mt-1">
                                    <strong data-campo="ultima"><?= esc($v['ultima']) ?></strong>
                                    <i class="bi bi-arrow-right mx-1"></i>
                                    <span data-campo="siguiente"><?= esc($v['siguiente'] ?? '—') ?></span>
                                </div>
                                <div class="progress my-1" role="progressbar" aria-label="Avance del recorrido"
                                     aria-valuenow="<?= (int) $v['progreso'] ?>" aria-valuemin="0" aria-valuemax="100" style="height: 6px">
                                    <div class="progress-bar" data-campo="barra" style="width: <?= (int) $v['progreso'] ?>%"></div>
                                </div>
                                <div class="small text-muted">
                                    Llega a <span data-campo="destino"><?= esc($v['destino']) ?></span>
                                    en <span data-campo="restante"><?= (int) $v['restante'] ?></span> min
                                    <?php if ($v['congestion'] !== null): ?>
                                        <span class="badge text-bg-warning ms-1" data-campo="directo"<?= $v['directo'] ? '' : ' hidden' ?>>Directo a <?= esc($v['congestion']) ?></span>
                                    <?php endif; ?>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card table-card h-100">
                <div class="card-header d-flex justify-content-between">
                    <span>Expresos disponibles</span>
                    <a href="<?= base_url('expresos') ?>" class="small fw-normal">Ir a Expresos</a>
                </div>
                <?php if (empty($expresosDisponibles)): ?>
                    <div class="empty-state"><i class="bi bi-bus-front"></i>No hay expresos disponibles.</div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead><tr><th>Código</th><th>Capacidad</th><th>Está en</th></tr></thead>
                            <tbody>
                            <?php foreach ($expresosDisponibles as $expreso): ?>
                                <tr>
                                    <td><strong><?= esc($expreso['codigo']) ?></strong></td>
                                    <td><?= (int) $expreso['capacidad'] ?></td>
                                    <td><?= esc($expreso['estacion_actual_nombre']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="card table-card">
        <div class="card-header d-flex justify-content-between">
            <span>Últimos reportes</span>
            <a href="<?= base_url('reportes') ?>" class="small fw-normal">Ver todos</a>
        </div>
        <?php if (empty($ultimosReportes)): ?>
            <div class="empty-state"><i class="bi bi-clipboard"></i>Aún no hay reportes.</div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead><tr><th>Estación</th><th>Tipo</th><th>Estado</th></tr></thead>
                    <tbody>
                    <?php foreach ($ultimosReportes as $reporte): ?>
                        <tr>
                            <td>
                                <?= esc($reporte['estacion_nombre']) ?>
                                <div class="small text-muted"><?= esc($reporte['usuario_nombre']) ?> · <?= fecha_local($reporte['fecha_reporte'], 'd/m H:i') ?></div>
                            </td>
                            <td><?= esc($reporte['tipo']) ?></td>
                            <td><?= badge_reporte($reporte['estado']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

<?php else: ?>

    <?= page_head('Hola, ' . session('nombre'), 'Consulta rutas y estaciones, o avísanos si algo no funciona en el servicio.') ?>

    <div class="row g-3 mb-4">
        <?php
        $accesos = [
            ['consultar-rutas', 'Rutas y recorridos', 'Mira las paradas de cada ruta en orden.', 'bi-signpost-split'],
            ['consultar-estaciones', 'Estaciones', 'Encuentra una estación y las rutas que la sirven.', 'bi-geo-alt'],
            ['reportes/create', 'Reportar un problema', 'Congestión, retrasos, daños o inseguridad.', 'bi-megaphone'],
            ['mis-reportes', 'Mis reportes', 'Revisa el estado de lo que has reportado.', 'bi-clipboard-check'],
        ];
        ?>
        <?php foreach ($accesos as [$destino, $titulo, $descripcion, $icono]): ?>
            <div class="col-md-6 col-xl-3">
                <a href="<?= base_url($destino) ?>" class="card action-card h-100 text-decoration-none text-reset">
                    <div class="card-body d-flex gap-3">
                        <span class="stat-icon"><i class="bi <?= $icono ?>"></i></span>
                        <div>
                            <strong><?= esc($titulo) ?></strong>
                            <div class="text-muted small"><?= esc($descripcion) ?></div>
                        </div>
                    </div>
                </a>
            </div>
        <?php endforeach; ?>
    </div>

    <h2 class="h5 mb-3">Tus reportes</h2>

    <div class="row g-3 mb-3">
        <?php
        $resumen = [
            ['Enviados', $conteo['total'], 'bi-send', ''],
            ['Pendientes', $conteo['Pendiente'], 'bi-hourglass-split', 'is-warn'],
            ['En proceso', $conteo['En Proceso'], 'bi-arrow-repeat', 'is-info'],
            ['Resueltos', $conteo['Resuelto'], 'bi-check2-circle', 'is-ok'],
        ];
        ?>
        <?php foreach ($resumen as [$etiqueta, $valor, $icono, $clase]): ?>
            <div class="col-6 col-xl-3">
                <div class="card">
                    <div class="stat <?= $clase ?>">
                        <span class="stat-icon"><i class="bi <?= $icono ?>"></i></span>
                        <div>
                            <div class="stat-num"><?= (int) $valor ?></div>
                            <div class="stat-label"><?= esc($etiqueta) ?></div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <?php if (! empty($ultimosReportes)): ?>
        <div class="card table-card">
            <div class="card-header d-flex justify-content-between">
                <span>Últimos reportes</span>
                <a href="<?= base_url('mis-reportes') ?>" class="small fw-normal">Ver todos</a>
            </div>
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead><tr><th>Fecha</th><th>Estación</th><th>Tipo</th><th>Estado</th></tr></thead>
                    <tbody>
                    <?php foreach ($ultimosReportes as $reporte): ?>
                        <tr>
                            <td><?= fecha_local($reporte['fecha_reporte']) ?></td>
                            <td><?= esc($reporte['estacion_nombre']) ?></td>
                            <td><?= esc($reporte['tipo']) ?></td>
                            <td><?= badge_reporte($reporte['estado']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>

<?php endif; ?>

<?= $this->endSection() ?>
