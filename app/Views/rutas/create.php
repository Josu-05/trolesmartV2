<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Nueva ruta<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?= page_head('Nueva ruta', 'Después de crearla, agrega sus estaciones desde Asignaciones.') ?>
<?= $this->include('rutas/_form') ?>
<?= $this->endSection() ?>
