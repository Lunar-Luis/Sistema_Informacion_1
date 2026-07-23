<?php
/** Alta de parroquia. Requiere $conexion. Consultas preparadas. */
if (!empty($_POST["btnAgregar"])) {
    if (!empty($_POST["NombreParroquia"]) && !empty($_POST["Select_Municipio"])) {
        if (preg_match('/[0-9]/', $_POST["NombreParroquia"]) || preg_match('/[#$%^&*()+=\-\[\]\';,.\/{}|":<>?~\\\\]/', $_POST["NombreParroquia"])) {
            echo '<div class="alert alert-danger">El nombre de la Parroquia no puede contener números ni caracteres especiales</div>';
        } else {
            $NombreParroquia = ucfirst(strtolower(trim($_POST["NombreParroquia"])));
            $SelecMunicipio  = (int) $_POST["Select_Municipio"];

            $stmt = $conexion->prepare("SELECT Id_Parroquia FROM parroquia WHERE Descripcion_P = ? AND Id_Municipios = ?");
            $stmt->bind_param('si', $NombreParroquia, $SelecMunicipio);
            $stmt->execute();
            $existe = $stmt->get_result()->num_rows > 0;
            $stmt->close();

            if ($existe) {
                echo '<div class="alert alert-danger">La Parroquia ya se encuentra registrada</div>';
            } else {
                $stmt = $conexion->prepare("INSERT INTO parroquia (Descripcion_P, Id_Municipios) VALUES (?, ?)");
                $stmt->bind_param('si', $NombreParroquia, $SelecMunicipio);
                if ($stmt->execute()) {
                    $stmt->close();
                    redirect('Lista_Parroquias.php?success=1');
                }
                echo '<div class="alert alert-danger">Error al registrar</div>';
                $stmt->close();
            }
        }
    } else {
        echo '<div class="alert alert-warning">Algunos campos están vacíos</div>';
    }
}
