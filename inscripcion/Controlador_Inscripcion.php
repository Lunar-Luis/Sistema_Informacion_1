<?php
/** Modificación de inscripción. Requiere $conexion. Consultas preparadas. */
if (!empty($_POST["btnModificar"])) {
    if (!empty($_POST["Select_Año_Escolar"]) && !empty($_POST["Select_Periodo_Escolar"])) {
        $IdInscripcion = (int) $_POST["IdInscripcion"];
        $Id_Estudiante = (int) $_POST["Id_Estudiante"];
        $Anio          = (int) $_POST["Select_Año_Escolar"];
        $Periodo       = (int) $_POST["Select_Periodo_Escolar"];
        $FInscripcion  = $_POST["FInscripcion"];
        $calificacion  = $_POST["Sele_Calif"];

        $stmt = $conexion->prepare("UPDATE inscripcion SET Id_Estudi = ?, Id_Perio = ?, Id_Ano = ?, Fecha_Inscripcion = ?, Calificacion = ? WHERE Id_Inscripcion = ?");
        $stmt->bind_param('iiissi', $Id_Estudiante, $Periodo, $Anio, $FInscripcion, $calificacion, $IdInscripcion);
        if ($stmt->execute()) {
            $stmt->close();
            redirect('Lista_Inscripcion.php?success=2');
        }
        echo '<div class="alert alert-danger">Error al registrar</div>';
        $stmt->close();
    } else {
        echo '<div class="alert alert-warning">Algunos campos están vacíos</div>';
    }
}
