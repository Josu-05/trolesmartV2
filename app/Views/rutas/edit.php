<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1">

    <title>
        Editar Ruta
    </title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

</head>

<body class="bg-light">

    <nav class="navbar navbar-dark bg-primary shadow">

        <div class="container-fluid">

            <span class="navbar-brand">

                ✏️ Editar Ruta

            </span>

            <a
                href="/rutas"
                class="btn btn-light">

                Volver

            </a>

        </div>

    </nav>

    <div class="container mt-4">

        <div class="row justify-content-center">

            <div class="col-md-6">

                <div class="card shadow">

                    <div class="card-header bg-warning">

                        Actualizar Información de Ruta

                    </div>

                    <div class="card-body">

                        <form
                            action="/rutas/update/<?= $ruta['id'] ?>"
                            method="post">

                            <div class="mb-3">

                                <label
                                    class="form-label">

                                    Nombre de la Ruta

                                </label>

                                <input
                                    type="text"
                                    name="nombre"
                                    class="form-control"
                                    value="<?= $ruta['nombre'] ?>"
                                    required>

                            </div>

                            <div class="mb-3">

                                <label
                                    class="form-label">

                                    Tiempo Estimado (minutos)

                                </label>

                                <input
                                    type="number"
                                    name="tiempo_estimado"
                                    class="form-control"
                                    value="<?= $ruta['tiempo_estimado'] ?>"
                                    min="1"
                                    required>

                            </div>

                            <div class="d-flex gap-2">

                                <button
                                    type="submit"
                                    class="btn btn-warning">

                                    💾 Actualizar

                                </button>

                                <a
                                    href="/rutas"
                                    class="btn btn-secondary">

                                    Cancelar

                                </a>

                            </div>

                        </form>

                    </div>

                </div>

            </div>

        </div>

    </div>

</body>

</html>