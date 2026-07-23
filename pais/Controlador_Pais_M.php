<?php 
    function Existe($ID)
    {
        include "../conexion/conexion.php";

        $sql = "SELECT * FROM estado WHERE Id_Pais = '$ID'";
        $result = $conexion->query($sql);
        if ($result->num_rows > 0)
        {
            return true;
        }
        else
        {
            return false;
        }  
    }
?>

<?php 
    function Activate($ID)
    {
        include "../conexion/conexion.php";
        $sql = $conexion->query("SELECT * FROM pais where Id_Pais = '$ID'");
        $datos = $sql->fetch_object();

       
        return $datos->Status;
    }
?>


<?php

if (!empty($_POST["btnModificar"])) 
{
    if (!empty($_POST["NombrePais_M"]) and !empty($_POST["estatus_M"])) 
    {
        
       

        //Una vez que el estatus fue verificado, verificamos que el nombre del país no contenga números ni caracteres especiales
        if (preg_match('/[0-9]/', $_POST["NombrePais_M"]) or preg_match('/[#$%^&*()+=\-\[\]\';,.\/{}|":<>?~\\\\]/', $_POST["NombrePais_M"]))
        {
            echo '<div class="alert alert-danger">El nombre del pais no puede contener numeros ni caracteres especiales</div>';
                
         }
        else
        {
            //Aquí verificamos si el país ya existe
            $NombrePais = $_POST["NombrePais_M"];
            $id = $_POST["IdPais_M"];

            $validar = "SELECT * FROM pais WHERE Descripcion='$NombrePais' AND Id_Pais != $id";
            $validando = $conexion->query($validar);

            if ($validando->num_rows > 0) 
            {
                echo '<div class="alert alert-danger">El Nombre del País ya se encuentra registrado</div>';
            } 
            else 
            {
                //Si llegamos hasta aquí quiere decir que todo está correcto y podemos ingresar los datos a la base de datos.
                $estatus = $_POST["estatus_M"];

                    
                    if(Existe($id) && (Activate($id) != $estatus))
                    {
                        
                        $sql = $conexion->query("UPDATE pais SET Descripcion='$NombrePais', Status='$estatus' WHERE Id_Pais=$id");
                        if ($sql != 1)    
                        {
                            echo '<div class="alert alert-danger">Error al actualizar el país.</div>';
                        } 
                        
                        
                        $sqlEstados = $conexion->query("UPDATE estado SET Status_E='$estatus' WHERE Id_Pais=$id");
                        if ($sqlEstados == 1)
                        {
                            header('location:../Lista_Pais.php?success=2');
                        }
                        else
                        {
                            echo '<div class="alert alert-danger">Error al actualizar los estados asociados.</div>';
                        }
                    }
                    else
                    {
                        $sql = $conexion->query("UPDATE pais SET Descripcion='$NombrePais', Status='$estatus' WHERE Id_Pais=$id");
                        if ($sql == 1)    
                        {
                            header('location:../Lista_Pais.php?success=2');
                        } 
                        else 
                        {
                            echo '<div class="alert alert-danger">Error al actualizar el país.</div>';
                        }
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