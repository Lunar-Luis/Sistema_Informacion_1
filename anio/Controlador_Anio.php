<?php

if (!empty($_POST["btnModificar"])) {
    if (!empty($_POST["NombreGrado"]) and !empty($_POST["Nivel"])) {



        //Una vez que el estatus fue verificado, verificamos que el nombre del país no contenga números ni caracteres especiales
        if (preg_match('/[#$%^&*()+=\-\[\]\';,.\/{}|":<>?~\\\\]/', $_POST["NombreGrado"])) {
            echo '<div class="alert alert-danger">El nombre del Grado no puede contener caracteres especiales</div>';
        } else {
            //Aquí verificamos si el país ya existe
            $NombreGrado = $_POST["NombreGrado"];
            $id = $_POST["IdEscolar"];

            $validar = "SELECT * FROM añoescolar WHERE Descripcion_AÑ='$NombreGrado' AND Id_AñoE != $id";
            $validando = $conexion->query($validar);

            if ($validando->num_rows > 0) {
                echo '<div class="alert alert-danger">El Nombre del Grado ya se encuentra registrado</div>';
            } else {
                //Si llegamos hasta aquí quiere decir que todo está correcto y podemos ingresar los datos a la base de datos.
                $Nivel = $_POST["Nivel"];
                $sql = $conexion->query("UPDATE añoescolar SET Descripcion_AÑ='$NombreGrado', Nivel='$Nivel' WHERE Id_AñoE=$id");
                if ($sql == 1) {
                    header('location:../Lista_Anio.php?success=2');
                } else {
                    echo '<div class="alert alert-danger">Error al actualizar el Año Escolar.</div>';
                }
            }
        }
    } else {
        echo '<div class="alert alert-warning">Algunos campos estan vacios</div>';
    }
}
