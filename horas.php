<?php
    session_start();
    require_once __DIR__ . "/conection.php";
    $con = conection();

    header("Content-Type: application/json; charset=utf-8");

    if(!isset($_SESSION["id"])){
        echo "[]";
        exit();
    }

    $fecha = $_GET["fecha"] ?? '';

    $sql = "SELECT TIME_FORMAT(hora, '%H:%i') AS h FROM citas WHERE fecha = ?";
    $stmt = $con->prepare($sql);
    $stmt->bind_param("s", $fecha);
    $stmt->execute();
    $result = $stmt->get_result();

    $lista = [];
    while($row = $result->fetch_assoc()){
        $lista[] = $row["h"];
    }

    echo json_encode($lista);
?>
