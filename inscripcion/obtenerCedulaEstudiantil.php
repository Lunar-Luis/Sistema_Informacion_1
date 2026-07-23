<?php
/** Devuelve (JSON) cédulas estudiantiles de estudiantes aún no inscritos. */
require_once __DIR__ . '/../config/config.php';
$conexion = db();
header('Content-Type: application/json');

$sql = "SELECT estudiante.CedulaEstudiantil AS Cedula, persona.Nombre, persona.Apellido
        FROM estudiante
        INNER JOIN persona ON estudiante.Id_Persona = persona.Id_Persona
        LEFT JOIN inscripcion ON estudiante.Id_Estudiante = inscripcion.Id_Estudi
        WHERE inscripcion.Id_Inscripcion IS NULL
        ORDER BY estudiante.CedulaEstudiantil ASC";
$result = $conexion->query($sql);

$estudiantes = [];
while ($row = $result->fetch_assoc()) {
    $estudiantes[] = $row;
}

echo json_encode($estudiantes);
