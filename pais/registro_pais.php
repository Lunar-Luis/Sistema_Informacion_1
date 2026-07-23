<?php
/**
 * Procesa el alta de un país. Requiere $conexion.
 * Usa consultas preparadas para evitar inyección SQL.
 */
if (!empty($_POST["btnAgregar"])) {
    if (!empty($_POST["NombrePais"]) && !empty($_POST["estatus"])) {
        // El nombre no puede contener números ni caracteres especiales.
        if (preg_match('/[0-9]/', $_POST["NombrePais"]) || preg_match('/[#$%^&*()+=\-\[\]\';,.\/{}|":<>?~\\\\]/', $_POST["NombrePais"])) {
            echo '<div class="alert alert-danger">El nombre del país no puede contener números ni caracteres especiales</div>';
        } else {
            // Normaliza: primera letra en mayúscula.
            $NombrePais = ucfirst(strtolower(trim($_POST["NombrePais"])));
            $estatus    = $_POST["estatus"];

            // ¿El país ya existe?
            $stmt = $conexion->prepare("SELECT Id_Pais FROM pais WHERE Descripcion = ?");
            $stmt->bind_param('s', $NombrePais);
            $stmt->execute();
            $existe = $stmt->get_result()->num_rows > 0;
            $stmt->close();

            if ($existe) {
                echo '<div class="alert alert-danger">El Nombre del País ya se encuentra registrado</div>';
            } else {
                $stmt = $conexion->prepare("INSERT INTO pais (Descripcion, Status) VALUES (?, ?)");
                $stmt->bind_param('ss', $NombrePais, $estatus);
                if ($stmt->execute()) {
                    $stmt->close();
                    redirect('Lista_Pais.php?success=1');
                } else {
                    echo '<div class="alert alert-danger">Error al registrar</div>';
                }
                $stmt->close();
            }
        }
    } else {
        echo '<div class="alert alert-warning">Algunos campos están vacíos</div>';
    }
}
