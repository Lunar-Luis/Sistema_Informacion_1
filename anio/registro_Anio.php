<?php
/** Alta de año/grado escolar. Requiere $conexion. Consultas preparadas. */
if (!empty($_POST["btnAgregar"])) {
    if (!empty($_POST["NombreGrado"]) && !empty($_POST["Nivel"])) {
        if (preg_match('/[#$%^&*()+=\-\[\]\';,.\/{}|":<>?~\\\\]/', $_POST["NombreGrado"])) {
            echo '<div class="alert alert-danger">El nombre del Grado no puede contener caracteres especiales</div>';
        } else {
            $NombreGrado = ucfirst(strtolower(trim($_POST["NombreGrado"])));
            $Nivel       = $_POST["Nivel"];

            $stmt = $conexion->prepare("SELECT Id_AñoE FROM añoescolar WHERE Descripcion_AÑ = ?");
            $stmt->bind_param('s', $NombreGrado);
            $stmt->execute();
            $existe = $stmt->get_result()->num_rows > 0;
            $stmt->close();

            if ($existe) {
                echo '<div class="alert alert-danger">El Nombre del Grado ya se encuentra registrado</div>';
            } else {
                $stmt = $conexion->prepare("INSERT INTO añoescolar (Descripcion_AÑ, Nivel) VALUES (?, ?)");
                $stmt->bind_param('ss', $NombreGrado, $Nivel);
                if ($stmt->execute()) {
                    $stmt->close();
                    redirect('Lista_Anio.php?success=1');
                }
                echo '<div class="alert alert-danger">Error al registrar</div>';
                $stmt->close();
            }
        }
    } else {
        echo '<div class="alert alert-warning">Algunos campos están vacíos</div>';
    }
}
