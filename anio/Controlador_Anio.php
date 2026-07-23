<?php
/** Modificación de año/grado escolar. Requiere $conexion. Consultas preparadas. */
if (!empty($_POST["btnModificar"])) {
    if (!empty($_POST["NombreGrado"]) && !empty($_POST["Nivel"])) {
        if (preg_match('/[#$%^&*()+=\-\[\]\';,.\/{}|":<>?~\\\\]/', $_POST["NombreGrado"])) {
            echo '<div class="alert alert-danger">El nombre del Grado no puede contener caracteres especiales</div>';
        } else {
            $NombreGrado = ucfirst(strtolower(trim($_POST["NombreGrado"])));
            $id          = (int) $_POST["IdEscolar"];
            $Nivel       = $_POST["Nivel"];

            $stmt = $conexion->prepare("SELECT Id_AñoE FROM añoescolar WHERE Descripcion_AÑ = ? AND Id_AñoE != ?");
            $stmt->bind_param('si', $NombreGrado, $id);
            $stmt->execute();
            $duplicado = $stmt->get_result()->num_rows > 0;
            $stmt->close();

            if ($duplicado) {
                echo '<div class="alert alert-danger">El Nombre del Grado ya se encuentra registrado</div>';
            } else {
                $stmt = $conexion->prepare("UPDATE añoescolar SET Descripcion_AÑ = ?, Nivel = ? WHERE Id_AñoE = ?");
                $stmt->bind_param('ssi', $NombreGrado, $Nivel, $id);
                if ($stmt->execute()) {
                    $stmt->close();
                    redirect('Lista_Anio.php?success=2');
                }
                echo '<div class="alert alert-danger">Error al actualizar el Año Escolar.</div>';
                $stmt->close();
            }
        }
    } else {
        echo '<div class="alert alert-warning">Algunos campos están vacíos</div>';
    }
}
