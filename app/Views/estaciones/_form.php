<?php
$editando = isset($estacion);

// Tras un error de validación se respeta lo que el usuario dejó marcado o desmarcado
$hayViejo = old('nombre', null, false) !== null;
$marcado  = $hayViejo ? old('es_terminal', null, false) !== null : (bool) ($estacion['es_terminal'] ?? 0);
?>
<form method="post" class="card form-card needs-validation" novalidate
      action="<?= base_url($editando ? 'estaciones/update/' . (int) $estacion['id'] : 'estaciones/store') ?>">
    <?= csrf_field() ?>

    <div class="card-body p-4">
        <?= ui_campo('nombre', 'Nombre de la estación', ui_old('nombre', $estacion['nombre'] ?? ''), [
            'required'    => true,
            'minlength'   => 3,
            'maxlength'   => 100,
            'placeholder' => 'El Ejido',
        ]) ?>

        <?= ui_campo('ubicacion', 'Ubicación', ui_old('ubicacion', $estacion['ubicacion'] ?? ''), [
            'required'    => true,
            'minlength'   => 3,
            'maxlength'   => 255,
            'placeholder' => 'Parque El Ejido',
        ]) ?>

        <?= ui_check('es_terminal', 'Es terminal', $marcado, 'Estaciones grandes donde empiezan o terminan las rutas. Los expresos terminan su recorrido en la terminal más cercana.') ?>
    </div>

    <div class="card-footer bg-white d-flex justify-content-end gap-2 p-3">
        <a class="btn btn-light" href="<?= base_url('estaciones') ?>">Cancelar</a>
        <button type="submit" class="btn btn-primary"><?= $editando ? 'Guardar cambios' : 'Registrar estación' ?></button>
    </div>
</form>
