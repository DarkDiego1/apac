<?php
    session_start();
    date_default_timezone_set("America/Mexico_City");
    require_once __DIR__ . "/conection.php";
    $con = conection();

    if(!isset($_SESSION["id"])){
        header("Location: login.php");
        exit();
    }

    $uid = $_SESSION["id"];
    $fam = trim($_POST["fam"] ?? '');
    $parent = trim($_POST["parent"] ?? '');
    $edad = (int) ($_POST["edad"] ?? 0);
    $sit = trim($_POST["sit"] ?? '');
    $cond = trim($_POST["cond"] ?? '');
    $ayuda = trim($_POST["ayuda"] ?? '');
    $ter = trim($_POST["ter"] ?? '');

    $quiere = isset($_POST["quiere"]);
    $fecha = trim($_POST["fecha"] ?? '');
    $hora = trim($_POST["hora"] ?? '');
    $horas = ["09:00", "10:00", "11:00", "12:00", "13:00", "14:00"];

    if(empty($fam) || empty($sit) || empty($ter)){
        header("Location: index.php#registro");
        exit();
    }

    if($quiere){
        $valida = preg_match('/^\d{4}-\d{2}-\d{2}$/', $fecha) && in_array($hora, $horas);

        if($valida){
            $valida = checkdate((int) substr($fecha, 5, 2), (int) substr($fecha, 8, 2), (int) substr($fecha, 0, 4));
        }

        if($valida){
            $valida = $fecha > date("Y-m-d") && date("N", strtotime($fecha)) <= 5;
        }

        if($valida){
            $stmt = $con->prepare("SELECT ID FROM citas WHERE fecha = ? AND hora = ?");
            $stmt->bind_param("ss", $fecha, $hora);
            $stmt->execute();
            $result = $stmt->get_result();
            if($result->fetch_assoc()){
                $valida = false;
            }
        }

        if(!$valida){
            header("Location: index.php?error=cita#registro");
            exit();
        }
    }

    $sql = "INSERT INTO pacientes (user_id, Nombre, Parentesco, Edad, Situacion, Condicion, Ayuda, Terapia) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $con->prepare($sql);
    $stmt->bind_param("ississss", $uid, $fam, $parent, $edad, $sit, $cond, $ayuda, $ter);

    if(!$stmt->execute()){
        echo "error al registrar" . $stmt->error;
        exit();
    }

    $pid = $con->insert_id;

    if(!$quiere){
        header("Location: index.php#historial");
        exit();
    }

    $cod = "APAC-" . strtoupper(substr(md5(uniqid()), 0, 6));

    $sql = "INSERT INTO citas (codigo, user_id, paciente_id, fecha, hora) VALUES (?, ?, ?, ?, ?)";
    $stmt = $con->prepare($sql);
    $stmt->bind_param("siiss", $cod, $uid, $pid, $fecha, $hora);

    if(!$stmt->execute()){
        $stmt = $con->prepare("DELETE FROM pacientes WHERE ID = ?");
        $stmt->bind_param("i", $pid);
        $stmt->execute();
        header("Location: index.php?error=cita#registro");
        exit();
    }

    $stmt = $con->prepare("SELECT Email FROM users WHERE ID = ?");
    $stmt->bind_param("i", $uid);
    $stmt->execute();
    $result = $stmt->get_result();
    $u = $result->fetch_assoc();

    $ok = 0;
    if(file_exists(__DIR__ . "/phpmailer/src/PHPMailer.php")){
        require_once __DIR__ . "/correo.php";
        $html = html_cita($_SESSION["name"], $fam, $fecha, $hora, $cod, $ter);
        $texto = texto_cita($_SESSION["name"], $fam, $fecha, $hora, $cod, $ter);
        if(enviar($u["Email"], "Confirmación de cita APAC", $html, $texto)){
            $ok = 1;
        }
    }

    header("Location: citas.php?nueva=" . $cod . "&mail=" . $ok);
    exit();
?>
