<?php
    function NumOP($Obt,)
    {
        if (!empty($Obt)) 
        {
            if (!(preg_match('/[0-9]/', $Obt)) || preg_match('/[#$%^&*()+=\-\[\]\';,.\/{}|":<>?~\\\\]/', $Obt)) 
            {
                
                echo '<div class="alert alert-danger">El Tlf 2 no puede contener letras ni caracteres</div>';
                return true;
                
            }
            elseif((strlen($Obt) < 11) || (strlen($Obt) > 11))
            {
                if(strlen($Obt) < 11)
                {
                    echo '<div class="alert alert-danger">El Tlf 2 es muy corto</div>';
                    return true;
                }
                elseif(strlen($Obt) > 11)
                {
                    echo '<div class="alert alert-danger">El Tlf 2 es muy largo</div>';
                    return true;
                }
            }
            else
            {
                return false;
            }
            
        }
        else
        {
            return false;
        }
         
    }
?>



<?php
    function VC($Cor)
    {
        include "../conexion/conexion.php";
        $sql = $conexion->query("SELECT * FROM persona WHERE CorreoElectronico = '$Cor'");
        $sql2 = $conexion->query("SELECT * FROM profesor WHERE CorreoElectronico2 = '$Cor'");
        
        if ($sql->num_rows > 0) 
        {
            echo '<div class="alert alert-danger">El correo electrónico ya se encuentra registrado</div>';
            return true;
        }
        elseif($sql2->num_rows > 0)
        {
            echo '<div class="alert alert-danger">El correo electrónico ya se encuentra registrado</div>';
            return true;
        }
        else
        {
            return false;
        }
   
    }
?>


<?php
    function ObtenerID($ced)
    {
        include "../conexion/conexion.php";
        $sql = $conexion->query("SELECT Id_Persona FROM persona WHERE Cedula = '$ced'");
        $Per = $sql->fetch_object();
        return $Per->Id_Persona;
    }
?>


<?php
if (!empty($_POST["btnAgregar"])) {
    // Verificar que los campos obligatorios no estén vacíos
    if (!empty($_POST["NombrePadre"]) && !empty($_POST["ApellidoPadre"]) && !empty($_POST["CedulaPadre"]) && !empty($_POST["Select_Ciudad_Vive"]) && !empty($_POST["Select_Ciudad_Trabaja"])) {

        //Variable de control
        $Paso= true;

        //Variables con las que se van a trabajar(Validar)
        $nombre = $_POST["NombrePadre"];
        $apellido = $_POST["ApellidoPadre"];
        $cedula = $_POST['CedulaPadre'];
        $telefono1 = $_POST['TelefonoPadre1'];
        $telefono2 = isset($_POST['TelefonoPadre2']) && !empty($_POST['TelefonoPadre2']) ? $_POST['TelefonoPadre2'] : null; // Operador ternario
        $correo = $_POST['CorreoPadre'];
        
        
        $estado_civil = $_POST['Sele_EstadoCivil'];
        $direccion_vive = $_POST['Select_Ciudad_Vive']; // ID de la ciudad donde vive
        $estatus = $_POST['estatus'];
        $direccion_trabajo = $_POST['Select_Ciudad_Trabaja']; // ID de la ciudad donde trabaja


        //Antes de hacer cualquier cosa, verificar si la cedula ya existe
        $validar1 = "SELECT * FROM persona WHERE cedula='$cedula'";
        $validando1 = $conexion->query($validar1);
        
        if ($validando1->num_rows > 0)
        {
            
            $IDP = ObtenerID($cedula);
            $validar2 = "SELECT * FROM padremadrerepresentante WHERE Id_Persona='$IDP'";
            $validando2 = $conexion->query($validar2);
            
            if($validando2->num_rows > 0)
            {
                echo '<div class="alert alert-danger">La cedula ya se encuentra registrada</div>';
            }
            else
            {

                $IdPadre = $_POST['IdPadre'];
                // Obtener el ID de la persona recién insertada

                // Insertar en la tabla Padremadrerepresentante
                $sql_padre = "INSERT INTO padremadrerepresentante (Id_Padre, Id_Persona, DireccionTrabajo) VALUES (?, ?, ?)";
                $stmt_padre = $conexion->prepare($sql_padre);

                if ($stmt_padre) 
                {
                    $stmt_padre->bind_param("iii", $IdPadre, $IDP, $direccion_trabajo);

                    if ($stmt_padre->execute()) 
                    {
                         header('location:../Lista_Padres.php?success=1');
                    } 
                    else 
                    {
                        echo "Error al insertar en padremadrerepresentante: " . $stmt_padre->error;
                    }

                    $stmt_padre->close();
                } 
                else 
                {
                    echo "Error en la preparación de la consulta para padremadrerepresentante: " . $conexion->error;
                }

            }
        }
        else
        {
            //ZONA DE VALIDACIONES
            if (preg_match('/[0-9]/', $nombre) || preg_match('/[#$%^&*()+=\-\[\]\';,.\/{}|":<>?~\\\\]/', $nombre)) 
            {
                echo '<div class="alert alert-danger">El nombre no puede contener números ni caracteres especiales</div>';
                $_POST['NombrePadre'] = '';
                $Paso= false;
            } 
            
            if (preg_match('/[0-9]/', $apellido) || preg_match('/[#$%^&*()+=\-\[\]\';,.\/{}|":<>?~\\\\]/', $apellido)) 
            {
                echo '<div class="alert alert-danger">El apellido no puede contener números ni caracteres especiales</div>';
                $_POST['ApellidoPadre'] = '';
                $Paso= false;
            } 
            
            //Verificar que la cedula, su primer digito no sea 0
            if(substr($cedula, 0, 1) == 0)
            {
                echo '<div class="alert alert-danger">La cedula no puede empezar por 0</div>';
                $_POST['CedulaPadre'] = '';
                $Paso= false;
            }
            elseif (!(preg_match('/[0-9]/', $cedula)) || preg_match('/[#$%^&*()+=\-\[\]\';,.\/{}|":<>?~\\\\]/', $cedula)) 
            {
                echo '<div class="alert alert-danger">La cedula no puede contener letras ni caracteres, ni empezar por 0</div>';
                $_POST['CedulaPadre'] = '';
                $Paso= false;
            }
            elseif((strlen($cedula) < 7) || (strlen($cedula) > 8))
            {
                if(strlen($cedula) < 7)
                {
                    echo '<div class="alert alert-danger">La cedula es muy corta</div>';
                }
                elseif(strlen($cedula) > 8)
                {
                    echo '<div class="alert alert-danger">La cedula es muy larga</div>';
                }
                $_POST['CedulaPadre'] = '';
                $Paso= false;
            }
            
            if (!(preg_match('/[0-9]/', $telefono1)) || preg_match('/[#$%^&*()+=\-\[\]\';,.\/{}|":<>?~\\\\]/', $telefono1)) 
            {
                echo '<div class="alert alert-danger">El número de Tlf 1 no puede contener letras ni caracteres</div>';
                $_POST['TelefonoPadre1'] = '';
                $Paso= false;
            }
            elseif((strlen($telefono1) < 11) || (strlen($telefono1) > 11))
            {
                if(strlen($telefono1) < 11)
                {
                    echo '<div class="alert alert-danger">El Tlf 1 es muy corto</div>';
                }
                elseif(strlen($telefono1) > 11)
                {
                    echo '<div class="alert alert-danger">El Tlf 1 es muy largo</div>';
                }
                $_POST['TelefonoPadre1'] = '';
                $Paso= false;
            }
            elseif($telefono1 == $telefono2)
            {
                echo '<div class="alert alert-danger">El Tlf 1 no puede ser igual al Tlf 2</div>';
                $_POST['TelefonoPadre2'] = '';
                $Paso= false;
            }
            
            if (NumOP($telefono2)) 
            {
                $_POST['TelefonoPadre2'] = '';
                $Paso= false;
            }
            
            if (!(filter_var($correo, FILTER_VALIDATE_EMAIL))) 
            {
                echo '<div class="alert alert-danger">El correo electrónico no es válido</div>';
                $_POST['CorreoPadre'] = '';
                $Paso= false;
            }
            elseif(strlen($correo) > 40)
            {
                echo '<div class="alert alert-danger">El correo electrónico es muy largo</div>';
                $_POST['CorreoPadre'] = '';
                $Paso= false;
            }
            elseif(VC($correo))
            {
                $_POST['CorreoPadre'] = '';
                $Paso= false;
            }
            

            //FIN DE LAS VALIDACIONES
            if($Paso == true)
            {
                
                // Transformar a minúsculas y poner en mayúscula la primera letra del nombre y apellido
                $nombre = strtolower($nombre);
                $nombre = ucfirst($nombre);

                $apellido = strtolower($apellido);
                $apellido = ucfirst($apellido);
                
                
                // Insertar en la tabla Persona
                function getNextId1($conexion)
                {
                    $sql = "SELECT MAX(Id_Persona) AS max_id FROM persona";
                    $result = $conexion->query($sql);
                    $row = $result->fetch_assoc();
                    $nextIdPersona = $row['max_id'] + 1;
                    return $nextIdPersona;
                }
                // Obtener el siguiente ID
                $nextIdPersona = getNextId1($conexion);

                $sql_persona = "INSERT INTO persona (Id_Persona, Cedula, Nombre, Apellido, EstadoCivil, DireccionVive, Telefono1, Telefono2, CorreoElectronico, Status) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
                $stmt_persona = $conexion->prepare($sql_persona);

                if ($stmt_persona) {
                    $stmt_persona->bind_param("issssissss", $nextIdPersona, $cedula, $nombre, $apellido, $estado_civil, $direccion_vive, $telefono1, $telefono2, $correo, $estatus);

                    if ($stmt_persona->execute()) {

                        $IdPadre = $_POST['IdPadre'];
                        // Obtener el ID de la persona recién insertada

                        // Insertar en la tabla Padremadrerepresentante
                        $sql_padre = "INSERT INTO padremadrerepresentante (Id_Padre, Id_Persona, DireccionTrabajo) VALUES (?, ?, ?)";
                        $stmt_padre = $conexion->prepare($sql_padre);

                        if ($stmt_padre) {
                            $stmt_padre->bind_param("iii", $IdPadre, $nextIdPersona, $direccion_trabajo);

                            if ($stmt_padre->execute()) {
                                header('location:../Lista_Padres.php?success=1');
                            } else {
                                echo "Error al insertar en padremadrerepresentante: " . $stmt_padre->error;
                            }

                            $stmt_padre->close();
                        } 
                        else 
                        {
                            echo "Error en la preparación de la consulta para padremadrerepresentante: " . $conexion->error;
                        }
                    } 
                    else 
                    {
                        echo "Error al insertar en persona: " . $stmt_persona->error;
                    }

                    $stmt_persona->close();
                } 
                else 
                {
                    echo "Error en la preparación de la consulta para persona: " . $conexion->error;
                }
                
            }
        } 
        
    } 
    else 
    {
        echo '<div class="alert alert-warning">Algunos campos están vacíos</div>';
    }
}
?>

<script>
    window.history.replaceState(null, null, window.location.pathname);
</script>