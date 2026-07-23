<?php
/** Devuelve (JSON) las cédulas de personas que son representantes (posibles tutores). */
require_once __DIR__ . '/../config/config.php';
$conexion = db();
header('Content-Type: application/json');

$sql = "SELECT Cedula, Nombre, Apellido FROM persona
        WHERE Id_Persona IN (SELECT Id_Persona FROM padremadrerepresentante)
        ORDER BY Cedula ASC";
$result = $conexion->query($sql);

$cedulas = [];
while ($row = $result->fetch_assoc()) {
    $cedulas[] = $row;
}

echo json_encode($cedulas);
