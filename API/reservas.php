<?php
// Configura la conexión a la base de datos
$host = 'localhost';
$db = 'formulario_reservas';
$user = 'root';
$pass = '12345'; // Cambia si tu contraseña es distinta

try {
    $conexion = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Leer los datos JSON enviados en la solicitud
    $data = json_decode(file_get_contents("php://input"), true);

    // Extraer los campos del arreglo $data
    $nombre = $data['nombre'] ?? '';
    $telefono = $data['telefono'] ?? '';
    $correo = $data['correo'] ?? '';
    $fecha_reserva = $data['fecha_reserva'] ?? '';
    $hora = $data['hora'] ?? '';
    $cantidad_personas = $data['cantidad_personas'] ?? '';
    $estado = $data['estado'] ?? 'pendiente';

    // Validar que los campos no estén vacíos
    if (empty($nombre) || empty($telefono) || empty($correo) || empty($fecha_reserva) || empty($hora) || empty($cantidad_personas)) {
        echo json_encode(['error' => 'Todos los campos son obligatorios.']);
        exit;
    }

    // Preparar la consulta
    $sql = "INSERT INTO reservaciones (nombre, telefono, correo, fecha_reservacion, hora, cantidad_personas, estado, fecha_creacion)
            VALUES (:nombre, :telefono, :correo, :fecha_reservacion, :hora, :cantidad_personas, :estado, NOW())";

    $stmt = $conexion->prepare($sql);
    $stmt->bindParam(':nombre', $nombre);
    $stmt->bindParam(':telefono', $telefono);
    $stmt->bindParam(':correo', $correo);
    $stmt->bindParam(':fecha_reservacion', $fecha_reserva);
    $stmt->bindParam(':hora', $hora);
    $stmt->bindParam(':cantidad_personas', $cantidad_personas);
    $stmt->bindParam(':estado', $estado);

    $stmt->execute();

    echo json_encode(['mensaje' => 'Reserva registrada con éxito.']);

} catch (PDOException $e) {
    echo json_encode(['error' => 'Error en la base de datos: ' . $e->getMessage()]);
}
?>
