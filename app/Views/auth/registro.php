<?= $this->extend('layouts/auth') ?>

<?= $this->section('title') ?>Crear cuenta<?= $this->endSection() ?>

<?= $this->section('content') ?>
<h1 class="mb-1">Crear cuenta</h1>
<p class="text-muted mb-4">Regístrate como ciudadano para reportar incidencias y darles seguimiento.</p>

<form method="post" action="<?= base_url('registro') ?>" class="needs-validation" novalidate>
    <?= csrf_field() ?>

    <?= ui_campo('nombre', 'Nombre completo', previo('nombre'), [
        'required'     => true,
        'minlength'    => 3,
        'maxlength'    => 100,
        'autocomplete' => 'name',
        'autofocus'    => true,
    ]) ?>

    <?= ui_campo('correo', 'Correo electrónico', previo('correo'), [
        'type'         => 'email',
        'required'     => true,
        'maxlength'    => 100,
        'autocomplete' => 'email',
        'placeholder'  => 'nombre@correo.com',
    ]) ?>

    <?= ui_campo('password', 'Contraseña', '', [
        'type'         => 'password',
        'required'     => true,
        'minlength'    => 8,
        'maxlength'    => 72,
        'autocomplete' => 'new-password',
    ], 'Mínimo 8 caracteres.') ?>

    <?= ui_campo('password_confirm', 'Repite la contraseña', '', [
        'type'         => 'password',
        'required'     => true,
        'maxlength'    => 72,
        'autocomplete' => 'new-password',
    ]) ?>

    <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">Crear cuenta</button>
</form>

<p class="text-center text-muted mt-4 mb-0">
    ¿Ya tienes cuenta? <a href="<?= base_url('login') ?>">Iniciar sesión</a>
</p>
<?= $this->endSection() ?>
