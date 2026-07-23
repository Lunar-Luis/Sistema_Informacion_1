<?php
/** Elimina una persona si no es profesor ni representante. Requiere $conexion. */
$eliminarMensaje = '';

if (!empty($_GET['id'])) {
    $id = (int) $_GET['id'];

    $stmt = $conexion->prepare("SELECT
        (SELECT COUNT(*) FROM profesor WHERE Id_Persona = ?) +
        (SELECT COUNT(*) FROM padremadrerepresentante WHERE Id_Persona = ?) +
        (SELECT COUNT(*) FROM estudiante WHERE Id_Persona = ?) AS total");
    $stmt->bind_param('iii', $id, $id, $id);
    $stmt->execute();
    $total = (int) $stmt->get_result()->fetch_object()->total;
    $stmt->close();

    if ($total > 0) {
        $eliminarMensaje = '<div class="alert alert-danger">No se puede eliminar la persona porque está relacionada con otros datos.</div>';
    } else {
        $stmt = $conexion->prepare("DELETE FROM persona WHERE Id_Persona = ?");
        $stmt->bind_param('i', $id);
        $eliminarMensaje = $stmt->execute()
            ? '<div class="alert alert-success">Persona eliminada correctamente</div>'
            : '<div class="alert alert-danger">Error al eliminar</div>';
        $stmt->close();
    }
}
