<?= $this->extend('layouts/auth') ?>

<?= $this->section('title') ?>Iniciar sesión<?= $this->endSection() ?>

<?= $this->section('content') ?>
<h1 class="mb-1">Iniciar sesión</h1>
<p class="text-muted mb-4">Consulta rutas y estaciones, o reporta un problema en el servicio.</p>

<form method="post" action="<?= base_url('login') ?>" class="needs-validation" novalidate>
    <?= csrf_field() ?>

    <?= ui_campo('correo', 'Correo electrónico', previo('correo'), [
        'type'         => 'email',
        'required'     => true,
        'maxlength'    => 100,
        'autocomplete' => 'email',
        'placeholder'  => 'nombre@correo.com',
        'autofocus'    => true,
    ]) ?>

    <?= ui_campo('password', 'Contraseña', '', [
        'type'         => 'password',
        'required'     => true,
        'maxlength'    => 72,
        'autocomplete' => 'current-password',
    ]) ?>

    <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">Iniciar sesión</button>
</form>

<p class="text-center text-muted mt-4 mb-0">
    ¿Aún no tienes cuenta? <a href="<?= base_url('registro') ?>">Crear una cuenta</a>
</p>
<?= $this->endSection() ?>
