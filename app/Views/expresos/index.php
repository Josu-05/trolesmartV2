<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Expresos<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?= page_head(
    'Expresos',
    'No tienen ruta fija: la ruta se elige al enviarlos. Van directo a la estación elegida y luego siguen hasta la terminal más cercana.',
    '<a class="btn btn-light" href="' . base_url('unidades/create') . '"><i class="bi bi-plus-lg me-1"></i>Nuevo expreso</a>'
) ?>

<div data-flota-url="<?= base_url('unidades/estado') ?>">
<?php if (empty($expresos)): ?>
    <div class="card"><div class="empty-state">
        <i class="bi bi-lightning-charge"></i>
        Aún no hay expresos. <a href="<?= base_url('unidades/create') ?>">Registra el primero</a> con el tipo "Expreso".
    </div></div>
<?php else: ?>
    <div class="row g-3">
    <?php foreach ($expresos as $expreso): ?>
        <?php
        $viaje      = $expreso['viaje'] ?? null;
        $libre      = ! $viaje;
        $disponible = $libre && $expreso['estado'] === 'Disponible';
        ?>
        <div class="col-md-6 col-xl-4">
            <div class="card h-100"<?= $viaje ? ' data-viaje-id="' . (int) $expreso['id'] . '"' : '' ?>>
                <div class="card-body d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <h2 class="h5 mb-0"><?= esc($expreso['codigo']) ?></h2>
                            <small class="text-muted"><?= esc($expreso['placa']) ?> · <?= (int) $expreso['capacidad'] ?> pasajeros</small>
                        </div>
                        <?= badge_unidad($expreso['estado']) ?>
                    </div>

                    <?php if ($viaje): ?>
                        <div class="small mb-1">
                            <?php if (($expreso['ruta_nombre'] ?? '') !== ''): ?>
                                <span class="text-muted">Ruta:</span> <?= esc(ruta_partes($expreso['ruta_nombre'])[0]) ?>
                            <?php endif; ?>
                        </div>
                        <div class="small">
                            <strong data-campo="ultima"><?= esc($viaje['ultima']) ?></strong>
                            <i class="bi bi-arrow-right mx-1"></i>
                            <span data-campo="siguiente"><?= esc($viaje['siguiente'] ?? '—') ?></span>
                        </div>
                        <div class="progress my-2" role="progressbar" aria-label="Avance del recorrido"
                             aria-valuenow="<?= (int) $viaje['progreso'] ?>" aria-valuemin="0" aria-valuemax="100" style="height: 6px">
                            <div class="progress-bar" data-campo="barra" style="width: <?= (int) $viaje['progreso'] ?>%"></div>
                        </div>
                        <div class="small text-muted">
                            Termina en <span data-campo="destino"><?= esc($viaje['destino']) ?></span>
                            en <span data-campo="restante"><?= (int) $viaje['restante'] ?></span> min
                            <?php if ($viaje['congestion'] !== null): ?>
                                <span class="badge text-bg-warning ms-1" data-campo="directo"<?= $viaje['directo'] ? '' : ' hidden' ?>>Directo a <?= esc($viaje['congestion']) ?></span>
                            <?php endif; ?>
                        </div>
                    <?php else: ?>
                        <p class="mb-3"><i class="bi bi-geo-alt me-1"></i>En <strong><?= esc($expreso['estacion_actual_nombre']) ?></strong></p>

                        <!-- Reubicar en una terminal -->
                        <form method="post" action="<?= base_url('expresos/reubicar/' . (int) $expreso['id']) ?>" class="mb-3">
                            <?= csrf_field() ?>
                            <label class="form-label small mb-1" for="terminal-<?= (int) $expreso['id'] ?>">Reubicar en una terminal</label>
                            <div class="input-group input-group-sm">
                                <select class="form-select" id="terminal-<?= (int) $expreso['id'] ?>" name="estacion_id" required>
                                    <option value="">Elige la terminal</option>
                                    <?php foreach ($terminales as $terminal): ?>
                                        <option value="<?= (int) $terminal['id'] ?>"><?= esc($terminal['nombre']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <button type="submit" class="btn btn-outline-secondary">Reubicar</button>
                            </div>
                        </form>

                        <!-- Enviar a una estación -->
                        <?php if ($disponible): ?>
                            <form method="post" action="<?= base_url('expresos/enviar/' . (int) $expreso['id']) ?>" class="mt-auto">
                                <?= csrf_field() ?>
                                <label class="form-label small mb-1" for="destino-<?= (int) $expreso['id'] ?>">Enviar a una estación</label>
                                <select class="form-select form-select-sm mb-2" id="destino-<?= (int) $expreso['id'] ?>" name="estacion_id" required>
                                    <option value="">Elige la estación</option>
                                    <?php foreach ($estaciones as $estacion): ?>
                                        <option value="<?= (int) $estacion['id'] ?>"><?= esc($estacion['nombre']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <div class="input-group input-group-sm">
                                    <select class="form-select" name="sentido" aria-label="Sentido" required>
                                        <option value="">Sentido</option>
                                        <?php foreach ($sentidos as $sentido): ?>
                                            <option value="<?= esc($sentido, 'attr') ?>"><?= esc($sentido) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <button type="submit" class="btn btn-warning fw-semibold"><i class="bi bi-lightning-charge me-1"></i>Enviar</button>
                                </div>
                            </form>
                        <?php else: ?>
                            <p class="small text-muted mt-auto mb-0">Solo se puede enviar un expreso con estado Disponible.</p>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
    </div>
<?php endif; ?>
</div>
<?= $this->endSection() ?>
