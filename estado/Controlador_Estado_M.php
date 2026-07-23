<?php
/**
 * Controlador de modificación de estado. Requiere $conexion. Consultas preparadas.
 */

/** ¿El país indicado está inactivo? */
function paisInactivo(mysqli $conexion, int $idPais): bool
{
    $stmt = $conexion->prepare("SELECT Status FROM pais WHERE Id_Pais = ?");
    $stmt->bind_param('i', $idPais);
    $stmt->execute();
    $obj = $stmt->get_result()->fetch_object();
    $stmt->close();
    return ($obj->Status ?? '') === 'Inactivo';
}

if (!empty($_POST["btnModificar"])) {
    if (!empty($_POST["NombreEstado"]) && !empty($_POST["Sele_Pais"]) && !empty($_POST["estatus"])) {
        $ID        = (int) $_POST["IdEstado"];
        $SelecPais = (int) $_POST["Sele_Pais"];
        $Estatus   = $_POST["estatus"];

        // No se puede activar un estado cuyo país está inactivo.
        if (paisInactivo($conexion, $SelecPais) && $Estatus === "Activo") {
            echo '<div class="alert alert-danger">No se puede activar el Estado porque el país asociado está inactivo</div>';
        } elseif (preg_match('/[0-9]/', $_POST["NombreEstado"]) || preg_match('/[#$%^&*()+=\-\[\]\';,.\/{}|":<>?~\\\\]/', $_POST["NombreEstado"])) {
            echo '<div class="alert alert-danger">El nombre del Estado no puede contener números ni caracteres especiales</div>';
        } else {
            $NombreEstado = ucfirst(strtolower(trim($_POST["NombreEstado"])));

            // Validar duplicado dentro del mismo país (excluyendo el actual).
            $stmt = $conexion->prepare("SELECT Id_Estados FROM estado WHERE Descripcion_E = ? AND Id_Estados != ? AND Id_Pais = ?");
            $stmt->bind_param('sii', $NombreEstado, $ID, $SelecPais);
            $stmt->execute();
            $duplicado = $stmt->get_result()->num_rows > 0;
            $stmt->close();

            if ($duplicado) {
                echo '<div class="alert alert-danger">El Estado ya se encuentra registrado</div>';
            } else {
                $stmt = $conexion->prepare("UPDATE estado SET Descripcion_E = ?, Id_Pais = ?, Status_E = ? WHERE Id_Estados = ?");
                $stmt->bind_param('sisi', $NombreEstado, $SelecPais, $Estatus, $ID);
                if ($stmt->execute()) {
                    $stmt->close();
                    redirect('Lista_Estados.php?success=2');
                }
                echo '<div class="alert alert-danger">Error al registrar</div>';
                $stmt->close();
            }
        }
    } else {
        echo '<div class="alert alert-warning">Algunos campos están vacíos</div>';
    }
}
