<?php
    session_start();
    require_once __DIR__ . "/conection.php";
    $con = conection();

    header("Content-Type: application/json; charset=utf-8");

    if(!isset($_SESSION["id"])){
        echo "[]";
        exit();
    }

    $uid = $_SESSION["id"];

    $sql = "SELECT ID AS id, Nombre AS fam, Parentesco AS parent, Edad AS edad, Situacion AS sit, Condicion AS cond, Ayuda AS ayuda, Terapia AS ter, fecha FROM pacientes WHERE user_id = ? ORDER BY ID DESC";
    $stmt = $con->prepare($sql);
    $stmt->bind_param("i", $uid);
    $stmt->execute();
    $result = $stmt->get_result();

    $lista = [];
    while($row = $result->fetch_assoc()){
        $lista[] = $row;
    }

    echo json_encode($lista, JSON_UNESCAPED_UNICODE);
?>
