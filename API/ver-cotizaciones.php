<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: text/html; charset=UTF-8");
// Conexión a la base de datos
$conexion = new mysqli("localhost", "root", "12345", "formulario_cotizaciones");

// Verificar conexión
if ($conexion->connect_error) {
    die("Conexión fallida: " . $conexion->connect_error);
}

// Consulta SQL
$sql = "SELECT * FROM cotizaciones";
$resultado = $conexion->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Lista de Cotizaciones</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
            background-color: #f4f4f4;
        }
        table {
            border-collapse: collapse;
            width: 100%;
            background-color: white;
        }
        th, td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: left;
        }
        th {
            background-color: #008080;
            color: white;
        }
        tr:nth-child(even) {
            background-color: #f1f1f1;
        }
        h1 {
            color: #333;
        }
    </style>
</head>
<body>

<h1>Lista de Cotizaciones</h1>

<?php if ($resultado->num_rows > 0): ?>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>email</th>
                <th>Teléfono</th>
                <th>Evento</th>
                <th>Mensaje</th>
                <th>Fecha_evento</th>
            </tr>
        </thead>
        <tbody>
            <?php while($fila = $resultado->fetch_assoc()): ?>
                <tr>
                    <td><?= $fila['id'] ?></td>
                    <td><?= $fila['nombre'] ?></td>
                    <td><?= $fila['email'] ?></td>
                    <td><?= $fila['telefono'] ?></td>
                    <td><?= $fila['evento'] ?></td>
                    <td><?= $fila['mensaje'] ?></td>
                    <td><?= $fila['fecha_evento'] ?></td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
<?php else: ?>
    <p>No hay cotizaciones registradas.</p>
<?php endif; ?>

<?php $conexion->close(); ?>

</body>
</html>
