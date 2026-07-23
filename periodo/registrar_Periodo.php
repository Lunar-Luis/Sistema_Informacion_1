<?php
if (!empty($_POST["btnAgregar"])) {
    if (!empty($_POST["NombrePeriodo"]) and !empty($_POST["FInicio"]) and !empty($_POST["FFinal"])) {
        // Primero, verificamos que el nombre del período no contenga números ni caracteres especiales
        if (preg_match('/[#$%^&*()+=\\[\]\';,.\/{}|":<>?~\\\\]/', $_POST["NombrePeriodo"])) {
            echo '<div class="alert alert-danger">El nombre del Periodo Escolar no puede contener caracteres especiales</div>';
        } else {
            // Transformar a minúsculas y poner en mayúscula la primera letra
            $NombrePeriodo = strtolower($_POST["NombrePeriodo"]);
            $NombrePeriodo = ucfirst($NombrePeriodo);

            // Verificamos si el período ya existe
            $validar = "SELECT * FROM periodoescolar WHERE Descripcion_PE='$NombrePeriodo'";
            $validando = $conexion->query($validar);

            if ($validando->num_rows > 0) {
                echo '<div class="alert alert-danger">El Nombre del Periodo Escolar ya se encuentra registrado</div>';
            } else {
                // Validar que la Fecha de Inicio no sea mayor que la Fecha Final
                $FInicio = $_POST["FInicio"];
                $FFinal = $_POST["FFinal"];

                if (strtotime($FInicio) > strtotime($FFinal)) {
                    echo '<div class="alert alert-danger">La Fecha Final no puede ser menor que la Fecha de Inicio</div>';
                } else {
                    // Si llegamos hasta aquí, todo está correcto y podemos ingresar los datos a la base de datos.
                    $IdEscolar = $_POST["IdEscolar"];
                    $sql = $conexion->query("INSERT INTO periodoescolar (Id_PeriodoE, Descripcion_PE, Fecha_Inicio, Fecha_Final) VALUES ($IdEscolar, '$NombrePeriodo', '$FInicio', '$FFinal')");

                    if ($sql == 1) {
                        header('location:../Lista_PeriodoEscolar.php?success=1');
                    } else {
                        echo '<div class="alert alert-danger">Error al registrar</div>';
                    }
                }
            }
        }
    } else {
        echo '<div class="alert alert-warning">Algunos campos están vacíos</div>';
    }
?>

<script>
    window.history.replaceState(null, null, window.location.pathname);
</script>

<?php
}
?>