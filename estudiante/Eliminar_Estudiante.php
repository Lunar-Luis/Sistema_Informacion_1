<?php
/** Elimina un estudiante. Requiere $conexion. Define $eliminarMensaje. */
$eliminarMensaje = '';

if (!empty($_GET['id'])) {
    $id = (int) $_GET['id'];

    // Bloquear si tiene inscripciones asociadas.
    $stmt = $conexion->prepare("SELECT COUNT(*) AS total FROM inscripcion WHERE Id_Estudi = ?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $total = (int) $stmt->get_result()->fetch_object()->total;
    $stmt->close();

    if ($total > 0) {
        $eliminarMensaje = '<div class="alert alert-danger">No se puede eliminar el estudiante porque tiene inscripciones asociadas.</div>';
    } else {
        $stmt = $conexion->prepare("DELETE FROM estudiante WHERE Id_Estudiante = ?");
        $stmt->bind_param('i', $id);
        $eliminarMensaje = $stmt->execute()
            ? '<div class="alert alert-success">Estudiante eliminado correctamente</div>'
            : '<div class="alert alert-danger">Error al eliminar</div>';
        $stmt->close();
    }
}
