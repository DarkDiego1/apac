<?php
    session_start();
    if(isset($_SESSION["id"])){
        header("Location: index.php");
        exit();
    }
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>APAC - Iniciar sesión</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/extra.css">
</head>
<body>
    <div class="auth">
        <form class="box" action="login_process.php" method="POST">
            <img class="logo" src="img/logo.png" alt="APAC">
            <h1>Iniciar sesión</h1>

            <?php if(isset($_GET["error"])): ?>
                <div class="err">Correo o contraseña incorrectos</div>
            <?php endif; ?>

            <div class="fg">
                <label for="email">Correo</label>
                <input type="email" id="email" name="email" required>
            </div>
            <div class="fg">
                <label for="password">Contraseña</label>
                <input type="password" id="password" name="password" required>
            </div>

            <button type="submit" class="btn btn-full">Entrar</button>
            <p class="alt">¿No tienes cuenta? <a href="register.php">Regístrate</a></p>
        </form>
    </div>
</body>
</html>
