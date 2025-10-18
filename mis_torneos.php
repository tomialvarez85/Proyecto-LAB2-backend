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
    SELECT t.id, t.nombre, t.descripcion, t.fecha
    FROM inscripciones i
    INNER JOIN torneos t ON i.torneo_id = t.id
    WHERE i.usuario_id = ?
    ORDER BY t.fecha ASC
");
$stmt->execute([$usuario_id]);
$torneos = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode([
    "status" => "ok",
    "torneos" => $torneos
]);
