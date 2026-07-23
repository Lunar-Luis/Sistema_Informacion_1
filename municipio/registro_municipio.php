<?php
/** Alta de municipio. Requiere $conexion. Consultas preparadas. */
if (!empty($_POST["btnAgregar"])) {
    if (!empty($_POST["NombreMunicipio"]) && !empty($_POST["Select_Estado"])) {
        if (preg_match('/[0-9]/', $_POST["NombreMunicipio"]) || preg_match('/[#$%^&*()+=\-\[\]\';,.\/{}|":<>?~\\\\]/', $_POST["NombreMunicipio"])) {
            echo '<div class="alert alert-danger">El nombre del Municipio no puede contener números ni caracteres especiales</div>';
        } else {
            $NombreMunicipio = ucfirst(strtolower(trim($_POST["NombreMunicipio"])));
            $SelecEstado     = (int) $_POST["Select_Estado"];

            $stmt = $conexion->prepare("SELECT Id_Municipio FROM municipio WHERE Descripcion_M = ? AND Id_Estado = ?");
            $stmt->bind_param('si', $NombreMunicipio, $SelecEstado);
            $stmt->execute();
            $existe = $stmt->get_result()->num_rows > 0;
            $stmt->close();

            if ($existe) {
                echo '<div class="alert alert-danger">El Municipio ya se encuentra registrado</div>';
            } else {
                $stmt = $conexion->prepare("INSERT INTO municipio (Descripcion_M, Id_Estado) VALUES (?, ?)");
                $stmt->bind_param('si', $NombreMunicipio, $SelecEstado);
                if ($stmt->execute()) {
                    $stmt->close();
                    redirect('Lista_Municipios.php?success=1');
                }
                echo '<div class="alert alert-danger">Error al registrar</div>';
                $stmt->close();
            }
        }
    } else {
        echo '<div class="alert alert-warning">Algunos campos están vacíos</div>';
    }
}
