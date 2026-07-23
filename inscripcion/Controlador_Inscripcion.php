<?php
if (!empty($_POST["btnModificar"])) {
    if (!empty($_POST["Select_Año_Escolar"]) and !empty($_POST["Select_Periodo_Escolar"])) {
        $IdInscripcion = $_POST["IdInscripcion"];
        $Id_Estudiante = $_POST["Id_Estudiante"];
        $Select_Año_Escolar = $_POST["Select_Año_Escolar"];
        $Select_Periodo_Escolar = $_POST["Select_Periodo_Escolar"];
        $FInscripcion = $_POST["FInscripcion"];
        $calificaion = $_POST["Sele_Calif"];

        $sql = $conexion->query("UPDATE inscripcion set Id_Estudi=$Id_Estudiante, Id_Perio=$Select_Periodo_Escolar, Id_Ano=$Select_Año_Escolar, Fecha_Inscripcion='$FInscripcion', Calificacion='$calificaion' where Id_Inscripcion=$IdInscripcion");

        if ($sql == 1) {
            header('location:../Lista_Inscripcion.php?success=1');
        } else {
            echo '<div class="alert alert-danger">Error al registrar</div>';
        }
    } else {
        echo '<div class="alert alert-warning">Algunos campos estan vacios</div>';
    } ?>

<?php
}

?>