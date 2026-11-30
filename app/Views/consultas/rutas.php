<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1">

    <title>
        Rutas Disponibles
    </title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

</head>

<body class="bg-light">

    <nav class="navbar navbar-dark bg-primary shadow">

        <div class="container-fluid">

            <span class="navbar-brand">

                🚏 Rutas Disponibles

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

            <div class="card-header bg-primary text-white">

                Consulta de Rutas

            </div>

            <div class="card-body">

                <div class="table-responsive">

                    <table
                        class="table table-striped
                               table-hover align-middle">

                        <thead>

                            <tr>

                                <th>Ruta</th>

                                <th>Tiempo Estimado</th>

                                <th>Acción</th>

                            </tr>

                        </thead>

                        <tbody>

                        <?php foreach($rutas as $ruta): ?>

                            <tr>

                                <td>

                                    <strong>

                                        <?= $ruta['nombre'] ?>

                                    </strong>

                                </td>

                                <td>

                                    <span class="badge bg-info">

                                        <?= $ruta['tiempo_estimado'] ?>
                                        min

                                    </span>

                                </td>

                                <td>

                                    <a
                                        href="/ruta-recorrido/<?= $ruta['id'] ?>"
                                        class="btn btn-primary btn-sm">

                                        🗺️ Ver Recorrido

                                    </a>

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