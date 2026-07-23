<?php
/** Modificación de municipio. Requiere $conexion. Consultas preparadas. */
if (!empty($_POST["btnModificar"])) {
    if (!empty($_POST["NombreMunicipio"]) && !empty($_POST["Select_Estado"])) {
        if (preg_match('/[0-9]/', $_POST["NombreMunicipio"]) || preg_match('/[#$%^&*()+=\-\[\]\';,.\/{}|":<>?~\\\\]/', $_POST["NombreMunicipio"])) {
            echo '<div class="alert alert-danger">El Municipio no puede contener números ni caracteres especiales</div>';
        } else {
            $NombreMunicipio = ucfirst(strtolower(trim($_POST["NombreMunicipio"])));
            $ID              = (int) $_POST["IdMunicipio"];
            $SelectEstado    = (int) $_POST["Select_Estado"];

            $stmt = $conexion->prepare("SELECT Id_Municipio FROM municipio WHERE Descripcion_M = ? AND Id_Municipio != ? AND Id_Estado = ?");
            $stmt->bind_param('sii', $NombreMunicipio, $ID, $SelectEstado);
            $stmt->execute();
            $duplicado = $stmt->get_result()->num_rows > 0;
            $stmt->close();

            if ($duplicado) {
                echo '<div class="alert alert-danger">El Municipio ya se encuentra registrado</div>';
            } else {
                $stmt = $conexion->prepare("UPDATE municipio SET Descripcion_M = ?, Id_Estado = ? WHERE Id_Municipio = ?");
                $stmt->bind_param('sii', $NombreMunicipio, $SelectEstado, $ID);
                if ($stmt->execute()) {
                    $stmt->close();
                    redirect('Lista_Municipios.php?success=2');
                }
                echo '<div class="alert alert-danger">Error al registrar</div>';
                $stmt->close();
            }
        }
    } else {
        echo '<div class="alert alert-warning">Algunos campos están vacíos</div>';
    }
}
