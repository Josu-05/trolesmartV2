<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1">

    <title>
        Editar Asignación
    </title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

</head>

<body class="bg-light">

    <nav class="navbar navbar-dark bg-primary shadow">

        <div class="container-fluid">

            <span class="navbar-brand">

                ✏️ Editar Asignación

            </span>

            <a
                href="/ruta-estacion"
                class="btn btn-light">

                Volver

            </a>

        </div>

    </nav>

    <div class="container mt-4">

        <?php if(session()->getFlashdata('success')): ?>

            <div class="alert alert-success">

                <?= session()->getFlashdata('success') ?>

            </div>

        <?php endif; ?>

        <?php if(session()->getFlashdata('error')): ?>

            <div class="alert alert-danger">

                <?= session()->getFlashdata('error') ?>

            </div>

        <?php endif; ?>

        <div class="row justify-content-center">

            <div class="col-md-8">

                <div class="card shadow">

                    <div class="card-header bg-warning">

                        Actualizar Asignación

                    </div>

                    <div class="card-body">

                        <form
                            action="/ruta-estacion/update/<?= $asignacion['id'] ?>"
                            method="post">

                            <div class="mb-3">

                                <label class="form-label">

                                    Ruta

                                </label>

                                <select
                                    name="ruta_id"
                                    class="form-select"
                                    required>

                                    <?php foreach($rutas as $ruta): ?>

                                        <option
                                            value="<?= $ruta['id'] ?>"
                                            <?= ($ruta['id'] == $asignacion['ruta_id']) ? 'selected' : '' ?>>

                                            <?= $ruta['nombre'] ?>

                                        </option>

                                    <?php endforeach; ?>

                                </select>

                            </div>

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
                                            value="<?= $estacion['id'] ?>"
                                            <?= ($estacion['id'] == $asignacion['estacion_id']) ? 'selected' : '' ?>>

                                            <?= $estacion['nombre'] ?>

                                        </option>

                                    <?php endforeach; ?>

                                </select>

                            </div>

                            <div class="mb-3">

                                <label class="form-label">

                                    Orden de Parada

                                </label>

                                <input
                                    type="number"
                                    name="orden"
                                    min="1"
                                    value="<?= $asignacion['orden'] ?>"
                                    class="form-control"
                                    required>

                            </div>

                            <div class="d-flex gap-2">

                                <button
                                    type="submit"
                                    class="btn btn-warning">

                                    💾 Actualizar

                                </button>

                                <a
                                    href="/ruta-estacion"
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