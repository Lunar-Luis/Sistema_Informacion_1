<?php
/**
 * Elimina un estado si no tiene municipios relacionados. Requiere $conexion.
 * Define $eliminarMensaje (el listado lo imprime).
 */
$eliminarMensaje = '';

if (!empty($_GET['id'])) {
    $id = (int) $_GET['id'];

    $stmt = $conexion->prepare("SELECT COUNT(*) AS total FROM municipio WHERE Id_Estado = ?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $total = (int) $stmt->get_result()->fetch_object()->total;
    $stmt->close();

    if ($total > 0) {
        $eliminarMensaje = '<div class="alert alert-danger">No se puede eliminar el Estado porque está relacionado con uno o varios Municipios.</div>';
    } else {
        $stmt = $conexion->prepare("DELETE FROM estado WHERE Id_Estados = ?");
        $stmt->bind_param('i', $id);
        $eliminarMensaje = $stmt->execute()
            ? '<div class="alert alert-success">Estado eliminado correctamente</div>'
            : '<div class="alert alert-danger">Error al eliminar</div>';
        $stmt->close();
    }
}
