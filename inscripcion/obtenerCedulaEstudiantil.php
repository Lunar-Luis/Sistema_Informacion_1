<?php
include "../conexion/conexion.php";

// Consulta para obtener las cédulas estudiantiles, nombres y apellidos de la tabla estudiante y persona
$sql = "SELECT estudiante.CedulaEstudiantil AS Cedula, persona.Nombre, persona.Apellido 
        FROM estudiante
        INNER JOIN persona ON estudiante.Id_Persona = persona.Id_Persona
        LEFT JOIN inscripcion ON estudiante.Id_Estudiante = inscripcion.Id_Estudi
        WHERE inscripcion.Id_Inscripcion IS NULL
        ORDER BY estudiante.CedulaEstudiantil ASC";
$result = $conexion->query($sql);
$estudiantes = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $estudiantes[] = $row;
    }
}

echo json_encode($estudiantes);
?>