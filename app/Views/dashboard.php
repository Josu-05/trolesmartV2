<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1">

    <title>TroleSmart Dashboard</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

</head>

<body class="bg-light">

    <nav class="navbar navbar-dark bg-primary shadow">

        <div class="container-fluid">

            <span class="navbar-brand">

                🚎 TroleSmart

            </span>

            <a
                href="/logout"
                class="btn btn-light">

                Cerrar Sesión

            </a>

        </div>

    </nav>

    <div class="container mt-4">

        <div class="card shadow-sm mb-4">

            <div class="card-body">

                <h2>

                    Bienvenido,
                    <?= session()->get('nombre') ?>

                </h2>

                <p class="text-muted mb-0">

                    Rol:
                    <?= session()->get('rol') ?>

                </p>

            </div>

        </div>

        <?php if(esAdmin()): ?>

            <h2 class="mb-4">

                Panel Administrativo

            </h2>

            <div class="row mb-4">

                <div class="col-md-3 mb-3">

                    <div class="card text-bg-primary shadow">

                        <div class="card-body">

                            <h6>Total</h6>

                            <h2>

                                <?= $totalReportes ?>

                            </h2>

                        </div>

                    </div>

                </div>

                <div class="col-md-3 mb-3">

                    <div class="card text-bg-warning shadow">

                        <div class="card-body">

                            <h6>Pendientes</h6>

                            <h2>

                                <?= $pendientes ?>

                            </h2>

                        </div>

                    </div>

                </div>

                <div class="col-md-3 mb-3">

                    <div class="card text-bg-info shadow">

                        <div class="card-body">

                            <h6>En Proceso</h6>

                            <h2>

                                <?= $enProceso ?>

                            </h2>

                        </div>

                    </div>

                </div>

                <div class="col-md-3 mb-3">

                    <div class="card text-bg-success shadow">

                        <div class="card-body">

                            <h6>Resueltos</h6>

                            <h2>

                                <?= $resueltos ?>

                            </h2>

                        </div>

                    </div>

                </div>

            </div>

            <div class="card shadow mb-4">

                <div class="card-header bg-dark text-white">

                    Reportes por Estación

                </div>

                <div class="card-body">

                    <div class="table-responsive">

                        <table
                            class="table table-striped table-hover align-middle">

                            <thead>

                                <tr>

                                    <th>Estación</th>

                                    <th>Total Reportes</th>

                                    <th>Estado</th>

                                </tr>

                            </thead>

                            <tbody>

                            <?php foreach($reportesPorEstacion as $estacion): ?>

                                <tr>

                                    <td>

                                        <?= $estacion['nombre'] ?>

                                    </td>

                                    <td>

                                        <?= $estacion['total_reportes'] ?>

                                    </td>

                                    <td>

                                        <?php

                                        if($estacion['total_reportes'] >= 10)
                                        {
                                            echo '<span class="badge bg-danger">
                                                    Crítico
                                                </span>';
                                        }
                                        elseif($estacion['total_reportes'] >= 5)
                                        {
                                            echo '<span class="badge bg-warning text-dark">
                                                    Atención
                                                </span>';
                                        }
                                        else
                                        {
                                            echo '<span class="badge bg-success">
                                                    Normal
                                                </span>';
                                        }

                                        ?>

                                    </td>

                                </tr>

                            <?php endforeach; ?>

                            </tbody>

                        </table>

                    </div>

                </div>

            </div>

            <div class="card shadow mb-4">

                <div class="card-header bg-danger text-white">

                    🚨 Estación Más Crítica

                </div>

                <div class="card-body">

                    <?php if($estacionCritica): ?>

                        <h4>

                            <?= $estacionCritica['nombre'] ?>

                        </h4>

                        <p>

                            Reportes Activos:

                            <strong>
                                <?= $estacionCritica['total_reportes'] ?>
                            </strong>

                        </p>

                        <?php

                        if($estacionCritica['total_reportes'] >= 10)
                        {
                            echo '
                            <div class="alert alert-danger mb-0">
                                🔴 Acción recomendada:
                                Asignar unidades adicionales.
                            </div>';
                        }
                        elseif($estacionCritica['total_reportes'] >= 5)
                        {
                            echo '
                            <div class="alert alert-warning mb-0">
                                🟡 Acción recomendada:
                                Supervisar la estación.
                            </div>';
                        }
                        else
                        {
                            echo '
                            <div class="alert alert-success mb-0">
                                🟢 Operación normal.
                            </div>';
                        }

                        ?>

                    <?php else: ?>

                        <div class="alert alert-secondary">

                            No existen reportes registrados.

                        </div>

                    <?php endif; ?>

                </div>

            </div>

            <div class="card shadow mb-4">

                <div class="card-header bg-warning">

                    🚎 Gestión de Congestión

                </div>

                <div class="card-body">

                    <?php if($congestionCritica): ?>

                        <h4>

                            <?= $congestionCritica['nombre'] ?>

                        </h4>

                        <p>

                            Reportes de Congestión:

                            <strong>
                                <?= $congestionCritica['total_congestion'] ?>
                            </strong>

                        </p>

                        <?php

                        if($congestionCritica['total_congestion'] >= 10)
                        {
                            echo '
                            <div class="alert alert-danger mb-0">

                                🚎 Recomendación:
                                Activar 2 Expresos

                            </div>';
                        }
                        elseif($congestionCritica['total_congestion'] >= 5)
                        {
                            echo '
                            <div class="alert alert-warning mb-0">

                                🚎 Recomendación:
                                Activar 1 Expreso

                            </div>';
                        }
                        else
                        {
                            echo '
                            <div class="alert alert-success mb-0">

                                ✅ Operación normal

                            </div>';
                        }

                        ?>

                    <?php else: ?>

                        <div class="alert alert-secondary">

                            No existen reportes de congestión.

                        </div>

                    <?php endif; ?>

                </div>

            </div>

            <div class="card shadow mb-4">

                <div class="card-header bg-success text-white">

                    🚎 Expresos Disponibles

                </div>

                <div class="card-body">

                    <?php if(!empty($expresosDisponibles)): ?>

                        <div class="table-responsive">

                            <table
                                class="table table-striped
                                    table-hover align-middle">

                                <thead>

                                    <tr>

                                        <th>Código</th>

                                        <th>Estado</th>

                                        <th>Acción</th>

                                    </tr>

                                </thead>

                                <tbody>

                                <?php foreach($expresosDisponibles as $expreso): ?>

                                    <tr>

                                        <td>

                                            <?= $expreso['codigo'] ?>

                                        </td>

                                        <td>

                                            <span class="badge bg-success">

                                                <?= $expreso['estado'] ?>

                                            </span>

                                        </td>

                                        <td>

                                            <a
                                                href="/activar-expreso/<?= $expreso['id'] ?>"
                                                class="btn btn-success btn-sm">

                                                Activar Expreso

                                            </a>

                                        </td>

                                    </tr>

                                <?php endforeach; ?>

                                </tbody>

                            </table>

                        </div>

                    <?php else: ?>

                        <div class="alert alert-secondary">

                            No existen expresos disponibles.

                        </div>

                    <?php endif; ?>

                </div>

            </div>

            <div class="card shadow mb-4">

                <div class="card-header bg-primary text-white">

                    📋 Últimos Reportes

                </div>

                <div class="card-body">

                    <div class="table-responsive">

                        <table
                            class="table table-striped
                                table-hover align-middle">

                            <thead>

                                <tr>

                                    <th>Usuario</th>

                                    <th>Estación</th>

                                    <th>Tipo</th>

                                    <th>Estado</th>

                                </tr>

                            </thead>

                            <tbody>

                            <?php foreach($ultimosReportes as $reporte): ?>

                                <tr>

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

                </div>

            </div>

            <div class="card shadow mb-4">

                <div class="card-header bg-secondary text-white">

                    ⚙️ Gestión Administrativa

                </div>

                <div class="card-body">

                    <div class="row">

                        <div class="col-md-4 mb-3">

                            <a
                                href="/rutas"
                                class="btn btn-primary w-100">

                                🚏 Gestionar Rutas

                            </a>

                        </div>

                        <div class="col-md-4 mb-3">

                            <a
                                href="/estaciones"
                                class="btn btn-success w-100">

                                🏢 Gestionar Estaciones

                            </a>

                        </div>

                        <div class="col-md-4 mb-3">

                            <a
                                href="/unidades"
                                class="btn btn-warning w-100">

                                🚎 Gestionar Unidades

                            </a>

                        </div>

                        <div class="col-md-6 mb-3">

                            <a
                                href="/ruta-estacion"
                                class="btn btn-info w-100">

                                🔄 Gestionar Asignaciones

                            </a>

                        </div>

                        <div class="col-md-6 mb-3">

                            <a
                                href="/reportes"
                                class="btn btn-danger w-100">

                                📋 Gestionar Reportes

                            </a>

                        </div>

                    </div>

                </div>

            </div>
            
        <?php else: ?>

            <div class="card shadow">

                <div class="card-header bg-primary text-white">

                    👤 Servicios para Usuarios

                </div>

                <div class="card-body">

                    <div class="d-grid gap-3">

                        <a
                            href="/consultar-rutas"
                            class="btn btn-primary">

                            🚏 Consultar Rutas

                        </a>

                        <a
                            href="/consultar-estaciones"
                            class="btn btn-success">

                            🏢 Consultar Estaciones

                        </a>

                        <a
                            href="/reportes/create"
                            class="btn btn-warning">

                            📢 Crear Reporte

                        </a>

                        <a
                            href="/mis-reportes"
                            class="btn btn-info">

                            📋 Mis Reportes

                        </a>

                    </div>

                </div>

            </div>

        <?php endif; ?>
        
    </div>

    <footer class="bg-white border-top mt-5">

        <div class="container text-center py-3">

            <small class="text-muted">

                TroleSmart V2 © 2026

            </small>

        </div>

    </footer>

</body>
</html>