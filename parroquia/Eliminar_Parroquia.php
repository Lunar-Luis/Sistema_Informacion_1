<?php
    if (!empty($_GET["id"])) {
            
            $id=$_GET["id"];
            
            //Primero, verificamos si existen ciudad relacionados con la parroquia 
            $resultado = $conexion->query("SELECT COUNT(*) AS total FROM ciudad WHERE Id_Parroquias = $id");  
            $fila = $resultado->fetch_object(); 

            if ($fila->total > 0) 
            {  
                //Si hay ciudad relacionados, mostramos un mensaje  
                echo '<div class="alert alert-danger">No se puede eliminar la parroquia porque porque está relacionado con una o varias ciudades.</div>';  
            }
            else
            {
                //Si no hay ningun impedimento, elimnamos
                $sql=$conexion->query("DELETE from parroquia where Id_Parroquia=$id");

                if ($sql==1) 
                {
                    echo '<div class="alert alert-success">Parroquia eliminado correctamente</div>';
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