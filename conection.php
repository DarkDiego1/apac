<?php
    function conection(){
        $host = "localhost";
        $user = "root";
        $pass = "Darklink1!";

        $bd = "apac";

        $connect = new mysqli($host, $user, $pass, $bd);

        if($connect->connect_error){
            die("Error de conexion" . $connect->connect_error);
        }

        $connect->set_charset("utf8");
        return $connect;
    }
?>
