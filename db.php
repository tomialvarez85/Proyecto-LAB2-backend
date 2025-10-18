<?php
$host = 'localhost';
$dbname = 'padelgestionado_turnos';
$username = 'padelgestionado_system';
$password = '#$NacieL$#';
try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    // Configurar modo de error
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // Puedes devolver el objeto si quieres usarlo en otros archivos
    // echo "Conexión exitosa";
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        "status" => "error",
        "message" => "Error en la conexión: " . $e->getMessage()
    ]);
    exit;
}
?>