<?php
// Cabeceras para permitir el acceso desde Postman o el navegador
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

// Conexión a la base de datos
$host = "localhost";
$usuario = "root";
$clave = "12345"; // o tu contraseña
$bd = "formulario_reservas"; // Nombre de la base de datos

$conexion = new mysqli($host, $usuario, $clave, $bd);

// Verifica conexión
if ($conexion->connect_error) {
    http_response_code(500);
    echo json_encode(["mensaje" => "Error de conexión: " . $conexion->connect_error]);
    exit;
}

// Consulta SQL
$sql = "SELECT * FROM reservaciones";
$resultado = $conexion->query($sql);

// Arreglo para guardar datos
$reservaciones = [];

if ($resultado->num_rows > 0) {
    while ($fila = $resultado->fetch_assoc()) {
        $reservaciones[] = $fila;
    }
    echo json_encode($reservaciones, JSON_UNESCAPED_UNICODE);
} else {
    echo json_encode(["mensaje" => "No hay reservaciones registradas."]);
}

$conexion->close();
?>
