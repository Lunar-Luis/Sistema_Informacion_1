<?php
/** Alta de ciudad. Requiere $conexion. Consultas preparadas. */
if (!empty($_POST["btnAgregar"])) {
    if (!empty($_POST["NombreCiudad"]) && !empty($_POST["Select_Parroquia"])) {
        if (preg_match('/[0-9]/', $_POST["NombreCiudad"]) || preg_match('/[#$%^&*()+=\-\[\]\';,.\/{}|":<>?~\\\\]/', $_POST["NombreCiudad"])) {
            echo '<div class="alert alert-danger">El nombre de la ciudad no puede contener números ni caracteres especiales</div>';
        } else {
            $NombreCiudad    = ucfirst(strtolower(trim($_POST["NombreCiudad"])));
            $SelectParroquia = (int) $_POST["Select_Parroquia"];

            $stmt = $conexion->prepare("SELECT Id_Ciudad FROM ciudad WHERE Descripcion_C = ? AND Id_Parroquias = ?");
            $stmt->bind_param('si', $NombreCiudad, $SelectParroquia);
            $stmt->execute();
            $existe = $stmt->get_result()->num_rows > 0;
            $stmt->close();

            if ($existe) {
                echo '<div class="alert alert-danger">La ciudad ya se encuentra registrada</div>';
            } else {
                $stmt = $conexion->prepare("INSERT INTO ciudad (Descripcion_C, Id_Parroquias) VALUES (?, ?)");
                $stmt->bind_param('si', $NombreCiudad, $SelectParroquia);
                if ($stmt->execute()) {
                    $stmt->close();
                    redirect('Lista_Ciudad.php?success=1');
                }
                echo '<div class="alert alert-danger">Error al registrar</div>';
                $stmt->close();
            }
        }
    } else {
        echo '<div class="alert alert-warning">Algunos campos están vacíos</div>';
    }
}
