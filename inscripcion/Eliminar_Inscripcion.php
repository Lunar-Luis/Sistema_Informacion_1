<?php
/** Elimina una inscripción. Requiere $conexion. Define $eliminarMensaje. */
$eliminarMensaje = '';

if (!empty($_GET['id'])) {
    $id = (int) $_GET['id'];
    $stmt = $conexion->prepare("DELETE FROM inscripcion WHERE Id_Inscripcion = ?");
    $stmt->bind_param('i', $id);
    $eliminarMensaje = $stmt->execute()
        ? '<div class="alert alert-success">Inscripción eliminada correctamente</div>'
        : '<div class="alert alert-danger">Error al eliminar la inscripción</div>';
    $stmt->close();
}
