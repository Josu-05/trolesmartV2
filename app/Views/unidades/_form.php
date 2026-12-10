<?php
$editando = isset($unidad);
$u        = $unidad ?? [];
$enViaje  = $enViaje ?? false;
$viaje    = $viaje ?? null;
$opcRutas = array_column($rutas, 'nombre', 'id');
$opcEstac = array_column($estaciones, 'nombre', 'id');

// "En servicio" solo aparece cuando la unidad ya está en recorrido; si no, se asigna con «Iniciar»
$estados = $enViaje
    ? ui_lista(array_merge(['En servicio'], \App\Models\UnidadModel::ESTADOS_MANUALES))
    : ui_lista(\App\Models\UnidadModel::ESTADOS_MANUALES);

$bloqueo = $enViaje ? ['disabled' => true] : ['required' => true];
?>
<form method="post" class="card form-card needs-validation" novalidate style="max-width: 760px"
      action="<?= base_url($editando ? 'unidades/update/' . (int) $unidad['id'] : 'unidades/store') ?>">
    <?= csrf_field() ?>

    <div class="card-body p-4">
        <?php if ($enViaje && $viaje): ?>
            <div class="alert alert-info">
                <i class="bi bi-geo-alt me-1"></i>
                Esta unidad está en recorrido: pasó por <strong><?= esc($viaje['ultima']) ?></strong>
                y llega a <strong><?= esc($viaje['destino']) ?></strong> en unos <?= (int) $viaje['restante'] ?> min.
                Su ruta y sus estaciones las calcula el sistema. Si la pasas a otro estado, el recorrido se cancela
                y queda en la última estación por la que pasó.
            </div>
        <?php endif; ?>

        <div class="row">
            <div class="col-md-6">
                <?= ui_campo('codigo', 'Código', ui_old('codigo', $u['codigo'] ?? ''), [
                    'required' => true, 'maxlength' => 20, 'placeholder' => 'TR-16',
                ]) ?>
            </div>
            <div class="col-md-6">
                <?= ui_campo('placa', 'Placa', ui_old('placa', $u['placa'] ?? ''), [
                    'required' => true, 'maxlength' => 10, 'placeholder' => 'TBQ-016',
                ]) ?>
            </div>
            <div class="col-md-4">
                <?= ui_select('tipo', 'Tipo', ui_lista(\App\Models\UnidadModel::TIPOS), ui_old('tipo', $u['tipo'] ?? 'Regular'), ['required' => true]) ?>
            </div>
            <div class="col-md-4">
                <?= ui_campo('capacidad', 'Capacidad (pasajeros)', ui_old('capacidad', $u['capacidad'] ?? ''), [
                    'type' => 'number', 'required' => true, 'min' => 1, 'max' => 300, 'inputmode' => 'numeric',
                ]) ?>
            </div>
            <div class="col-md-4">
                <?= ui_select('estado', 'Estado', $estados, ui_old('estado', $u['estado'] ?? 'Disponible'), ['required' => true]) ?>
            </div>
            <div class="col-12">
                <?= ui_select('ruta_id', 'Ruta', $opcRutas, ui_old('ruta_id', $u['ruta_id'] ?? ''), $bloqueo, 'Selecciona una ruta') ?>
            </div>
            <div class="col-md-6">
                <?= ui_select('estacion_base_id', 'Estación base', $opcEstac, ui_old('estacion_base_id', $u['estacion_base_id'] ?? ''), $bloqueo, 'Selecciona una estación') ?>
            </div>
            <div class="col-md-6">
                <?= ui_select('estacion_actual_id', 'Estación actual', $opcEstac, ui_old('estacion_actual_id', $u['estacion_actual_id'] ?? ''), $bloqueo, 'Selecciona una estación') ?>
            </div>
        </div>

        <?php if (! $enViaje): ?>
            <p class="form-text mb-0">
                La estación actual se puede cambiar mientras la unidad no esté en recorrido (por ejemplo, para dejar un expreso
                en El Labrador o El Recreo). Al llegar a su destino, la estación final pasa a ser su base automáticamente.
            </p>
        <?php endif; ?>
    </div>

    <div class="card-footer bg-white d-flex justify-content-end gap-2 p-3">
        <a class="btn btn-light" href="<?= base_url('unidades') ?>">Cancelar</a>
        <button type="submit" class="btn btn-primary"><?= $editando ? 'Guardar cambios' : 'Registrar unidad' ?></button>
    </div>
</form>
