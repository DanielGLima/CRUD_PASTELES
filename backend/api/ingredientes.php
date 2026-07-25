<?php
require_once __DIR__ . '/../config/cabeceras.php';
require_once __DIR__ . '/../config/database.php';

$pdo = getConexion();
$metodo = $_SERVER['REQUEST_METHOD'];

switch ($metodo) {

    case 'GET':
        if (isset($_GET['id'])) {
            $stmt = $pdo->prepare("SELECT * FROM ingrediente WHERE id_ingrediente = ?");
            $stmt->execute([$_GET['id']]);
            $ingrediente = $stmt->fetch();

            if ($ingrediente) {
                echo json_encode($ingrediente);
            } else {
                http_response_code(404);
                echo json_encode(["error" => "Ingrediente no encontrado"]);
            }
        } else {
            $stmt = $pdo->query("SELECT * FROM ingrediente ORDER BY id_ingrediente DESC");
            echo json_encode($stmt->fetchAll());
        }
        break;

    case 'POST':
        $datos = json_decode(file_get_contents("php://input"), true);

        if (empty($datos['nombre']) || empty($datos['fecha_ingreso'])) {
            http_response_code(400);
            echo json_encode(["error" => "nombre y fecha_ingreso son obligatorios"]);
            break;
        }

        $stmt = $pdo->prepare(
            "INSERT INTO ingrediente (nombre, descripcion, fecha_ingreso, fecha_vencimiento)
             VALUES (?, ?, ?, ?)"
        );
        $stmt->execute([
            $datos['nombre'],
            $datos['descripcion'] ?? null,
            $datos['fecha_ingreso'],
            $datos['fecha_vencimiento'] ?? null
        ]);

        echo json_encode([
            "mensaje" => "Ingrediente creado correctamente",
            "id_ingrediente" => $pdo->lastInsertId()
        ]);
        break;

    case 'PUT':
        $datos = json_decode(file_get_contents("php://input"), true);

        if (empty($datos['id_ingrediente'])) {
            http_response_code(400);
            echo json_encode(["error" => "id_ingrediente es obligatorio para editar"]);
            break;
        }

        $stmt = $pdo->prepare(
            "UPDATE ingrediente SET
                nombre = ?, descripcion = ?, fecha_ingreso = ?, fecha_vencimiento = ?
             WHERE id_ingrediente = ?"
        );
        $stmt->execute([
            $datos['nombre'],
            $datos['descripcion'] ?? null,
            $datos['fecha_ingreso'],
            $datos['fecha_vencimiento'] ?? null,
            $datos['id_ingrediente']
        ]);

        echo json_encode(["mensaje" => "Ingrediente actualizado correctamente"]);
        break;

    case 'DELETE':
        $id = $_GET['id'] ?? null;

        if (!$id) {
            http_response_code(400);
            echo json_encode(["error" => "Falta el parametro id"]);
            break;
        }

        $stmt = $pdo->prepare("DELETE FROM ingrediente WHERE id_ingrediente = ?");
        $stmt->execute([$id]);

        echo json_encode(["mensaje" => "Ingrediente eliminado correctamente"]);
        break;

    default:
        http_response_code(405);
        echo json_encode(["error" => "Metodo no permitido"]);
        break;
}
