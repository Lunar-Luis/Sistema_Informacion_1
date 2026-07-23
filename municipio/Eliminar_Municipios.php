<?php
/** Elimina un municipio si no tiene parroquias. Requiere $conexion. */
$eliminarMensaje = '';

if (!empty($_GET['id'])) {
    $id = (int) $_GET['id'];

    $stmt = $conexion->prepare("SELECT COUNT(*) AS total FROM parroquia WHERE Id_Municipios = ?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $total = (int) $stmt->get_result()->fetch_object()->total;
    $stmt->close();

    if ($total > 0) {
        $eliminarMensaje = '<div class="alert alert-danger">No se puede eliminar el Municipio porque está relacionado con una o varias Parroquias.</div>';
    } else {
        $stmt = $conexion->prepare("DELETE FROM municipio WHERE Id_Municipio = ?");
        $stmt->bind_param('i', $id);
        $eliminarMensaje = $stmt->execute()
            ? '<div class="alert alert-success">Municipio eliminado correctamente</div>'
            : '<div class="alert alert-danger">Error al eliminar</div>';
        $stmt->close();
    }
}
