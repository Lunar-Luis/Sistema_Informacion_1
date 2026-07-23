<?php
/**
 * Elimina un país si no tiene estados relacionados.
 * Requiere que $conexion exista. Define $eliminarMensaje con el resultado
 * (el listado lo imprime), en lugar de hacer echo directamente.
 */
$eliminarMensaje = '';

if (!empty($_GET['id'])) {
    $id = (int) $_GET['id'];

    // ¿Existen estados relacionados con el país?
    $stmt = $conexion->prepare("SELECT COUNT(*) AS total FROM estado WHERE Id_Pais = ?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $total = (int) $stmt->get_result()->fetch_object()->total;
    $stmt->close();

    if ($total > 0) {
        $eliminarMensaje = '<div class="alert alert-danger">No se puede eliminar el País porque está relacionado con uno o varios Estados.</div>';
    } else {
        $stmt = $conexion->prepare("DELETE FROM pais WHERE Id_Pais = ?");
        $stmt->bind_param('i', $id);
        if ($stmt->execute()) {
            $eliminarMensaje = '<div class="alert alert-success">País eliminado correctamente</div>';
        } else {
            $eliminarMensaje = '<div class="alert alert-danger">Error al eliminar</div>';
        }
        $stmt->close();
    }
}
