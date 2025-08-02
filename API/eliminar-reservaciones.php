<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

// Verifica si se envió un ID
if (!isset($_GET['id'])) {
    echo json_encode(["error" => "Falta el parámetro 'id'"]);
    exit;
}

// Conexión a la base de datos
$host = "localhost";
$usuario = "root";
$clave = "12345"; // Cambiar si tienes contraseña
$bd = "formulario_reservas"; // Nombre de la base de datos

$conexion = new mysqli($host, $usuario, $clave, $bd);

// Verifica conexión
if ($conexion->connect_error) {
    echo json_encode(["error" => "Error de conexión: " . $conexion->connect_error]);
    exit;
}

// Prepara y ejecuta eliminación
$id = intval($_GET['id']);
$sql = "DELETE FROM reservaciones WHERE id = $id";

if ($conexion->query($sql) === TRUE) {
    echo json_encode(["mensaje" => "Reserva con ID $id eliminada correctamente"]);
} else {
    echo json_encode(["error" => "Error al eliminar la reserva: " . $conexion->error]);
}

$conexion->close();
?>
