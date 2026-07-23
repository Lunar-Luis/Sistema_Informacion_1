<?php
/**
 * Controlador de modificación de país. Requiere $conexion.
 * Consultas preparadas para evitar inyección SQL.
 */

/** ¿El país tiene estados asociados? */
function paisTieneEstados(mysqli $conexion, int $id): bool
{
    $stmt = $conexion->prepare("SELECT 1 FROM estado WHERE Id_Pais = ? LIMIT 1");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $tiene = $stmt->get_result()->num_rows > 0;
    $stmt->close();
    return $tiene;
}

/** Devuelve el estatus actual del país. */
function estatusActualPais(mysqli $conexion, int $id): ?string
{
    $stmt = $conexion->prepare("SELECT Status FROM pais WHERE Id_Pais = ?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $obj = $stmt->get_result()->fetch_object();
    $stmt->close();
    return $obj->Status ?? null;
}

if (!empty($_POST["btnModificar"])) {
    if (!empty($_POST["NombrePais_M"]) && !empty($_POST["estatus_M"])) {
        if (preg_match('/[0-9]/', $_POST["NombrePais_M"]) || preg_match('/[#$%^&*()+=\-\[\]\';,.\/{}|":<>?~\\\\]/', $_POST["NombrePais_M"])) {
            echo '<div class="alert alert-danger">El nombre del país no puede contener números ni caracteres especiales</div>';
        } else {
            $NombrePais = ucfirst(strtolower(trim($_POST["NombrePais_M"])));
            $id         = (int) $_POST["IdPais_M"];
            $estatus    = $_POST["estatus_M"];

            // ¿Existe otro país con el mismo nombre?
            $stmt = $conexion->prepare("SELECT Id_Pais FROM pais WHERE Descripcion = ? AND Id_Pais != ?");
            $stmt->bind_param('si', $NombrePais, $id);
            $stmt->execute();
            $duplicado = $stmt->get_result()->num_rows > 0;
            $stmt->close();

            if ($duplicado) {
                echo '<div class="alert alert-danger">El Nombre del País ya se encuentra registrado</div>';
            } else {
                $cambioEstatus = estatusActualPais($conexion, $id) !== $estatus;

                $stmt = $conexion->prepare("UPDATE pais SET Descripcion = ?, Status = ? WHERE Id_Pais = ?");
                $stmt->bind_param('ssi', $NombrePais, $estatus, $id);
                $ok = $stmt->execute();
                $stmt->close();

                if (!$ok) {
                    echo '<div class="alert alert-danger">Error al actualizar el país.</div>';
                } else {
                    // Si cambió el estatus y tiene estados, propaga el cambio.
                    if ($cambioEstatus && paisTieneEstados($conexion, $id)) {
                        $stmt = $conexion->prepare("UPDATE estado SET Status_E = ? WHERE Id_Pais = ?");
                        $stmt->bind_param('si', $estatus, $id);
                        $stmt->execute();
                        $stmt->close();
                    }
                    redirect('Lista_Pais.php?success=2');
                }
            }
        }
    } else {
        echo '<div class="alert alert-warning">Algunos campos están vacíos</div>';
    }
}
