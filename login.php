<?php
ob_clean();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
// Permitir solicitudes desde cualquier origen
header("Access-Control-Allow-Origin: *");

// Permitir m«±todos
header("Access-Control-Allow-Methods: POST, OPTIONS");

// Permitir encabezados usados por el navegador y React
header("Access-Control-Allow-Headers: Content-Type");

// Para solicitudes OPTIONS (preflight)
if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit();
}

header("Content-Type: application/json");


// Conexion a la base de datos
require_once 'db.php';

// Obtener los datos del JSON enviado
$data = json_decode(file_get_contents("php://input"), true);

if (!isset($data['email']) || !isset($data['password'])) {
    echo json_encode(["status" => "error", "message" => "Faltan campos obligatorios"]);
    exit;
}

$email = trim($data['email']);
$password = trim($data['password']);

// Buscar el usuario por email
$stmt = $conn->prepare("SELECT * FROM usuarios WHERE email = ?");
$stmt->execute([$email]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    echo json_encode(["status" => "error", "message" => "Usuario no encontrado"]);
    exit;
}

// Verificar la contraseÃ±a
if (!password_verify($password, $user['password'])) {
    echo json_encode(["status" => "error", "message" => "ContraseÃ±a incorrecta"]);
    exit;
}

// Eliminar el campo de contraseÃ±a antes de enviar los datos
unset($user['password']);

echo json_encode([
    "status" => "ok",
    "message" => "Login exitoso",
    "user" => $user
]);
