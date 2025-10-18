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

if (!isset($data['usuario_id']) || !isset($data['torneo_id'])) {
    echo json_encode(["status" => "error", "message" => "Faltan datos"]);
    exit;
}

$usuario_id = $data['usuario_id'];
$torneo_id = $data['torneo_id'];

// Verificar si ya está inscripto
$stmt = $conn->prepare("SELECT id FROM inscripciones WHERE usuario_id = ? AND torneo_id = ?");
$stmt->execute([$usuario_id, $torneo_id]);

if ($stmt->rowCount() > 0) {
    echo json_encode(["status" => "error", "message" => "Ya estás inscripto en este torneo"]);
    exit;
}

// Insertar inscripción
$stmt = $conn->prepare("INSERT INTO inscripciones (usuario_id, torneo_id) VALUES (?, ?)");

try {
    $stmt->execute([$usuario_id, $torneo_id]);
    echo json_encode(["status" => "ok", "message" => "Inscripción exitosa"]);
} catch (PDOException $e) {
    echo json_encode(["status" => "error", "message" => "No se pudo inscribir"]);
}
