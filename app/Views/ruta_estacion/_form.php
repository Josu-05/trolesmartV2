<?php
$editando = isset($asignacion);
$a        = $asignacion ?? [];
$opcRutas = array_column($rutas, 'nombre', 'id');
$opcEstac = array_column($estaciones, 'nombre', 'id');
$rutaIni  = ($rutaSel ?? 0) > 0 ? $rutaSel : '';
?>
<form method="post" class="card form-card needs-validation" novalidate
      action="<?= base_url($editando ? 'ruta-estacion/update/' . (int) $asignacion['id'] : 'ruta-estacion/store') ?>">
    <?= csrf_field() ?>

    <div class="card-body p-4">
        <?= ui_select('ruta_id', 'Ruta', $opcRutas, ui_old('ruta_id', $a['ruta_id'] ?? $rutaIni), ['required' => true], 'Selecciona una ruta') ?>

        <?= ui_select('estacion_id', 'Estación', $opcEstac, ui_old('estacion_id', $a['estacion_id'] ?? ''), ['required' => true], 'Selecciona una estación') ?>

        <?= ui_campo('orden', 'Orden en el recorrido', ui_old('orden', $a['orden'] ?? ($ordenSugerido ?? '')), [
            'type' => 'number', 'required' => true, 'min' => 1, 'max' => 200, 'inputmode' => 'numeric',
        ], 'Posición de la parada (1 = primera). No puede repetirse dentro de la misma ruta.') ?>
    </div>

    <div class="card-footer bg-white d-flex justify-content-end gap-2 p-3">
        <a class="btn btn-light" href="<?= base_url('ruta-estacion') ?>">Cancelar</a>
        <button type="submit" class="btn btn-primary"><?= $editando ? 'Guardar cambios' : 'Agregar parada' ?></button>
    </div>
</form>
