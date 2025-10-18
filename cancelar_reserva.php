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

$reserva_id = $data['reserva_id'];

$stmt = $conn->prepare("DELETE FROM reservas WHERE id = ?");
try {
    $stmt->execute([$reserva_id]);
    echo json_encode(["status" => "ok", "message" => "Reserva cancelada con éxito"]);
} catch (PDOException $e) {
    echo json_encode(["status" => "error", "message" => "No se pudo cancelar la reserva"]);
}
