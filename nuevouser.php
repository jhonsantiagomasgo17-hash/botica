<?php
session_start();

// Crear arreglo si no existe
if (!isset($_SESSION['usuarios'])) {
    $_SESSION['usuarios'] = [];
}

function registrarUsuario($usuario, $clave) {
    $_SESSION['usuarios'][] = [
        "usuario" => $usuario,
        "clave" => $clave
    ];
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nuevo Usuario - Botica Phatma</title>

    <link rel="stylesheet" href="estilo.css"> 
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        img {
            height: 500px;
        }

        .contenedor {
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .contenedorlogin {
            margin-left: 50px;
        }

        form {
            width: 350px;
            background: #e3f2fd;
            padding: 20px;
            border-radius: 15px;
        }

        h1 {
            color: #0d6efd;
        }
    </style>
</head>

<body>

<!-- LOGO -->
<div class="contenedor">
    <img src="imagenes/logo.png" class="imagenlogo">
</div>

<div class="contenedor">

    <!-- IMAGEN -->
    <div class="contenedorimagen">
        <img src="imagenes/login.png" alt="">
    </div>

    <!-- FORMULARIO -->
    <div class="contenedorlogin">

        <form method="post">

            <h1>Registro - Botica Phatma</h1>

            <label>Usuario</label>
            <input type="text" name="usuario" class="form-control mb-2" required>

            <label>Contraseña</label>
            <input type="password" name="clave1" class="form-control mb-2" required>

            <label>Confirmar contraseña</label>
            <input type="password" name="clave2" class="form-control mb-2" required>

            <button type="submit" name="enviar" class="btn btn-primary w-100">
                Registrar
            </button>

            <br><br>
            <a href="login.php">Ir al Login</a>

            <br><br>

            <?php
            if(isset($_POST["enviar"])){

                $user = $_POST["usuario"];
                $pass1 = $_POST["clave1"];
                $pass2 = $_POST["clave2"];

                if($pass1 != $pass2){
                    echo '
                    <div class="alert alert-danger mt-3">
                         Las contraseñas no coinciden
                    </div>';
                } else {
                    registrarUsuario($user, $pass1);

                    echo '
                    <div class="alert alert-success mt-3">
                         Usuario registrado: '.$user.'<br>
                        <a href="login.php" class="btn btn-success mt-2">Ir a Login</a>
                    </div>';
                }
            }
            ?>

        </form>

    </div>

</div>

</body>
</html>