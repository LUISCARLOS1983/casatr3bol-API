<?php
// Configurar cabeceras para permitir solicitudes desde cualquier origen y devolver JSON
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

$conexion = new mysqli("localhost", "root", "12345", "formulario_cotizaciones");
$conexion->set_charset("utf8");

if ($conexion->connect_error) {
    http_response_code(500);
    echo json_encode(["error" => "Error de conexión a la base de datos"]);
    exit();
}

$sql = "SELECT * FROM cotizaciones ORDER BY id DESC";
$resultado = $conexion->query($sql);

$datos = [];

while ($fila = $resultado->fetch_assoc()) {
    $datos[] = $fila;
}

echo json_encode($datos);
$conexion->close();
?>
