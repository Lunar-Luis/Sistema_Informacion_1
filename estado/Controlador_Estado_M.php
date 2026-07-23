<?php 
    function Inactive($id)
    {
        include "../conexion/conexion.php";
        $sql = $conexion->query("SELECT * FROM pais where Id_Pais = '$id'");
        $datos = $sql->fetch_object();

        if($datos->Status =="Inactivo")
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
    if (!empty($_POST["btnModificar"])) 
    {
        if (!empty($_POST["NombreEstado"]) and !empty($_POST["Sele_Pais"]) and !empty($_POST["estatus"])) 
        {

            //Antes de modificar el estatus, debemos comprobar que no tenga asociado un municipio asociado 
            $ID = $_POST["IdEstado"];
            $SelecPais = $_POST["Sele_Pais"];
            $Estatus = $_POST["estatus"];
            $proceed=true;//Variable que nos permitirá saber si podemos realizar el resto de modificaciones

            //Condición que verifica que el pais asociado no esté inactivo
            if(Inactive($SelecPais) && ($Estatus == "Activo"))
            {
                $proceed=false;   
                echo '<div class="alert alert-danger">No se puede cambiar el estatus del Estado porque el pais asociado está inactivo</div>';
                    
            }

            if($proceed==true)
            {
                //Una vez que el estatus fue verificado, verificamos que el nombre del país no contenga números ni caracteres especiales
                if (preg_match('/[0-9]/', $_POST["NombreEstado"]) or preg_match('/[#$%^&*()+=\-\[\]\';,.\/{}|":<>?~\\\\]/', $_POST["NombreEstado"]))
                {
                    echo '<div class="alert alert-danger">El nombre del pais no puede contener numeros ni caracteres especiales</div>';
                    
                }
                else
                {
                    //Aquí debemos verificar que el estado exista

                    /*En este caso, el nombre del estado puede estar repetido porque existe nombres de estados 
                    iguales en diferentes paises, por lo que se debe verificar que 
                    el estado no exista en el mismo pais*/
                    
                    $NombreEstado = $_POST["NombreEstado"];
                    $validar = "SELECT * FROM estado WHERE Descripcion_E='$NombreEstado' AND Id_Estados != $ID AND Id_Pais='$SelecPais'";
                    //Lo anterior nos ayuda un monton con esto.
                    
                    $validando = $conexion->query($validar);
                    if ($validando->num_rows > 0) 
                    {
                        echo '<div class="alert alert-danger">El Estado ya se encuentra registrado</div>';
                    } 
                    else 
                    {
                        //Si todo está bien, modificamos nuestro estado
                        
                        $sql = $conexion->query("update estado set Descripcion_E='$NombreEstado', Id_Pais='$SelecPais', Status_E='$Estatus' where Id_Estados= $ID ");

                        if ($sql) 
                        {
                           
                            header('location:../Lista_Estados.php?success=2');
                        } 
                        else 
                        {
                            echo '<div class="alert alert-danger">Error al registrar</div>';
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