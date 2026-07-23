<?php
/** Modificación de parroquia. Requiere $conexion. Consultas preparadas. */
if (!empty($_POST["btnModificar"])) {
    if (!empty($_POST["NombreParroquia"]) && !empty($_POST["Select_Municipio"])) {
        if (preg_match('/[0-9]/', $_POST["NombreParroquia"]) || preg_match('/[#$%^&*()+=\-\[\]\';,.\/{}|":<>?~\\\\]/', $_POST["NombreParroquia"])) {
            echo '<div class="alert alert-danger">La Parroquia no puede contener números ni caracteres especiales</div>';
        } else {
            $NombreParroquia = ucfirst(strtolower(trim($_POST["NombreParroquia"])));
            $ID              = (int) $_POST["IdParroquia"];
            $SelectMunicipio = (int) $_POST["Select_Municipio"];

            $stmt = $conexion->prepare("SELECT Id_Parroquia FROM parroquia WHERE Descripcion_P = ? AND Id_Parroquia != ? AND Id_Municipios = ?");
            $stmt->bind_param('sii', $NombreParroquia, $ID, $SelectMunicipio);
            $stmt->execute();
            $duplicado = $stmt->get_result()->num_rows > 0;
            $stmt->close();

            if ($duplicado) {
                echo '<div class="alert alert-danger">La Parroquia ya se encuentra registrada</div>';
            } else {
                $stmt = $conexion->prepare("UPDATE parroquia SET Descripcion_P = ?, Id_Municipios = ? WHERE Id_Parroquia = ?");
                $stmt->bind_param('sii', $NombreParroquia, $SelectMunicipio, $ID);
                if ($stmt->execute()) {
                    $stmt->close();
                    redirect('Lista_Parroquias.php?success=2');
                }
                echo '<div class="alert alert-danger">Error al registrar</div>';
                $stmt->close();
            }
        }
    } else {
        echo '<div class="alert alert-warning">Algunos campos están vacíos</div>';
    }
}
