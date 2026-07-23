<?php  
if (!empty($_GET["id"])) 
{  
    $id = $_GET["id"];  

    //Primero, verificamos si existen registros relacionados con el estado  
    $resultado = $conexion->query("SELECT COUNT(*) AS total FROM municipio WHERE Id_Estado = $id");  
    $fila = $resultado->fetch_object(); 

    if ($fila->total > 0) 
    {  
        //Si hay Muncipios relacionados, mostramos un mensaje  
        echo '<div class="alert alert-danger">No se puede eliminar el Estado porque porque está relacionado con uno o varios Municipios.</div>';  
    } 
    else 
    {  
        // Si no hay relaciones, procedemos a eliminar el estado  
        $sql = $conexion->query("DELETE FROM estado WHERE Id_Estados = $id");  

        if ($sql) {  
            echo '<div class="alert alert-success">Estado eliminado correctamente</div>';  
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