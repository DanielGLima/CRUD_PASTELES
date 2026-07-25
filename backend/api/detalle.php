<?php
require_once __DIR__ . '/../config/cabeceras.php';
require_once __DIR__ . '/../config/database.php';

$pdo = getConexion();
$metodo = $_SERVER['REQUEST_METHOD'];

switch ($metodo) {

    case 'GET':
        // Listar los ingredientes de UN pastel: detalle.php?id_pastel=1
        if (!isset($_GET['id_pastel'])) {
            http_response_code(400);
            echo json_encode(["error" => "Falta el parametro id_pastel"]);
            break;
        }

        $stmt = $pdo->prepare(
            "SELECT
                pi.id_pastel_ingrediente,
                pi.id_pastel,
                pi.id_ingrediente,
                i.nombre AS nombre_ingrediente
             FROM pastel_ingredientes pi
             INNER JOIN ingrediente i ON i.id_ingrediente = pi.id_ingrediente
             WHERE pi.id_pastel = ?"
        );
        $stmt->execute([$_GET['id_pastel']]);
        echo json_encode($stmt->fetchAll());
        break;

    case 'POST':
        // Agregar un ingrediente a un pastel
        $datos = json_decode(file_get_contents("php://input"), true);

        if (empty($datos['id_pastel']) || empty($datos['id_ingrediente'])) {
            http_response_code(400);
            echo json_encode(["error" => "id_pastel e id_ingrediente son obligatorios"]);
            break;
        }

        try {
            $stmt = $pdo->prepare(
                "INSERT INTO pastel_ingredientes (id_pastel, id_ingrediente) VALUES (?, ?)"
            );
            $stmt->execute([
                $datos['id_pastel'],
                $datos['id_ingrediente']
            ]);

            echo json_encode([
                "mensaje" => "Ingrediente agregado al pastel",
                "id_pastel_ingrediente" => $pdo->lastInsertId()
            ]);
        } catch (PDOException $e) {
            http_response_code(409);
            echo json_encode(["error" => "No se pudo agregar (revisa que no este ya asignado o que existan el pastel/ingrediente)"]);
        }
        break;

    case 'DELETE':
        // Quitar un ingrediente de un pastel: detalle.php?id=5
        $id = $_GET['id'] ?? null;

        if (!$id) {
            http_response_code(400);
            echo json_encode(["error" => "Falta el parametro id"]);
            break;
        }

        $stmt = $pdo->prepare("DELETE FROM pastel_ingredientes WHERE id_pastel_ingrediente = ?");
        $stmt->execute([$id]);

        echo json_encode(["mensaje" => "Ingrediente quitado del pastel"]);
        break;

    default:
        http_response_code(405);
        echo json_encode(["error" => "Metodo no permitido"]);
        break;
}
