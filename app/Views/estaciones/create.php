<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1">

    <title>
        Nueva Estación
    </title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

</head>

<body class="bg-light">

    <nav class="navbar navbar-dark bg-primary shadow">

        <div class="container-fluid">

            <span class="navbar-brand">

                🏢 Nueva Estación

            </span>

            <a
                href="/estaciones"
                class="btn btn-light">

                Volver

            </a>

        </div>

    </nav>

    <div class="container mt-4">

        <div class="row justify-content-center">

            <div class="col-md-6">

                <div class="card shadow">

                    <div class="card-header bg-success text-white">

                        Registrar Estación

                    </div>

                    <div class="card-body">

                        <form
                            action="/estaciones/store"
                            method="post">

                            <div class="mb-3">

                                <label
                                    class="form-label">

                                    Nombre de la Estación

                                </label>

                                <input
                                    type="text"
                                    name="nombre"
                                    class="form-control"
                                    required>

                            </div>

                            <div class="mb-3">

                                <label
                                    class="form-label">

                                    Ubicación

                                </label>

                                <input
                                    type="text"
                                    name="ubicacion"
                                    class="form-control"
                                    required>

                            </div>

                            <div class="d-flex gap-2">

                                <button
                                    type="submit"
                                    class="btn btn-success">

                                    💾 Guardar Estación

                                </button>

                                <a
                                    href="/estaciones"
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