<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

require_once 'db.php';

$data = json_decode(file_get_contents("php://input"), true);

if (!isset($data['usuario_id'])) {
    echo json_encode(["status" => "error", "message" => "ID de usuario faltante"]);
    exit;
}

try {
    $stmt = $conn->prepare("DELETE FROM usuarios WHERE id = ?");
    $stmt->execute([$data['usuario_id']]);
    echo json_encode(["status" => "ok", "message" => "Usuario eliminado correctamente"]);
} catch (PDOException $e) {
    echo json_encode(["status" => "error", "message" => "No se pudo eliminar el usuario"]);
}
