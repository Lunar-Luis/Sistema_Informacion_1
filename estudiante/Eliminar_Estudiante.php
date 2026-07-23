<?php
if (!empty($_GET["id"])) {

    $id = $_GET["id"];


    //Si no hay ningun impedimento, elimnamos
    $sql = $conexion->query("DELETE from estudiante where Id_Estudiante=$id");

    if ($sql == 1) {
        echo '<div class="alert alert-success">Estudiante eliminado correctamente</div>';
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