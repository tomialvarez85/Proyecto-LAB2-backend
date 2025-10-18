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

if (!isset($data['nombre']) || !isset($data['descripcion']) || !isset($data['fecha'])) {
    echo json_encode(["status" => "error", "message" => "Faltan datos"]);
    exit;
}

$stmt = $conn->prepare("INSERT INTO torneos (nombre, descripcion, fecha) VALUES (?, ?, ?)");

try {
    $stmt->execute([$data['nombre'], $data['descripcion'], $data['fecha']]);
    echo json_encode(["status" => "ok", "message" => "Torneo creado"]);
} catch (PDOException $e) {
    echo json_encode(["status" => "error", "message" => "Error al crear torneo"]);
}
