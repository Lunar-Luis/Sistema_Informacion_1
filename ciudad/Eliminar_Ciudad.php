<?php
/** Elimina una ciudad si ninguna persona la tiene como domicilio. Requiere $conexion. */
$eliminarMensaje = '';

if (!empty($_GET['id'])) {
    $id = (int) $_GET['id'];

    $stmt = $conexion->prepare("SELECT COUNT(*) AS total FROM persona WHERE DireccionVive = ?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $total = (int) $stmt->get_result()->fetch_object()->total;
    $stmt->close();

    if ($total > 0) {
        $eliminarMensaje = '<div class="alert alert-danger">No se puede eliminar la ciudad porque está relacionada con otros datos.</div>';
    } else {
        $stmt = $conexion->prepare("DELETE FROM ciudad WHERE Id_Ciudad = ?");
        $stmt->bind_param('i', $id);
        $eliminarMensaje = $stmt->execute()
            ? '<div class="alert alert-success">Ciudad eliminada correctamente</div>'
            : '<div class="alert alert-danger">Error al eliminar</div>';
        $stmt->close();
    }
}
