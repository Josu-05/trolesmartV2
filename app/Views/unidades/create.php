<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Nueva unidad<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?= page_head('Nueva unidad', 'El código y la placa deben ser únicos.') ?>
<?= $this->include('unidades/_form') ?>
<?= $this->endSection() ?>
