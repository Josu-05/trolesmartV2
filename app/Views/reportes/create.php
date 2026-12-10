<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Reportar un problema<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?= page_head('Reportar un problema', 'Cuéntanos qué pasó y en qué estación. Podrás seguir el estado en Mis reportes.') ?>

<form method="post" action="<?= base_url('reportes/store') ?>" class="card form-card needs-validation" novalidate>
    <?= csrf_field() ?>

    <div class="card-body p-4">
        <?= ui_select('estacion_id', 'Estación', array_column($estaciones, 'nombre', 'id'), ui_old('estacion_id'), ['required' => true], 'Selecciona una estación') ?>

        <?= ui_select('tipo', 'Tipo de problema', ui_lista(\App\Models\ReporteModel::TIPOS), ui_old('tipo'), ['required' => true], 'Selecciona el tipo') ?>

        <?= ui_campo('descripcion', 'Descripción', ui_old('descripcion'), [
            'type'        => 'textarea',
            'required'    => true,
            'minlength'   => 10,
            'maxlength'   => 1000,
            'rows'        => 5,
            'placeholder' => 'Ej.: Hay una fila muy larga y las unidades tardan más de 15 minutos.',
        ], 'Entre 10 y 1000 caracteres.') ?>
    </div>

    <div class="card-footer bg-white d-flex justify-content-end gap-2 p-3">
        <a class="btn btn-light" href="<?= base_url() ?>">Cancelar</a>
        <button type="submit" class="btn btn-primary"><i class="bi bi-send me-1"></i>Enviar reporte</button>
    </div>
</form>
<?= $this->endSection() ?>
