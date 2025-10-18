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

if (!isset($data['reserva_id'])) {
    echo json_encode(["status" => "error", "message" => "ID de reserva faltante"]);
    exit;
}

try {
    $stmt = $conn->prepare("DELETE FROM reservas WHERE id = ?");
    $stmt->execute([$data['reserva_id']]);
    echo json_encode(["status" => "ok", "message" => "Reserva eliminada"]);
} catch (PDOException $e) {
    echo json_encode(["status" => "error", "message" => "Error al eliminar reserva"]);
}
