<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1">

    <title>
        Recorrido de Ruta
    </title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

</head>

<body class="bg-light">

    <nav class="navbar navbar-dark bg-primary shadow">

        <div class="container-fluid">

            <span class="navbar-brand">

                🗺️ Recorrido de la Ruta

            </span>

            <a
                href="/consultar-rutas"
                class="btn btn-light">

                Volver

            </a>

        </div>

    </nav>

    <div class="container mt-4">

        <div class="card shadow">

            <div class="card-header bg-primary text-white">

                Estaciones del Recorrido

            </div>

            <div class="card-body">

                <?php if(empty($paradas)): ?>

                    <div class="alert alert-warning">

                        No existen estaciones registradas para esta ruta.

                    </div>

                <?php else: ?>

                    <div class="list-group">

                        <?php foreach($paradas as $index => $parada): ?>

                            <div
                                class="list-group-item">

                                <div class="d-flex align-items-center">

                                    <span
                                        class="badge bg-primary me-3">

                                        <?= $index + 1 ?>

                                    </span>

                                    <strong>

                                        <?= $parada['estacion_nombre'] ?>

                                    </strong>

                                </div>

                            </div>

                        <?php endforeach; ?>

                    </div>

                <?php endif; ?>

            </div>

        </div>

        <div class="mt-3">

            <a
                href="/consultar-rutas"
                class="btn btn-secondary">

                ← Volver a Rutas

            </a>

        </div>

    </div>

</body>

</html>