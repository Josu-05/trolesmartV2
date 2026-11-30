<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1">

    <title>
        Gestión de Reportes
    </title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

</head>

<body class="bg-light">

    <nav class="navbar navbar-dark bg-primary shadow">

        <div class="container-fluid">

            <span class="navbar-brand">

                📋 Gestión de Reportes

            </span>

            <a
                href="/"
                class="btn btn-light">

                Dashboard

            </a>

        </div>

    </nav>

    <div class="container mt-4">

        <?php if(session()->getFlashdata('success')): ?>

            <div class="alert alert-success">

                <?= session()->getFlashdata('success') ?>

            </div>

        <?php endif; ?>

        <div class="card shadow">

            <div class="card-header bg-primary text-white">

                Reportes Registrados

            </div>

            <div class="card-body">

                <div class="table-responsive">

                    <table
                        class="table table-striped
                               table-hover align-middle">

                        <thead>

                            <tr>

                                <th>ID</th>

                                <th>Usuario</th>

                                <th>Estación</th>

                                <th>Tipo</th>

                                <th>Descripción</th>

                                <th>Estado</th>

                                <th>Cambiar Estado</th>

                            </tr>

                        </thead>

                        <tbody>

                        <?php foreach($reportes as $reporte): ?>

                            <tr>

                                <td>

                                    <?= $reporte['id'] ?>

                                </td>

                                <td>

                                    <?= $reporte['usuario_nombre'] ?>

                                </td>

                                <td>

                                    <?= $reporte['estacion_nombre'] ?>

                                </td>

                                <td>

                                    <?= $reporte['tipo'] ?>

                                </td>

                                <td>

                                    <?= $reporte['descripcion'] ?>

                                </td>

                                <td>

                                    <?php

                                    switch($reporte['estado'])
                                    {
                                        case 'Pendiente':

                                            echo '
                                            <span class="badge bg-warning text-dark">

                                                Pendiente

                                            </span>';

                                            break;

                                        case 'En Proceso':

                                            echo '
                                            <span class="badge bg-info">

                                                En Proceso

                                            </span>';

                                            break;

                                        case 'Resuelto':

                                            echo '
                                            <span class="badge bg-success">

                                                Resuelto

                                            </span>';

                                            break;

                                        default:

                                            echo $reporte['estado'];

                                    }

                                    ?>

                                </td>

                                <td>

                                    <form
                                        action="/reportes/cambiar-estado/<?= $reporte['id'] ?>"
                                        method="post">

                                        <div class="d-flex gap-2">

                                            <select
                                                name="estado"
                                                class="form-select form-select-sm">

                                                <option
                                                    value="Pendiente"
                                                    <?= ($reporte['estado'] == 'Pendiente') ? 'selected' : '' ?>>

                                                    Pendiente

                                                </option>

                                                <option
                                                    value="En Proceso"
                                                    <?= ($reporte['estado'] == 'En Proceso') ? 'selected' : '' ?>>

                                                    En Proceso

                                                </option>

                                                <option
                                                    value="Resuelto"
                                                    <?= ($reporte['estado'] == 'Resuelto') ? 'selected' : '' ?>>

                                                    Resuelto

                                                </option>

                                            </select>

                                            <button
                                                type="submit"
                                                class="btn btn-primary btn-sm">

                                                Actualizar

                                            </button>

                                        </div>

                                    </form>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

        <div class="mt-3">

            <a
                href="/"
                class="btn btn-secondary">

                ← Volver al Dashboard

            </a>

        </div>

    </div>

</body>

</html>