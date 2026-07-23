<?php
/** Elimina un profesor. Requiere $conexion. Define $eliminarMensaje. */
$eliminarMensaje = '';

if (!empty($_GET['id'])) {
    $id = (int) $_GET['id'];
    $stmt = $conexion->prepare("DELETE FROM profesor WHERE Id_Profesor = ?");
    $stmt->bind_param('i', $id);
    $eliminarMensaje = $stmt->execute()
        ? '<div class="alert alert-success">Profesor eliminado correctamente</div>'
        : '<div class="alert alert-danger">Error al eliminar</div>';
    $stmt->close();
}
