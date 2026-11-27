<?php
    session_start();
    include("conection.php");
    $con = conection();

    if(!isset($_SESSION["id"])){
        header("Location: login.php");
        exit();
    }

    $uid = $_SESSION["id"];
    $buscar = strtoupper(trim($_GET["codigo"] ?? ''));

    $sql = "SELECT c.codigo, c.fecha, c.hora, p.Nombre FROM citas c JOIN pacientes p ON p.ID = c.paciente_id WHERE c.user_id = ?";
    $orden = " ORDER BY c.fecha DESC, c.hora DESC";

    if($buscar != ""){
        $stmt = $con->prepare($sql . " AND c.codigo = ?" . $orden);
        $stmt->bind_param("is", $uid, $buscar);
    }else{
        $stmt = $con->prepare($sql . $orden);
        $stmt->bind_param("i", $uid);
    }

    $stmt->execute();
    $result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>APAC - Mis citas</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/extra.css">
</head>
<body>

    <nav class="topnav">
        <a href="index.php#inicio">Inicio</a>
        <a href="index.php#registro">Registro</a>
        <a href="index.php#historial">Historial</a>
        <a class="active" href="citas.php">Mis citas</a>
        <span class="sp who"><?= htmlspecialchars($_SESSION["name"]) ?></span>
        <a href="logout.php">Salir</a>
    </nav>

    <main class="sec">
        <h2>Mis citas</h2>
        <p class="lead">Consulta tus citas con su código de verificación, o busca una por código.</p>

        <?php if(isset($_GET["nueva"])): ?>
            <div class="ok">
                <b>Cita agendada.</b> Tu código de verificación es
                <b><?= htmlspecialchars($_GET["nueva"]) ?></b>.
                <?php if(($_GET["mail"] ?? '0') == "1"): ?>
                    Te enviamos la confirmación por correo.
                <?php else: ?>
                    No se pudo enviar el correo, guarda este código.
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <form class="box buscar" action="citas.php" method="GET">
            <input type="text" name="codigo" placeholder="APAC-XXXXXX" value="<?= htmlspecialchars($buscar) ?>">
            <button type="submit" class="btn">Buscar</button>
            <a class="more" href="citas.php">Ver todas</a>
        </form>

        <div class="hist">
            <?php if($result->num_rows == 0): ?>
                <p class="empty">No hay citas.</p>
            <?php endif; ?>

            <?php while($row = $result->fetch_assoc()): ?>
                <div class="card">
                    <h3><?= htmlspecialchars($row["Nombre"]) ?></h3>
                    <div class="sub"><?= date("d/m/Y", strtotime($row["fecha"])) ?></div>
                    <p><b>Hora:</b> <?= substr($row["hora"], 0, 5) ?></p>
                    <span class="tag"><?= htmlspecialchars($row["codigo"]) ?></span>
                </div>
            <?php endwhile; ?>
        </div>
    </main>

</body>
</html>
