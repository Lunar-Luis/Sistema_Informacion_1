<?php
/** Elimina un representante si no está asociado a estudiantes. Requiere $conexion. */
$eliminarMensaje = '';

if (!empty($_GET['id'])) {
    $id = (int) $_GET['id'];

    $stmt = $conexion->prepare("SELECT COUNT(*) AS total FROM estudiante WHERE ConQuienVive = ?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $total = (int) $stmt->get_result()->fetch_object()->total;
    $stmt->close();

    if ($total > 0) {
        $eliminarMensaje = '<div class="alert alert-danger">No se puede eliminar el representante porque está relacionado con uno o más estudiantes.</div>';
    } else {
        $stmt = $conexion->prepare("DELETE FROM padremadrerepresentante WHERE Id_Padre = ?");
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $eliminarMensaje = $stmt->affected_rows === 1
            ? '<div class="alert alert-success">Representante eliminado correctamente</div>'
            : '<div class="alert alert-danger">Error al eliminar</div>';
        $stmt->close();
    }
}
