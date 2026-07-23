<?php
if (!empty($_POST["btnAgregar"])) {
    if (!empty($_POST["Select_Año_Escolar"]) and !empty($_POST["Select_Periodo_Escolar"])) {
        $IdInscripcion=$_POST["IdInscripcion"];
        $Id_Estudiante=$_POST["Id_Estudiante"];
        $Select_Año_Escolar=$_POST["Select_Año_Escolar"];
        $Select_Periodo_Escolar=$_POST["Select_Periodo_Escolar"];
        $FInscripcion=$_POST["FInscripcion"];
        $calificacion=$_POST["Sele_Calif"];

        //Verificamos si el país ya existe
        $validar = "SELECT * from inscripcion where Id_Inscripcion='$IdInscripcion' ";
        $validando = $conexion->query($validar);

        if ($validando->num_rows > 0) {
            echo '<div class="alert alert-danger">El Estudiante ya se encuentra registrado</div>';
        } else {

            $sql = $conexion->query("INSERT into inscripcion (Id_Inscripcion, Id_Estudi, Id_Perio, Id_Ano, Fecha_Inscripcion, Calificacion) values( $IdInscripcion, $Id_Estudiante, $Select_Periodo_Escolar, $Select_Año_Escolar, '$FInscripcion', '$calificacion')");

            if ($sql == 1) {
                header('location:../Lista_Inscripcion.php?success=1');
            } else {
                echo '<div class="alert alert-danger">Error al registrar</div>';
            }
        }
    } else {
        echo '<div class="alert alert-warning">Algunos campos estan vacios</div>';
    } ?>

    <script>
        window.history.replaceState(null, null, window.location.pathname);
    </script>

<?php
}

?>