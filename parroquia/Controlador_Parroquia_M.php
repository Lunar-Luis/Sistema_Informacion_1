
<?php
    if (!empty($_POST["btnModificar"])) 
    {
        if (!empty($_POST["NombreParroquia"]) and !empty($_POST["Select_Municipio"])) 
        {
            //Primero, verificamos que el nombre de la Parroquia no contenga números ni caracteres especiales
            if (preg_match('/[0-9]/', $_POST["NombreParroquia"]) or preg_match('/[#$%^&*()+=\-\[\]\';,.\/{}|":<>?~\\\\]/', $_POST["NombreParroquia"]))
            {
                echo '<div class="alert alert-danger">La Parroquia no puede contener numeros ni caracteres especiales</div>';
                
            }
            else
            {
                
                //Verificar si la Parroquia ya existe
                $NombreParroquia=$_POST["NombreParroquia"];
                $ID = $_POST["IdParroquia"];
                $SelectMunicipio = $_POST["Select_Municipio"];

                $validar = "SELECT * FROM parroquia WHERE Descripcion_P='$NombreParroquia' AND Id_Parroquia != $ID AND Id_Municipios='$SelectMunicipio'";
                $validando = $conexion->query($validar);
                if ($validando->num_rows > 0) 
                {
                    echo '<div class="alert alert-danger">La Parroquia ya se encuentra registrado</div>';
                } 
                else 
                {
                    //Si llegamos hasta aquí podemos insertar.
                    $sql = $conexion->query(" UPDATE parroquia set Descripcion_P='$NombreParroquia', Id_Municipios='$SelectMunicipio' where Id_Parroquia=$ID");
    
                    if ($sql) 
                    {
                        
                        header('location:../Lista_Parroquias.php?success=2');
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