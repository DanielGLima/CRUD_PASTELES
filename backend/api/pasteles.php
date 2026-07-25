<?php
require_once __DIR__ . '/../config/cabeceras.php';
require_once __DIR__ . '/../config/database.php';

$pdo = getConexion();
$metodo = $_SERVER['REQUEST_METHOD'];

switch ($metodo) {

    case 'GET':
        if (isset($_GET['id'])) {
            $stmt = $pdo->prepare("SELECT * FROM pastel WHERE id_pastel = ?");
            $stmt->execute([$_GET['id']]);
            $pastel = $stmt->fetch();

            if ($pastel) {
                echo json_encode($pastel);
            } else {
                http_response_code(404);
                echo json_encode(["error" => "Pastel no encontrado"]);
            }
        } else {
            $stmt = $pdo->query("SELECT * FROM pastel ORDER BY id_pastel DESC");
            echo json_encode($stmt->fetchAll());
        }
        break;

    case 'POST':
        $datos = json_decode(file_get_contents("php://input"), true);

        if (empty($datos['nombre']) || empty($datos['fecha_creacion'])) {
            http_response_code(400);
            echo json_encode(["error" => "nombre y fecha_creacion son obligatorios"]);
            break;
        }

        $stmt = $pdo->prepare(
            "INSERT INTO pastel (nombre, descripcion, preparado_por, fecha_creacion, fecha_vencimiento)
             VALUES (?, ?, ?, ?, ?)"
        );
        $stmt->execute([
            $datos['nombre'],
            $datos['descripcion'] ?? null,
            $datos['preparado_por'] ?? null,
            $datos['fecha_creacion'],
            $datos['fecha_vencimiento'] ?? null
        ]);

        echo json_encode([
            "mensaje" => "Pastel creado correctamente",
            "id_pastel" => $pdo->lastInsertId()
        ]);
        break;

    case 'PUT':
        $datos = json_decode(file_get_contents("php://input"), true);

        if (empty($datos['id_pastel'])) {
            http_response_code(400);
            echo json_encode(["error" => "id_pastel es obligatorio para editar"]);
            break;
        }

        $stmt = $pdo->prepare(
            "UPDATE pastel SET
                nombre = ?, descripcion = ?, preparado_por = ?,
                fecha_creacion = ?, fecha_vencimiento = ?
             WHERE id_pastel = ?"
        );
        $stmt->execute([
            $datos['nombre'],
            $datos['descripcion'] ?? null,
            $datos['preparado_por'] ?? null,
            $datos['fecha_creacion'],
            $datos['fecha_vencimiento'] ?? null,
            $datos['id_pastel']
        ]);

        echo json_encode(["mensaje" => "Pastel actualizado correctamente"]);
        break;

    case 'DELETE':
        $id = $_GET['id'] ?? null;

        if (!$id) {
            http_response_code(400);
            echo json_encode(["error" => "Falta el parametro id"]);
            break;
        }

        $stmt = $pdo->prepare("DELETE FROM pastel WHERE id_pastel = ?");
        $stmt->execute([$id]);

        echo json_encode(["mensaje" => "Pastel eliminado correctamente"]);
        break;

    default:
        http_response_code(405);
        echo json_encode(["error" => "Metodo no permitido"]);
        break;
}
