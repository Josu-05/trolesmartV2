<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Unidades<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?= page_head(
    'Unidades',
    'Flota de trolebuses. La posición de las unidades en recorrido se calcula con el tiempo estimado de su ruta.',
    '<a class="btn btn-primary" href="' . base_url('unidades/create') . '"><i class="bi bi-plus-lg me-1"></i>Nueva unidad</a>'
) ?>

<div data-flota-url="<?= base_url('unidades/estado') ?>">
<div class="card table-card">
    <?php if (empty($unidades)): ?>
        <div class="empty-state">
            <i class="bi bi-bus-front"></i>
            Aún no hay unidades. <a href="<?= base_url('unidades/create') ?>">Registra la primera</a>.
        </div>
    <?php else: ?>
        <div class="card-body border-bottom py-3">
            <input type="search" class="form-control" style="max-width: 320px" placeholder="Buscar por código, placa, ruta…"
                   aria-label="Buscar unidad" data-filtro="#tablaUnidades">
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle" id="tablaUnidades">
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Placa</th>
                        <th>Tipo</th>
                        <th>Capacidad</th>
                        <th>Estado</th>
                        <th>Ruta</th>
                        <th>Posición</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($unidades as $unidad): ?>
                    <?php $viaje = $unidad['viaje'] ?? null; ?>
                    <tr<?= $viaje ? ' data-viaje-id="' . (int) $unidad['id'] . '"' : '' ?>>
                        <td><strong><?= esc($unidad['codigo']) ?></strong></td>
                        <td><?= esc($unidad['placa']) ?></td>
                        <td><?= esc($unidad['tipo']) ?></td>
                        <td><?= (int) $unidad['capacidad'] ?></td>
                        <td><?= badge_unidad($unidad['estado']) ?></td>
                        <td>
                            <?php if ($viaje): ?>
                                <span title="<?= esc($unidad['ruta_nombre'] ?? '', 'attr') ?>"><?= esc(ruta_partes($unidad['ruta_nombre'] ?? '')[0]) ?></span>
                            <?php else: ?>
                                <span class="small text-muted"><?= $unidad['tipo'] === 'Expreso' ? 'Se asigna al enviarlo' : 'Se elige al salir' ?></span>
                            <?php endif; ?>
                        </td>

                        <td class="cell-posicion">
                            <?php if ($viaje): ?>
                                <div class="small">
                                    <strong data-campo="ultima"><?= esc($viaje['ultima']) ?></strong>
                                    <i class="bi bi-arrow-right mx-1"></i>
                                    <span data-campo="siguiente"><?= esc($viaje['siguiente'] ?? '—') ?></span>
                                </div>
                                <div class="progress my-1" role="progressbar" aria-label="Avance del recorrido"
                                     aria-valuenow="<?= (int) $viaje['progreso'] ?>" aria-valuemin="0" aria-valuemax="100" style="height: 6px">
                                    <div class="progress-bar" data-campo="barra" style="width: <?= (int) $viaje['progreso'] ?>%"></div>
                                </div>
                                <div class="small text-muted">
                                    Llega a <span data-campo="destino"><?= esc($viaje['destino']) ?></span>
                                    en <span data-campo="restante"><?= (int) $viaje['restante'] ?></span> min
                                    <?php if ($viaje['congestion'] !== null): ?>
                                        <span class="badge text-bg-warning ms-1" data-campo="directo"<?= $viaje['directo'] ? '' : ' hidden' ?>>Directo a <?= esc($viaje['congestion']) ?></span>
                                    <?php endif; ?>
                                </div>
                            <?php else: ?>
                                <strong>En <?= esc($unidad['estacion_actual_nombre']) ?></strong>
                                <?php if ((int) $unidad['estacion_base_id'] !== (int) $unidad['estacion_actual_id']): ?>
                                    <div class="small text-muted">Base: <?= esc($unidad['estacion_base_nombre']) ?></div>
                                <?php endif; ?>
                            <?php endif; ?>
                        </td>

                        <td class="text-end text-nowrap">
                            <?php if (! $viaje && $unidad['estado'] === 'Disponible'): ?>
                                <?php if ($unidad['tipo'] === 'Expreso'): ?>
                                    <a class="btn btn-outline-warning btn-sm btn-icon" href="<?= base_url('expresos') ?>" title="Los expresos se envían desde el módulo Expresos" aria-label="Ir a Expresos">
                                        <i class="bi bi-lightning-charge"></i>
                                    </a>
                                <?php else: ?>
                                    <?php $opciones = $salidas[(int) $unidad['estacion_actual_id']] ?? []; ?>
                                    <?php if ($opciones !== []): ?>
                                        <form method="post" action="<?= base_url('unidades/iniciar/' . (int) $unidad['id']) ?>" class="d-inline-flex align-items-center gap-1 align-middle">
                                            <?= csrf_field() ?>
                                            <?php if (count($opciones) === 1): ?>
                                                <input type="hidden" name="ruta_id" value="<?= (int) $opciones[0]['id'] ?>">
                                                <span class="small text-muted">→ <?= esc(ruta_partes($opciones[0]['nombre'])[0]) ?></span>
                                            <?php else: ?>
                                                <select name="ruta_id" class="form-select form-select-sm" style="width: auto"
                                                        aria-label="Ruta para <?= esc($unidad['codigo'], 'attr') ?>">
                                                    <?php foreach ($opciones as $opcion): ?>
                                                        <option value="<?= (int) $opcion['id'] ?>"><?= esc(ruta_partes($opcion['nombre'])[0]) ?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                            <?php endif; ?>
                                            <button type="submit" class="btn btn-success btn-sm btn-icon" title="Iniciar recorrido" aria-label="Iniciar recorrido">
                                                <i class="bi bi-play-fill"></i>
                                            </button>
                                        </form>
                                    <?php else: ?>
                                        <button type="button" class="btn btn-outline-secondary btn-sm btn-icon" disabled
                                                title="<?= esc('Desde ' . $unidad['estacion_actual_nombre'] . ' no sale ninguna ruta. Reubica la unidad en la estación donde empieza una ruta.', 'attr') ?>"
                                                aria-label="Sin rutas disponibles desde esta estación">
                                            <i class="bi bi-play-fill"></i>
                                        </button>
                                    <?php endif; ?>
                                <?php endif; ?>
                            <?php endif; ?>

                            <a class="btn btn-outline-primary btn-sm btn-icon" href="<?= base_url('unidades/edit/' . (int) $unidad['id']) ?>" title="Editar" aria-label="Editar unidad">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <button type="button" class="btn btn-outline-danger btn-sm btn-icon" title="Eliminar" aria-label="Eliminar unidad"
                                data-eliminar="<?= base_url('unidades/delete/' . (int) $unidad['id']) ?>"
                                data-mensaje="<?= esc('¿Eliminar la unidad ' . $unidad['codigo'] . ' (' . $unidad['placa'] . ')? Esta acción no se puede deshacer.', 'attr') ?>">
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
</div>
<?= $this->endSection() ?>
