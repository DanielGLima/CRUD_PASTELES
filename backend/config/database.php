<?php

function getConexion(){
    $host = "localhost";
    $dbname = "crud_pasteles";
    $user = "root";
    $password = "";
    $charset = "utf8mb4";

    $dsn = "mysql:host=$host;dbname=$dbname;charset=$charset";

    $opciones = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];

    try{
        return new PDO($dsn, $user, $password, $opciones);
    }catch (PDOException $e){
        http_response_code(500);
        echo json_encode([
            "error" => "Error de conexion con la base de datos: " . $e->getMessage()
        ]);
        exit();
    }
}