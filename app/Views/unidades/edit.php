<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Editar unidad<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?= page_head('Editar unidad', $unidad['codigo'] . ' · ' . $unidad['placa']) ?>
<?= $this->include('unidades/_form') ?>
<?= $this->endSection() ?>
