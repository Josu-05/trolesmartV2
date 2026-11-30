<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1">

    <title>
        Estaciones Disponibles
    </title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

</head>

<body class="bg-light">

    <nav class="navbar navbar-dark bg-primary shadow">

        <div class="container-fluid">

            <span class="navbar-brand">

                🏢 Estaciones Disponibles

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

            <div class="card-header bg-success text-white">

                Consulta de Estaciones

            </div>

            <div class="card-body">

                <div class="table-responsive">

                    <table
                        class="table table-striped
                               table-hover align-middle">

                        <thead>

                            <tr>

                                <th>ID</th>

                                <th>Nombre</th>

                                <th>Ubicación</th>

                            </tr>

                        </thead>

                        <tbody>

                        <?php foreach($estaciones as $estacion): ?>

                            <tr>

                                <td>

                                    <?= $estacion['id'] ?>

                                </td>

                                <td>

                                    <strong>

                                        <?= $estacion['nombre'] ?>

                                    </strong>

                                </td>

                                <td>

                                    <?= $estacion['ubicacion'] ?>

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