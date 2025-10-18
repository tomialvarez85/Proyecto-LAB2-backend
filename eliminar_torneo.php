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

if (!isset($data['torneo_id'])) {
    echo json_encode(["status" => "error", "message" => "ID de torneo faltante"]);
    exit;
}

$stmt = $conn->prepare("DELETE FROM torneos WHERE id = ?");

try {
    $stmt->execute([$data['torneo_id']]);
    echo json_encode(["status" => "ok", "message" => "Torneo eliminado"]);
} catch (PDOException $e) {
    echo json_encode(["status" => "error", "message" => "No se pudo eliminar el torneo"]);
}
