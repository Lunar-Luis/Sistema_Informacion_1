<?php
if (!empty($_GET["id"])) {

    $id = $_GET["id"];


    //Si no hay ningun impedimento, elimnamos
    $sql = $conexion->query("DELETE from profesor where Id_Profesor=$id");

    if ($sql == 1) {
        echo '<div class="alert alert-success">Profesor eliminado correctamente</div>';
    } else {
        echo '<div class="alert alert-danger">Error al eliminar</div>';
    }


?>

    <script>
        window.history.replaceState(null, null, window.location.pathname);
    </script>

<?php
}
?>