<?php
if (!empty($_GET["id"])) {
    $id = $_GET["id"];

    $stmt = $conexion->prepare("DELETE FROM inscripcion WHERE Id_Inscripcion = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        echo '<div class="alert alert-success">Inscripción eliminada correctamente</div>';
    } else {
        echo '<div class="alert alert-danger">Error al eliminar la inscripción: </div>'; // Depuración: muestra el error de la base de datos
    }

    $stmt->close();
}
?>

<script>
    window.history.replaceState(null, null, window.location.href);
</script>