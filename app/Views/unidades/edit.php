<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1">

    <title>
        Editar Unidad
    </title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

</head>

<body class="bg-light">

    <nav class="navbar navbar-dark bg-primary shadow">

        <div class="container-fluid">

            <span class="navbar-brand">

                ✏️ Editar Unidad

            </span>

            <a
                href="/unidades"
                class="btn btn-light">

                Volver

            </a>

        </div>

    </nav>

    <div class="container mt-4">

        <div class="row justify-content-center">

            <div class="col-lg-8">

                <div class="card shadow">

                    <div class="card-header bg-warning">

                        Actualizar Información de Unidad

                    </div>

                    <div class="card-body">

                        <form
                            action="/unidades/update/<?= $unidad['id'] ?>"
                            method="post">

                            <div class="row">

                                <div class="col-md-6 mb-3">

                                    <label class="form-label">

                                        Código

                                    </label>

                                    <input
                                        type="text"
                                        name="codigo"
                                        class="form-control"
                                        value="<?= $unidad['codigo'] ?>"
                                        required>

                                </div>

                                <div class="col-md-6 mb-3">

                                    <label class="form-label">

                                        Placa

                                    </label>

                                    <input
                                        type="text"
                                        name="placa"
                                        class="form-control"
                                        value="<?= $unidad['placa'] ?>"
                                        required>

                                </div>

                            </div>

                            <div class="row">

                                <div class="col-md-6 mb-3">

                                    <label class="form-label">

                                        Tipo

                                    </label>

                                    <select
                                        name="tipo"
                                        class="form-select">

                                        <option
                                            value="Regular"
                                            <?= ($unidad['tipo'] == 'Regular') ? 'selected' : '' ?>>

                                            Regular

                                        </option>

                                        <option
                                            value="Expreso"
                                            <?= ($unidad['tipo'] == 'Expreso') ? 'selected' : '' ?>>

                                            Expreso

                                        </option>

                                    </select>

                                </div>

                                <div class="col-md-6 mb-3">

                                    <label class="form-label">

                                        Capacidad

                                    </label>

                                    <input
                                        type="number"
                                        name="capacidad"
                                        class="form-control"
                                        value="<?= $unidad['capacidad'] ?>"
                                        required>

                                </div>

                            </div>

                            <div class="mb-3">

                                <label class="form-label">

                                    Estado

                                </label>

                                <select
                                    name="estado"
                                    class="form-select">

                                    <option
                                        value="Disponible"
                                        <?= ($unidad['estado'] == 'Disponible') ? 'selected' : '' ?>>

                                        Disponible

                                    </option>

                                    <option
                                        value="En servicio"
                                        <?= ($unidad['estado'] == 'En servicio') ? 'selected' : '' ?>>

                                        En servicio

                                    </option>

                                    <option
                                        value="Descanso"
                                        <?= ($unidad['estado'] == 'Descanso') ? 'selected' : '' ?>>

                                        Descanso

                                    </option>

                                    <option
                                        value="Mantenimiento"
                                        <?= ($unidad['estado'] == 'Mantenimiento') ? 'selected' : '' ?>>

                                        Mantenimiento

                                    </option>

                                    <option
                                        value="Fuera de servicio"
                                        <?= ($unidad['estado'] == 'Fuera de servicio') ? 'selected' : '' ?>>

                                        Fuera de servicio

                                    </option>

                                </select>

                            </div>

                            <div class="mb-3">

                                <label class="form-label">

                                    Ruta Asignada

                                </label>

                                <select
                                    name="ruta_id"
                                    class="form-select">

                                    <?php foreach($rutas as $ruta): ?>

                                        <option
                                            value="<?= $ruta['id'] ?>"
                                            <?= ($ruta['id'] == $unidad['ruta_id']) ? 'selected' : '' ?>>

                                            <?= $ruta['nombre'] ?>

                                        </option>

                                    <?php endforeach; ?>

                                </select>

                            </div>

                            <div class="row">

                                <div class="col-md-6 mb-3">

                                    <label class="form-label">

                                        Estación Base

                                    </label>

                                    <select
                                        name="estacion_base_id"
                                        class="form-select">

                                        <?php foreach($estaciones as $estacion): ?>

                                            <option
                                                value="<?= $estacion['id'] ?>"
                                                <?= ($estacion['id'] == $unidad['estacion_base_id']) ? 'selected' : '' ?>>

                                                <?= $estacion['nombre'] ?>

                                            </option>

                                        <?php endforeach; ?>

                                    </select>

                                </div>

                                <div class="col-md-6 mb-3">

                                    <label class="form-label">

                                        Estación Actual

                                    </label>

                                    <select
                                        name="estacion_actual_id"
                                        class="form-select">

                                        <?php foreach($estaciones as $estacion): ?>

                                            <option
                                                value="<?= $estacion['id'] ?>"
                                                <?= ($estacion['id'] == $unidad['estacion_actual_id']) ? 'selected' : '' ?>>

                                                <?= $estacion['nombre'] ?>

                                            </option>

                                        <?php endforeach; ?>

                                    </select>

                                </div>

                            </div>

                            <div class="d-flex gap-2">

                                <button
                                    type="submit"
                                    class="btn btn-warning">

                                    💾 Actualizar

                                </button>

                                <a
                                    href="/unidades"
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