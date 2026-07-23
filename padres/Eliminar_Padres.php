<?php
if (!empty($_GET["id"])) {
    $id = $_GET["id"];

    // Verificar si el padre está relacionado con algún estudiante
    $sql_check = $conexion->prepare("SELECT COUNT(*) as total FROM estudiante WHERE ConQuienVive = ?");
    $sql_check->bind_param("i", $id);
    $sql_check->execute();
    $result = $sql_check->get_result()->fetch_assoc();

    if ($result["total"] > 0) {
        echo '<div class="alert alert-danger">No se puede eliminar el representante porque está relacionado con uno o más estudiantes.</div>';
    } else {
        // Eliminar el representante
        $sql_delete = $conexion->prepare("DELETE FROM padremadrerepresentante WHERE Id_Padre = ?");
        $sql_delete->bind_param("i", $id);
        $sql_delete->execute();

        if ($sql_delete->affected_rows == 1) {
            echo '<div class="alert alert-success">Representante eliminado correctamente</div>';
        } else {
            echo '<div class="alert alert-danger">Error al eliminar</div>';
        }
    }
}
?>

<script>
    window.history.replaceState(null, null, window.location.pathname);
</script>