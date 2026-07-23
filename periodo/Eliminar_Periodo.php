<?php  
if (!empty($_GET["id"])) {  
    
    $id = $_GET["id"];  

    //Primero, verificamos si existen estados relacionados con el país  
    $resultado = $conexion->query("SELECT COUNT(*) AS total FROM inscripcion WHERE Id_Perio = $id");  
    $fila = $resultado->fetch_object();  

    if ($fila->total > 0) 
    {  
        // Si hay estados relacionados, mostramos un mensaje  
        echo '<div class="alert alert-danger">No se puede eliminar el Periodo Esccolar porque está relacionado con otros datos.</div>';  
    } 
    else 
    {  
        // Si no hay relaciones, procedemos a eliminar el país  
        $sql = $conexion->query("DELETE FROM periodoescolar WHERE Id_PeriodoE = $id");  
        
        if ($sql) 
        {  
            echo '<div class="alert alert-success">Periodo Escolar eliminado correctamente</div>';  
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