<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1">

    <title>
        Mis Reportes
    </title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

</head>

<body class="bg-light">

    <nav class="navbar navbar-dark bg-primary shadow">

        <div class="container-fluid">

            <span class="navbar-brand">

                📋 Mis Reportes

            </span>

            <a
                href="/"
                class="btn btn-light">

                Dashboard

            </a>

        </div>

    </nav>

    <div class="container mt-4">

        <div class="card shadow">

            <div class="card-header bg-info text-white">

                Historial de Reportes

            </div>

            <div class="card-body">

                <?php if(empty($reportes)): ?>

                    <div class="alert alert-secondary">

                        No existen reportes registrados.

                    </div>

                <?php else: ?>

                    <div class="table-responsive">

                        <table
                            class="table table-striped
                                   table-hover align-middle">

                            <thead>

                                <tr>

                                    <th>ID</th>

                                    <th>Tipo</th>

                                    <th>Descripción</th>

                                    <th>Estado</th>

                                </tr>

                            </thead>

                            <tbody>

                            <?php foreach($reportes as $reporte): ?>

                                <tr>

                                    <td>

                                        <?= $reporte['id'] ?>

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

                                </tr>

                            <?php endforeach; ?>

                            </tbody>

                        </table>

                    </div>

                <?php endif; ?>

            </div>

        </div>

        <div class="mt-3">

            <a
                href="/"
                class="btn btn-secondary">

                ← Volver al Dashboard

            </a>

            <a
                href="/reportes/create"
                class="btn btn-success">

                📢 Nuevo Reporte

            </a>

        </div>

    </div>

</body>

</html>