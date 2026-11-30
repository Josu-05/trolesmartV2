<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1">

    <title>
        Nuevo Reporte
    </title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

</head>

<body class="bg-light">

    <nav class="navbar navbar-dark bg-primary shadow">

        <div class="container-fluid">

            <span class="navbar-brand">

                📢 Nuevo Reporte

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

            <div class="card-header bg-warning">

                Crear Reporte Ciudadano

            </div>

            <div class="card-body">

                <form
                    action="/reportes/store"
                    method="post">

                    <div class="mb-3">

                        <label class="form-label">

                            Estación

                        </label>

                        <select
                            name="estacion_id"
                            class="form-select"
                            required>

                            <?php foreach($estaciones as $estacion): ?>

                                <option
                                    value="<?= $estacion['id'] ?>">

                                    <?= $estacion['nombre'] ?>

                                </option>

                            <?php endforeach; ?>

                        </select>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">

                            Tipo de Reporte

                        </label>

                        <select
                            name="tipo"
                            class="form-select"
                            required>

                            <option value="Congestión">
                                Congestión
                            </option>

                            <option value="Retraso">
                                Retraso
                            </option>

                            <option value="Daño en estación">
                                Daño en estación
                            </option>

                            <option value="Daño en unidad">
                                Daño en unidad
                            </option>

                            <option value="Inseguridad">
                                Inseguridad
                            </option>

                            <option value="Limpieza">
                                Limpieza
                            </option>

                            <option value="Otro">
                                Otro
                            </option>

                        </select>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">

                            Descripción

                        </label>

                        <textarea
                            name="descripcion"
                            class="form-control"
                            rows="5"
                            required></textarea>

                    </div>

                    <button
                        type="submit"
                        class="btn btn-success">

                        Enviar Reporte

                    </button>

                    <a
                        href="/"
                        class="btn btn-secondary">

                        Volver

                    </a>

                </form>

            </div>

        </div>

    </div>

</body>

</html>