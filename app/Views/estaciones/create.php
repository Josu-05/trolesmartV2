<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Nueva estación<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?= page_head('Nueva estación', 'Luego podrás asignarla a una o más rutas.') ?>
<?= $this->include('estaciones/_form') ?>
<?= $this->endSection() ?>
