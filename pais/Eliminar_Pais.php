<?php  
if (!empty($_GET["id"])) {  
    
    $id = $_GET["id"];  

    //Primero, verificamos si existen estados relacionados con el país  
    $resultado = $conexion->query("SELECT COUNT(*) AS total FROM estado WHERE Id_Pais = $id");  
    $fila = $resultado->fetch_object();  

    if ($fila->total > 0) 
    {  
        // Si hay estados relacionados, mostramos un mensaje  
        echo '<div class="alert alert-danger">No se puede eliminar el País porque está relacionado con uno o varios Estados.</div>';  
    } 
    else 
    {  
        // Si no hay relaciones, procedemos a eliminar el país  
        $sql = $conexion->query("DELETE FROM pais WHERE Id_Pais = $id");  
        
        if ($sql) 
        {  
            echo '<div class="alert alert-success">País eliminado correctamente</div>';  
        } 
        else 
        {  
            echo '<div class="alert alert-danger">Error al eliminar</div>';  
        }  
    }  
?>  

<script>  
    window.history.replaceState(null, null, window.location.href);  
</script>  

<?php  
}  
?>