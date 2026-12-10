<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Editar ruta<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?= page_head('Editar ruta', $ruta['nombre']) ?>
<?= $this->include('rutas/_form') ?>
<?= $this->endSection() ?>
