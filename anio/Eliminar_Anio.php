<?php
/** Elimina un año escolar si no tiene inscripciones. Requiere $conexion. */
$eliminarMensaje = '';

if (!empty($_GET['id'])) {
    $id = (int) $_GET['id'];

    $stmt = $conexion->prepare("SELECT COUNT(*) AS total FROM inscripcion WHERE Id_Ano = ?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $total = (int) $stmt->get_result()->fetch_object()->total;
    $stmt->close();

    if ($total > 0) {
        $eliminarMensaje = '<div class="alert alert-danger">No se puede eliminar el Año Escolar porque está relacionado con otros datos.</div>';
    } else {
        $stmt = $conexion->prepare("DELETE FROM añoescolar WHERE Id_AñoE = ?");
        $stmt->bind_param('i', $id);
        $eliminarMensaje = $stmt->execute()
            ? '<div class="alert alert-success">Año Escolar eliminado correctamente</div>'
            : '<div class="alert alert-danger">Error al eliminar</div>';
        $stmt->close();
    }
}
