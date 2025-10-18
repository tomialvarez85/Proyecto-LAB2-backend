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
    echo json_encode(["status" => "error", "message" => "usuario_id requerido"]);
    exit;
}

$usuario_id = $data['usuario_id'];

$stmt = $conn->prepare("
    SELECT r.id, r.fecha, r.hora, c.nombre AS cancha
    FROM reservas r
    INNER JOIN canchas c ON r.cancha_id = c.id
    WHERE r.usuario_id = ?
    ORDER BY r.fecha DESC, r.hora DESC
");
$stmt->execute([$usuario_id]);
$reservas = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode([
    "status" => "ok",
    "reservas" => $reservas
]);
