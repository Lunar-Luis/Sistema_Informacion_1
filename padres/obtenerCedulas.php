<?php
/** Devuelve (JSON) las cédulas de personas que aún no son estudiante ni representante. */
require_once __DIR__ . '/../config/config.php';
$conexion = db();
header('Content-Type: application/json');

$sql = "SELECT Cedula, Nombre, Apellido FROM persona
        WHERE Id_Persona NOT IN (SELECT Id_Persona FROM estudiante)
          AND Id_Persona NOT IN (SELECT Id_Persona FROM padremadrerepresentante)
        ORDER BY Cedula ASC";
$result = $conexion->query($sql);

$cedulas = [];
while ($row = $result->fetch_assoc()) {
    $cedulas[] = $row;
}

echo json_encode($cedulas);
