<?php
/** Alta de inscripción. Requiere $conexion. Consultas preparadas. */
if (!empty($_POST["btnAgregar"])) {
    if (!empty($_POST["Id_Estudiante"]) && !empty($_POST["Select_Año_Escolar"]) && !empty($_POST["Select_Periodo_Escolar"])) {
        $Id_Estudiante = (int) $_POST["Id_Estudiante"];
        $Anio          = (int) $_POST["Select_Año_Escolar"];
        $Periodo       = (int) $_POST["Select_Periodo_Escolar"];
        $FInscripcion  = $_POST["FInscripcion"];
        $calificacion  = $_POST["Sele_Calif"];

        // Evitar inscribir dos veces al mismo estudiante en el mismo periodo.
        $stmt = $conexion->prepare("SELECT Id_Inscripcion FROM inscripcion WHERE Id_Estudi = ? AND Id_Perio = ?");
        $stmt->bind_param('ii', $Id_Estudiante, $Periodo);
        $stmt->execute();
        $existe = $stmt->get_result()->num_rows > 0;
        $stmt->close();

        if ($existe) {
            echo '<div class="alert alert-danger">El estudiante ya se encuentra inscrito en este periodo</div>';
        } else {
            $stmt = $conexion->prepare("INSERT INTO inscripcion (Id_Estudi, Id_Perio, Id_Ano, Fecha_Inscripcion, Calificacion) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param('iiiss', $Id_Estudiante, $Periodo, $Anio, $FInscripcion, $calificacion);
            if ($stmt->execute()) {
                $stmt->close();
                redirect('Lista_Inscripcion.php?success=1');
            }
            echo '<div class="alert alert-danger">Error al registrar</div>';
            $stmt->close();
        }
    } else {
        echo '<div class="alert alert-warning">Algunos campos están vacíos</div>';
    }
}
