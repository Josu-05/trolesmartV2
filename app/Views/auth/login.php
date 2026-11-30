<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - TroleSmart</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <style>

        body{
            background: linear-gradient(
                135deg,
                #0d6efd,
                #0a58ca
            );

            min-height:100vh;

            display:flex;
            justify-content:center;
            align-items:center;
        }

        .login-card{
            border:none;
            border-radius:20px;
            overflow:hidden;
        }

        .login-header{
            background:#0d6efd;
            color:white;
            padding:30px;
        }

        .login-header h1{
            margin:0;
            font-weight:bold;
        }

        .login-header p{
            margin-top:10px;
            margin-bottom:0;
            opacity:.9;
        }

        .btn-login{
            padding:12px;
            font-weight:bold;
        }

        .brand-icon{
            font-size:60px;
        }

    </style>

</head>

<body>

<div class="container">

    <div class="row justify-content-center">

        <div class="col-md-5">

            <div class="card shadow-lg login-card">

                <div class="login-header text-center">

                    <div class="brand-icon">
                        🚎
                    </div>

                    <h1>TroleSmart</h1>

                    <p>
                        Sistema Inteligente de Gestión y Monitoreo
                    </p>

                </div>

                <div class="card-body p-4">

                    <?php if(session()->getFlashdata('error')): ?>

                        <div class="alert alert-danger">

                            <?= session()->getFlashdata('error') ?>

                        </div>

                    <?php endif; ?>

                    <form method="post" action="<?= base_url('login') ?>">

                        <div class="mb-3">

                            <label class="form-label">
                                Correo Electrónico
                            </label>

                            <input
                                type="email"
                                name="correo"
                                class="form-control"
                                placeholder="usuario@correo.com"
                                required>

                        </div>

                        <div class="mb-4">

                            <label class="form-label">
                                Contraseña
                            </label>

                            <input
                                type="password"
                                name="password"
                                class="form-control"
                                placeholder="********"
                                required>

                        </div>

                        <button
                            type="submit"
                            class="btn btn-primary w-100 btn-login">

                            Iniciar Sesión

                        </button>

                    </form>

                </div>

                <div class="card-footer text-center bg-white">

                    <small class="text-muted">
                        TroleSmart V2 © 2026
                    </small>

                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>