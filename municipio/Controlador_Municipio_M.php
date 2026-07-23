
<?php
    if (!empty($_POST["btnModificar"])) 
    {
        if (!empty($_POST["NombreMunicipio"]) and !empty($_POST["Select_Estado"])) 
        {
            //Primero, verificamos que el nombre del Municipio no contenga números ni caracteres especiales
            if (preg_match('/[0-9]/', $_POST["NombreMunicipio"]) or preg_match('/[#$%^&*()+=\-\[\]\';,.\/{}|":<>?~\\\\]/', $_POST["NombreMunicipio"]))
            {
                echo '<div class="alert alert-danger">El Municipio no puede contener numeros ni caracteres especiales</div>';
                
            }
            else
            {
                
                //Verificar si el Municipio ya existe
                $NombreMunicipio=$_POST["NombreMunicipio"];
                $ID = $_POST["IdMunicipio"];
                $SelectEstado = $_POST["Select_Estado"];

                $validar = "SELECT * FROM municipio WHERE Descripcion_M='$NombreMunicipio' AND Id_Municipio != $ID AND Id_Estado='$SelectEstado'";
                $validando = $conexion->query($validar);
                if ($validando->num_rows > 0) 
                {
                    echo '<div class="alert alert-danger">El Municipio ya se encuentra registrado</div>';
                } 
                else 
                {
                    //Si llegamos hasta aquí podemos insertar.
                    $sql = $conexion->query(" UPDATE municipio set Descripcion_M='$NombreMunicipio', Id_Estado='$SelectEstado' where Id_Municipio=$ID");
    
                    if ($sql) 
                    {
                        
                        header('location:../Lista_Municipios.php?success=2');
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