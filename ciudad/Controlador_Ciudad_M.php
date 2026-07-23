<?php
/** Modificación de ciudad. Requiere $conexion. Consultas preparadas. */
if (!empty($_POST["btnModificar"])) {
    if (!empty($_POST["NombreCiudad"]) && !empty($_POST["Select_Parroquia"])) {
        if (preg_match('/[0-9]/', $_POST["NombreCiudad"]) || preg_match('/[#$%^&*()+=\-\[\]\';,.\/{}|":<>?~\\\\]/', $_POST["NombreCiudad"])) {
            echo '<div class="alert alert-danger">La ciudad no puede contener números ni caracteres especiales</div>';
        } else {
            $NombreCiudad    = ucfirst(strtolower(trim($_POST["NombreCiudad"])));
            $ID              = (int) $_POST["IdCiudad"];
            $SelectParroquia = (int) $_POST["Select_Parroquia"];

            $stmt = $conexion->prepare("SELECT Id_Ciudad FROM ciudad WHERE Descripcion_C = ? AND Id_Ciudad != ? AND Id_Parroquias = ?");
            $stmt->bind_param('sii', $NombreCiudad, $ID, $SelectParroquia);
            $stmt->execute();
            $duplicado = $stmt->get_result()->num_rows > 0;
            $stmt->close();

            if ($duplicado) {
                echo '<div class="alert alert-danger">La ciudad ya se encuentra registrada</div>';
            } else {
                $stmt = $conexion->prepare("UPDATE ciudad SET Descripcion_C = ?, Id_Parroquias = ? WHERE Id_Ciudad = ?");
                $stmt->bind_param('sii', $NombreCiudad, $SelectParroquia, $ID);
                if ($stmt->execute()) {
                    $stmt->close();
                    redirect('Lista_Ciudad.php?success=2');
                }
                echo '<div class="alert alert-danger">Error al registrar</div>';
                $stmt->close();
            }
        }
    } else {
        echo '<div class="alert alert-warning">Algunos campos están vacíos</div>';
    }
}
