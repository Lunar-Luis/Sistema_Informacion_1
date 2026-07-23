
<?php
    if (!empty($_POST["btnModificar"])) 
    {
        if (!empty($_POST["NombreCIudad"]) and !empty($_POST["Select_Parroquia"])) 
        {
            //Primero, verificamos que el nombre de la ciudad no contenga números ni caracteres especiales
            if (preg_match('/[0-9]/', $_POST["NombreCIudad"]) or preg_match('/[#$%^&*()+=\-\[\]\';,.\/{}|":<>?~\\\\]/', $_POST["NombreCIudad"]))
            {
                echo '<div class="alert alert-danger">La ciudad no puede contener numeros ni caracteres especiales</div>';
                
            }
            else
            {
                
                //Verificar si la ciudad ya existe
                $NombreCIudad=$_POST["NombreCIudad"];
                $ID = $_POST["IdCiudad"];
                $SelectParroquia = $_POST["Select_Parroquia"];

                $validar = "SELECT * FROM ciudad WHERE Descripcion_C='$NombreCIudad' AND Id_Ciudad != $ID AND Id_Parroquias='$SelectParroquia'";
                $validando = $conexion->query($validar);
                if ($validando->num_rows > 0) 
                {
                    echo '<div class="alert alert-danger">La ciudad ya se encuentra registrado</div>';
                } 
                else 
                {
                    //Si llegamos hasta aquí podemos insertar.
                    $sql = $conexion->query(" UPDATE ciudad set Descripcion_C='$NombreCIudad', Id_Parroquias='$SelectParroquia' where Id_Ciudad=$ID");
    
                    if ($sql) 
                    {
                        
                        header('location:../Lista_Ciudad.php?success=2');
                    } 
                    else
                    {
                        echo '<div class="alert alert-danger">Error al registrar</div>';
                    }
                }
            }
            
            
           
        } 
        else 
        {
            echo '<div class="alert alert-warning">Algunos campos estan vacios</div>';
        }
    }
?>