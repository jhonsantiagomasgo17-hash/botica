<?php
session_start();

$error = "";

if(isset($_POST['enviar'])){
    $user = $_POST['user'];
    $pass = $_POST['clave'];

    $encontrado = false;

    // Verifica si existe el archivo de usuarios
    if(file_exists("usuarios.txt")){
        $lineas = file("usuarios.txt");

        foreach($lineas as $linea){
            list($usuario, $clave) = explode("|", trim($linea));

            if($user == $usuario && $pass == $clave){
                $_SESSION['usuario'] = $user;
                header("Location: inicio.php");
                exit();
            }
        }
    }

    if(!$encontrado){
        $error = "Usuario no registrado o contraseña incorrecta";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login - Botica ClariPharma</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            font-family: 'Inter', sans-serif;
        }

        .card {
            width: 100%;
            max-width: 400px;
            border-radius: 20px;
            border: none;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            padding: 2rem;
        }

        .card h3 {
            color: #667eea;
            font-weight: 700;
            font-size: 1.8rem;
            text-align: center;
            margin-bottom: 1.5rem;
        }

        .form-control {
            border-radius: 12px;
            border: 2px solid #eee;
            padding: 12px 15px;
            font-size: 0.95rem;
        }

        .btn-primary-custom {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            padding: 12px;
            border-radius: 12px;
            border: none;
            font-weight: 600;
            transition: all 0.3s ease;
            width: 100%;
        }

        .btn-primary-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102,126,234,0.3);
        }

        .btn-secondary-custom {
            background: #f5f5f5;
            color: #333;
            padding: 12px;
            border-radius: 12px;
            border: none;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
            width: 100%;
            display: inline-block;
            text-align: center;
        }

        .btn-secondary-custom:hover {
            background: #e0e0e0;
        }

        .alert-custom {
            border-radius: 12px;
            border: none;
            background: #fee;
            color: #c33;
            text-align: center;
        }

        .alert-custom i {
            margin-right: 8px;
        }

        .text-link {
            color: #667eea;
            font-weight: 600;
            text-decoration: none;
        }

        .text-link:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>
<div class="card">
    <h3>Iniciar Sesión</h3>

    <!-- MENSAJE DE ERROR -->
    <?php if($error != ""): ?>
        <div class="alert alert-custom">
            <i class="fas fa-exclamation-circle"></i>
            <?php echo $error; ?>
        </div>
    <?php endif; ?>

    <form method="post">
        <input type="text" name="user" class="form-control mb-3" placeholder="Usuario" required>
        <input type="password" name="clave" class="form-control mb-4" placeholder="Contraseña" required>

        <button type="submit" name="enviar" class="btn-primary-custom">
            Ingresar
        </button>
    </form>

    <!-- BOTONES -->
    <div class="text-center mt-4">
        <p style="color:#666;">¿No tienes cuenta? 
            <a href="register.php" class="text-link">Crear una</a>
        </p>
        <a href="portal.php" class="btn-secondary-custom">← Volver al inicio</a>
    </div>
</div>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</body>
</html>
