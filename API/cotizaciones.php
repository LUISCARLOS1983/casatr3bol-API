<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
include_once '../config/conexion.php';

$datos = json_decode(file_get_contents("php://input"));

if(
    isset($datos->nombre) &&
    isset($datos->telefono) &&
    isset($datos->correo) &&
    isset($datos->tipo_evento) &&
    isset($datos->numero_personas) &&
    isset($datos->fecha_evento) &&
    isset($datos->hora_evento) &&
    isset($datos->descripcion)
){
    // Aquí va tu lógica de inserción
    echo json_encode(array("mensaje" => "Cotización recibida correctamente"));
} else {
    echo json_encode(array("mensaje" => "Faltan datos"));
}
