<?php
require_once __DIR__ . '/../config/cabeceras.php';
require_once __DIR__ . '/../config/database.php';

$pdo = getConexion();

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode(["error" => "Metodo no permitido"]);
    exit();
}

$pasteles = $pdo->query("SELECT * FROM pastel ORDER BY nombre")->fetchAll();

$detalle = $pdo->query(
    "SELECT
        pi.id_pastel,
        i.id_ingrediente,
        i.nombre AS nombre_ingrediente,
        i.descripcion AS descripcion_ingrediente
     FROM pastel_ingredientes pi
     INNER JOIN ingrediente i ON i.id_ingrediente = pi.id_ingrediente"
)->fetchAll();

$reporte = [];
foreach ($pasteles as $pastel) {
    $pastel['ingredientes'] = array_values(array_filter($detalle, function ($fila) use ($pastel) {
        return $fila['id_pastel'] == $pastel['id_pastel'];
    }));
    $reporte[] = $pastel;
}

echo json_encode($reporte);
