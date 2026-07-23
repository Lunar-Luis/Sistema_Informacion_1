<?php
if (!empty($_GET["id"])) {
    $id = $_GET["id"];
    //Primero, verificamos si existen ciudad relacionados con la parroquia 
    $resultado = $conexion->query("SELECT COUNT(*) AS total FROM profesor WHERE Id_Persona = $id"); 
    $fila = $resultado->fetch_object(); 
    $resultado1 = $conexion->query("SELECT COUNT(*) AS total FROM padremadrerepresentante WHERE Id_Persona = $id"); 
    $fila1 = $resultado1->fetch_object(); 
    if ($fila->total > 0 || $fila1->total > 0){  
        //Si hay ciudad relacionados, mostramos un mensaje  
            echo '<div class="alert alert-danger">No se puede eliminar la persona porque está relacionada con otros datos.</div>';  
    }else{
        //Si no hay ningun impedimento, elimnamos
        $sql = $conexion->query("DELETE from persona where Id_Persona=$id");

        if ($sql == 1) {
            echo '<div class="alert alert-success">Persona eliminado correctamente</div>';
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