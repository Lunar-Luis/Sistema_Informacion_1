<?php
    if (!empty($_GET["id"])) {
            
            $id=$_GET["id"];
            
            //Primero, verificamos si existen parroquias relacionados con el municipio  
            $resultado = $conexion->query("SELECT COUNT(*) AS total FROM parroquia WHERE Id_Municipios = $id");  
            $fila = $resultado->fetch_object(); 

            if ($fila->total > 0) 
            {  
                //Si hay Parroquias relacionados, mostramos un mensaje  
                echo '<div class="alert alert-danger">No se puede eliminar el Municipio porque porque está relacionado con una o varias Parroquias.</div>';  
            }
            else
            {
                //Si no hay ningun impedimento, elimnamos
                $sql=$conexion->query("DELETE from municipio where Id_Municipio=$id");

                if ($sql==1) 
                {
                    echo '<div class="alert alert-success">Municipio eliminado correctamente</div>';
                } 
                else 
                {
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