<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Editar asignación<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?= page_head('Editar asignación', 'Cambia la estación, la ruta o el orden de la parada.') ?>
<?= $this->include('ruta_estacion/_form') ?>
<?= $this->endSection() ?>
