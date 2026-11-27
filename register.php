<?php
    session_start();
    if(isset($_SESSION["id"])){
        header("Location: index.php");
        exit();
    }

    $msg = "";
    if(isset($_GET["error"])){
        if($_GET["error"] == "empty"){
            $msg = "Llena todos los campos";
        }
        if($_GET["error"] == "match"){
            $msg = "Las contraseñas no coinciden";
        }
        if($_GET["error"] == "email"){
            $msg = "Ese correo ya está registrado";
        }
    }
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>APAC - Crear cuenta</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap">
    <link rel="stylesheet" href="css/style.css?v=3">
    <link rel="stylesheet" href="css/extra.css?v=3">
</head>
<body>
    <div class="auth">
        <form class="box" action="register_process.php" method="POST">
            <img class="logo" src="img/logo.png" alt="APAC">
            <h1>Crear cuenta</h1>

            <?php if($msg != ""): ?>
                <div class="err"><?= $msg ?></div>
            <?php endif; ?>

            <div class="fg">
                <label for="nom">Nombre completo</label>
                <input type="text" id="nom" name="nom" required>
            </div>
            <div class="fg">
                <label for="tel">Teléfono</label>
                <input type="tel" id="tel" name="tel" placeholder="55-1234-5678" required>
            </div>
            <div class="fg">
                <label for="email">Correo</label>
                <input type="email" id="email" name="email" required>
            </div>
            <div class="fg">
                <label for="password">Contraseña</label>
                <input type="password" id="password" name="password" minlength="6" required>
            </div>
            <div class="fg">
                <label for="password2">Confirmar contraseña</label>
                <input type="password" id="password2" name="password2" minlength="6" required>
            </div>

            <button type="submit" class="btn btn-full">Crear cuenta</button>
            <p class="alt">¿Ya tienes cuenta? <a href="login.php">Inicia sesión</a></p>
        </form>
    </div>
</body>
</html>
