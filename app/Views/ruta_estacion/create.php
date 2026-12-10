<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Agregar parada<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?= page_head('Agregar parada', 'Asigna una estación a una ruta y define su posición.') ?>
<?= $this->include('ruta_estacion/_form') ?>
<?= $this->endSection() ?>
