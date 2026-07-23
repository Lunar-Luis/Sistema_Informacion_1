<?php
/** Elimina una parroquia si no tiene ciudades. Requiere $conexion. */
$eliminarMensaje = '';

if (!empty($_GET['id'])) {
    $id = (int) $_GET['id'];

    $stmt = $conexion->prepare("SELECT COUNT(*) AS total FROM ciudad WHERE Id_Parroquias = ?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $total = (int) $stmt->get_result()->fetch_object()->total;
    $stmt->close();

    if ($total > 0) {
        $eliminarMensaje = '<div class="alert alert-danger">No se puede eliminar la Parroquia porque está relacionada con una o varias Ciudades.</div>';
    } else {
        $stmt = $conexion->prepare("DELETE FROM parroquia WHERE Id_Parroquia = ?");
        $stmt->bind_param('i', $id);
        $eliminarMensaje = $stmt->execute()
            ? '<div class="alert alert-success">Parroquia eliminada correctamente</div>'
            : '<div class="alert alert-danger">Error al eliminar</div>';
        $stmt->close();
    }
}
