<?php
include "../conexion/conexion.php";

$sql = "SELECT Cedula, Nombre, Apellido FROM persona WHERE Id_Persona NOT IN (SELECT Id_Persona FROM estudiante) AND Id_Persona NOT IN (SELECT Id_Persona FROM padremadrerepresentante) ORDER BY Cedula ASC";
$result = $conexion->query($sql);

$cedulas = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $cedulas[] = $row;
    }
}

echo json_encode($cedulas);


?>