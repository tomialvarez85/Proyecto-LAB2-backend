<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

// Manejo de solicitud preflight (OPTIONS)
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}


require_once 'db.php';

$data = json_decode(file_get_contents("php://input"), true);

// Validar campos requeridos
if (
    !isset($data['usuario_id']) ||
    !isset($data['cancha_id']) ||
    !isset($data['fecha']) ||
    !isset($data['hora'])
) {
    echo json_encode(["status" => "error", "message" => "Faltan campos obligatorios"]);
    exit;
}

$usuario_id = $data['usuario_id'];
$cancha_id = $data['cancha_id'];
$fecha = $data['fecha'];
$hora = $data['hora'];

// Verificar si el turno ya está reservado
$stmt = $conn->prepare("SELECT id FROM reservas WHERE cancha_id = ? AND fecha = ? AND hora = ?");
$stmt->execute([$cancha_id, $fecha, $hora]);

if ($stmt->rowCount() > 0) {
    echo json_encode(["status" => "error", "message" => "Turno ya reservado"]);
    exit;
}

// Insertar reserva
$stmt = $conn->prepare("INSERT INTO reservas (usuario_id, cancha_id, fecha, hora) VALUES (?, ?, ?, ?)");

try {
    $stmt->execute([$usuario_id, $cancha_id, $fecha, $hora]);
    echo json_encode(["status" => "ok", "message" => "Reserva realizada con éxito"]);
} catch (PDOException $e) {
    echo json_encode(["status" => "error", "message" => "Error al guardar la reserva"]);
}
