<?php

if (!empty($_POST["btnModificar"])) {
    if (!empty($_POST["NombrePeriodo"]) and !empty($_POST["FInicio"]) and !empty($_POST["FFinal"])) {

        //Una vez que el estatus fue verificado, verificamos que el nombre del país no contenga números ni caracteres especiales
        if (preg_match('/[#$%^&*()+=\\[\]\';,.\/{}|":<>?~\\\\]/', $_POST["NombrePeriodo"])) {
            echo '<div class="alert alert-danger">El nombre del Periodo Escolar no puede contener caracteres especiales</div>';
        } else {
            //Aquí verificamos si el país ya existe
            $NombrePeriodo = $_POST["NombrePeriodo"];
            $id = $_POST["IdEscolar"];

            $validar = "SELECT * FROM periodoescolar WHERE Descripcion_PE='$NombrePeriodo' AND Id_PeriodoE != $id";
            $validando = $conexion->query($validar);

            if ($validando->num_rows > 0) {
                echo '<div class="alert alert-danger">El Nombre del Periodo Escolar ya se encuentra registrado</div>';
            } else {
                //Si llegamos hasta aquí quiere decir que todo está correcto y podemos ingresar los datos a la base de datos.
                $FInicio = $_POST["FInicio"];
                $FFinal = $_POST["FFinal"];

                if (strtotime($FInicio) > strtotime($FFinal)) {
                    echo '<div class="alert alert-danger">La Fecha Final no puede ser menor que la Fecha de Inicio</div>';
                } else {
                    $sql = $conexion->query("UPDATE periodoescolar SET Descripcion_PE='$NombrePeriodo', Fecha_Inicio='$FInicio', Fecha_Final='$FFinal' WHERE Id_PeriodoE=$id");
                    if ($sql == 1) {
                        header('location:../Lista_PeriodoEscolar.php?success=2');
                    } else {
                        echo '<div class="alert alert-danger">Error al actualizar el Periodo Escolar.</div>';
                    }
                }
            }
        }
    } else {
        echo '<div class="alert alert-warning">Algunos campos estan vacios</div>';
    }
}
