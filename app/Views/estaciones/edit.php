<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Editar estación<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?= page_head('Editar estación', $estacion['nombre']) ?>
<?= $this->include('estaciones/_form') ?>
<?= $this->endSection() ?>
