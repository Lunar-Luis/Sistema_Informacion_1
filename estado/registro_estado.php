<?php
/**
 * Alta de estado. Requiere $conexion. Consultas preparadas.
 */
if (!empty($_POST["btnAgregar"])) {
    if (!empty($_POST["NombreEstado"]) && !empty($_POST["Sele_Pais"]) && !empty($_POST["estatus"])) {
        if (preg_match('/[0-9]/', $_POST["NombreEstado"]) || preg_match('/[#$%^&*()+=\-\[\]\';,.\/{}|":<>?~\\\\]/', $_POST["NombreEstado"])) {
            echo '<div class="alert alert-danger">El nombre del Estado no puede contener números ni caracteres especiales</div>';
        } else {
            $NombreEstado = ucfirst(strtolower(trim($_POST["NombreEstado"])));
            $SelecPais    = (int) $_POST["Sele_Pais"];
            $Estatus      = $_POST["estatus"];

            // Un estado puede repetir nombre en distinto país: validamos por país.
            $stmt = $conexion->prepare("SELECT Id_Estados FROM estado WHERE Descripcion_E = ? AND Id_Pais = ?");
            $stmt->bind_param('si', $NombreEstado, $SelecPais);
            $stmt->execute();
            $existe = $stmt->get_result()->num_rows > 0;
            $stmt->close();

            if ($existe) {
                echo '<div class="alert alert-danger">El Estado ya se encuentra registrado</div>';
            } else {
                $stmt = $conexion->prepare("INSERT INTO estado (Descripcion_E, Id_Pais, Status_E) VALUES (?, ?, ?)");
                $stmt->bind_param('sis', $NombreEstado, $SelecPais, $Estatus);
                if ($stmt->execute()) {
                    $stmt->close();
                    redirect('Lista_Estados.php?success=1');
                }
                echo '<div class="alert alert-danger">Error al registrar</div>';
                $stmt->close();
            }
        }
    } else {
        echo '<div class="alert alert-warning">Algunos campos están vacíos</div>';
    }
}
