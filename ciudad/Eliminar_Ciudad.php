<?php
if (!empty($_GET["id"])) {

    $id = $_GET["id"];
    $resultado = $conexion->query("SELECT COUNT(*) AS total FROM persona WHERE DireccionVive = $id");
    $fila = $resultado->fetch_object();
    if ($fila->total > 0) {
        //Si hay ciudad relacionados, mostramos un mensaje  
        echo '<div class="alert alert-danger">No se puede eliminar la ciudad porque está relacionada con otros datos.</div>';
    } else {
        //Si no hay ningun impedimento, elimnamos
        $sql = $conexion->query("DELETE from ciudad where Id_Ciudad=$id");

        if ($sql == 1) {
            echo '<div class="alert alert-success">Ciudad eliminado correctamente</div>';
        } else {
            echo '<div class="alert alert-danger">Error al eliminar</div>';
        }
    }
?>

    <script>
        window.history.replaceState(null, null, window.location.pathname);
    </script>

<?php
}
?>