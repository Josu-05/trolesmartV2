<?php $editando = isset($ruta); ?>
<form method="post" class="card form-card needs-validation" novalidate
      action="<?= base_url($editando ? 'rutas/update/' . (int) $ruta['id'] : 'rutas/store') ?>">
    <?= csrf_field() ?>

    <div class="card-body p-4">
        <?= ui_campo('nombre', 'Nombre de la ruta', ui_old('nombre', $ruta['nombre'] ?? ''), [
            'required'    => true,
            'minlength'   => 3,
            'maxlength'   => 100,
            'placeholder' => 'C1 Norte-Sur | El Labrador - El Recreo',
        ]) ?>

        <?= ui_select('sentido', 'Sentido', ui_lista(\App\Models\RutaModel::SENTIDOS), ui_old('sentido', $ruta['sentido'] ?? ''), ['required' => true], 'Selecciona el sentido') ?>

        <?= ui_campo('tiempo_estimado', 'Tiempo estimado (minutos)', ui_old('tiempo_estimado', $ruta['tiempo_estimado'] ?? ''), [
            'type'      => 'number',
            'required'  => true,
            'min'       => 1,
            'max'       => 600,
            'inputmode' => 'numeric',
        ]) ?>
    </div>

    <div class="card-footer bg-white d-flex justify-content-end gap-2 p-3">
        <a class="btn btn-light" href="<?= base_url('rutas') ?>">Cancelar</a>
        <button type="submit" class="btn btn-primary"><?= $editando ? 'Guardar cambios' : 'Registrar ruta' ?></button>
    </div>
</form>
