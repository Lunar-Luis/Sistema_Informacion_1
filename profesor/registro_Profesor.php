<?php
    function NumOP($Obt, $Men, $obt2, $obt3)
    {
        if (!empty($Obt)) 
        {
            if (!(preg_match('/[0-9]/', $Obt)) || preg_match('/[#$%^&*()+=\-\[\]\';,.\/{}|":<>?~\\\\]/', $Obt)) 
            {
                
                echo '<div class="alert alert-danger">'. $Men .' no puede contener letras ni caracteres</div>';
                return true;
                
            }
            elseif((strlen($Obt) < 11) || (strlen($Obt) > 11))
            {
                if(strlen($Obt) < 11)
                {
                    echo '<div class="alert alert-danger">' . $Men . ' es muy corto</div>';
                    return true;
                }
                elseif(strlen($Obt) > 11)
                {
                    echo '<div class="alert alert-danger">'. $Men . ' es muy largo</div>';
                    return true;
                }
            }
            elseif($Obt == $obt2 || $Obt == $obt3)
            { 
                echo '<div class="alert alert-danger">'. $Men . ' no puede repetirse</div>';
                return true;
                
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
    function VerC($mail)
    {
        if (!empty($mail)) 
        {
            if (!(filter_var($mail, FILTER_VALIDATE_EMAIL))) 
            {
                echo '<div class="alert alert-danger">El correo electr贸nico 2 no es v谩lido</div>';
                return true;
            }
            elseif(strlen($mail) > 40)
            {
                echo '<div class="alert alert-danger">El correo electr贸nico 2 es muy largo</div>';
                return true;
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
    function VC2($Cor, $Cod)
    {
        if(!empty($Cor))
        {
            $conexion = db();
            $st = $conexion->prepare("SELECT Id_Persona FROM persona WHERE CorreoElectronico = ? AND Id_Persona != ?");
            $st->bind_param('si', $Cor, $Cod);
            $st->execute(); $sql = $st->get_result(); $st->close();
            $st = $conexion->prepare("SELECT Id_Profesor FROM profesor WHERE CorreoElectronico2 = ? AND Id_Persona != ?");
            $st->bind_param('si', $Cor, $Cod);
            $st->execute(); $sql2 = $st->get_result(); $st->close();

            if ($sql->num_rows > 0)
            {
                echo '<div class="alert alert-danger">El correo electr贸nico 2 ya se encuentra registrado</div>';
                return true;
            }
            elseif($sql2->num_rows > 0) 
            {
                echo '<div class="alert alert-danger">El correo electr贸nico 2 ya se encuentra registrado</div>';
                return true;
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
    function VC($Cor, $IK)
    {
        include "../conexion/conexion.php";
        if($IK == 0)
       {
            
            $conexion = db();
            $st = $conexion->prepare("SELECT Id_Persona FROM persona WHERE CorreoElectronico = ?");
            $st->bind_param('s', $Cor); $st->execute(); $sql = $st->get_result(); $st->close();
            $st = $conexion->prepare("SELECT Id_Profesor FROM profesor WHERE CorreoElectronico2 = ?");
            $st->bind_param('s', $Cor); $st->execute(); $sql2 = $st->get_result(); $st->close();

            if ($sql->num_rows > 0)
            {
                echo '<div class="alert alert-danger">El correo electr贸nico ya se encuentra registrado</div>';
                return true;
            }
            elseif($sql2->num_rows > 0) 
            {
                echo '<div class="alert alert-danger">El correo electr贸nico 2 ya se encuentra registrado</div>';
                return true;
            }
            else
            {
                return false;
            }
       }
       elseif($IK == 1)
       {
            if(!empty($Cor))
            {
                $conexion = db();
                $st = $conexion->prepare("SELECT Id_Persona FROM persona WHERE CorreoElectronico = ?");
                $st->bind_param('s', $Cor); $st->execute(); $sql = $st->get_result(); $st->close();
                $st = $conexion->prepare("SELECT Id_Profesor FROM profesor WHERE CorreoElectronico2 = ?");
                $st->bind_param('s', $Cor); $st->execute(); $sql2 = $st->get_result(); $st->close();

                if ($sql->num_rows > 0)
                {
                    echo '<div class="alert alert-danger">El correo electr贸nico 2 ya se encuentra registrado</div>';
                    return true;
                }
                elseif($sql2->num_rows > 0) 
                {
                    echo '<div class="alert alert-danger">El correo electr贸nico 2 ya se encuentra registrado</div>';
                    return true;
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

        
    }
?>


<?php
    function ObtenerID($ced)
    {
        $conexion = db();
        $st = $conexion->prepare("SELECT Id_Persona FROM persona WHERE Cedula = ?");
        $st->bind_param('s', $ced);
        $st->execute();
        $Per = $st->get_result()->fetch_object();
        $st->close();
        return $Per->Id_Persona ?? null;
    }
?>


<?php
if (!empty($_POST["btnAgregar"])) 
{
    // Verificar que los campos obligatorios no est茅n vac铆os
    if (!empty($_POST["NombreProfesor"]) && !empty($_POST["ApellidoProfesor"]) && !empty($_POST["CedulaProfesor"]) && !empty($_POST["Select_Ciudad_Vive"]) && !empty($_POST["Select_Ciudad_Nacimiento"])) 
    {

        //Variables de control
        $Paso= true;
    
        
        //Variables a Validar
        $nombre = $_POST["NombreProfesor"];
        $apellido = $_POST["ApellidoProfesor"];
        $cedula = $_POST['CedulaProfesor'];
        $telefono1 = $_POST['TelefonoProfesor1'];
        $telefono2 = isset($_POST['TelefonoProfesor2']) && !empty($_POST['TelefonoProfesor2']) ? $_POST['TelefonoProfesor2'] : null; // Operador ternario
        $TlfResidencial=$_POST['TelefonoResidencial'];
        $Fnacimiento=$_POST['Fnacimiento'];
        $estado_civil = $_POST['Sele_EstadoCivil'];
        $direccion_vive = $_POST['Select_Ciudad_Vive']; // ID de la ciudad donde vive
        $correo = $_POST['CorreoProfesor'];
        $correo2=$_POST['CorreoProfesor2'];

        $Sexo=$_POST['Sele_Sexo'];
        $cargo=$_POST['CargoActual'];
        $direccion_Nacimiento = $_POST['Select_Ciudad_Nacimiento']; // ID de la ciudad donde trabaja


        //Validaciones preliminares qu茅 si o si se van a hacer

        //Variables auxiliares
            //Mensajes de error
        $Mens= ["El Tlf 2","El Tlf Residencial"];
        
        //Aqu铆 obtenemos la fecha actual
        $fecha_actual = new DateTime();
        //Aqu铆 obtenemos la fecha de nacimiento
        $fecha_NAC = new DateTime($Fnacimiento);
        //Aqu铆 se calcula su diferencia
        $diferencia = $fecha_actual->diff($fecha_NAC);
        //Y en "edad" se almacena
        $edad = $diferencia->y;

        if (($edad < 18)||($edad >= 120)) 
        {
            if ($edad < 18) 
            {
                echo '<div class="alert alert-danger">La persona es menor de edad</div>';  
            }
            else
            {
                echo '<div class="alert alert-danger">馃拃馃拃馃拃馃拃馃拃馃拃馃拃馃拃馃拃馃拃馃拃馃拃馃拃馃拃馃拃馃拃馃拃馃拃馃拃馃拃</div>';     
            }
            
        }
        elseif(NumOP($TlfResidencial, $Mens, $telefono1, $telefono2))
        {
            $_POST['TelefonoResidencial'] = '';
            
        }
        else
        {
            //Antes de hacer cualquier cosa, verificar si la cedula ya existe
            $validar1 = "SELECT * FROM persona WHERE cedula='$cedula'";
            $validando1 = $conexion->query($validar1);
            
            if($validando1->num_rows > 0)
            {
                $IDP = ObtenerID($cedula);
                $validar2 = "SELECT * FROM profesor WHERE Id_Persona='$IDP'";
                $validando2 = $conexion->query($validar2);
                if($validando2->num_rows > 0)
                {
                    echo '<div class="alert alert-danger">La cedula ya se encuentra registrada</div>';
                }
                else
                {
                    //Validamos primero 
                    if(VC2($correo2, $IDP))
                    {
                        $_POST['TelefonoProfesor2'] = '';
                    }
                    else
                    {
                        $IdProfesor = $_POST['IdProfesor'];
                        // Obtener el ID de la persona reci茅n insertada

                        // Insertar en la tabla profesor
                        $sql_profesor = "INSERT INTO profesor (Id_Profesor, Id_Persona, Sexo, FechaNacimiento, LugarNacimiento, TelefonoResidencial, CorreoElectronico2	, CargoActual) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
                        $stmt_profesor = $conexion->prepare($sql_profesor);

                        if ($stmt_profesor) 
                        {
                            $stmt_profesor->bind_param("iississs", $IdProfesor, $IDP, $Sexo, $Fnacimiento, $direccion_Nacimiento, $TlfResidencial, $correo2,  $cargo);

                            if ($stmt_profesor->execute()) 
                            {
                                header('location:../Lista_Profesor.php?success=1');
                            } 
                            else 
                            {
                                echo "Error al insertar en profesor: " . $stmt_profesor->error;
                            }

                            $stmt_profesor->close();
                        } 
                        else 
                        {
                            echo "Error en la preparaci贸n de la consulta para profesor: " . $conexion->error;
                        } 
                    }
                    
                }
            }
            else
            {
                


                //Zona de Comprobaciones 
                if (preg_match('/[0-9]/', $nombre) || preg_match('/[#$%^&*()+=\-\[\]\';,.\/{}|":<>?~\\\\]/', $nombre)) 
                {
                    echo '<div class="alert alert-danger">El nombre no puede contener n煤meros ni caracteres especiales</div>';
                    $_POST['NombreProfesor'] = '';
                    $Paso= false;
                } 
                    
                if (preg_match('/[0-9]/', $apellido) || preg_match('/[#$%^&*()+=\-\[\]\';,.\/{}|":<>?~\\\\]/', $apellido)) 
                {
                    echo '<div class="alert alert-danger">El apellido no puede contener n煤meros ni caracteres especiales</div>';
                    $_POST['ApellidoProfesor'] = '';
                    $Paso= false;
                } 
                    
                    //Verificar que la cedula, su primer digito no sea 0
                if(substr($cedula, 0, 1) == 0)
                {
                    echo '<div class="alert alert-danger">La cedula no puede empezar por 0</div>';
                    $_POST['CedulaProfesor'] = '';
                    $Paso= false;
                }
                elseif (!(preg_match('/[0-9]/', $cedula)) || preg_match('/[#$%^&*()+=\-\[\]\';,.\/{}|":<>?~\\\\]/', $cedula)) 
                {
                    echo '<div class="alert alert-danger">La cedula no puede contener letras ni caracteres, ni empezar por 0</div>';
                    $_POST['CedulaProfesor'] = '';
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
                    $_POST['CedulaProfesor'] = '';
                    $Paso= false;
                }
                    
                if (!(preg_match('/[0-9]/', $telefono1)) || preg_match('/[#$%^&*()+=\-\[\]\';,.\/{}|":<>?~\\\\]/', $telefono1)) 
                {
                    echo '<div class="alert alert-danger">El n煤mero de Tlf 1 no puede contener letras ni caracteres</div>';
                    $_POST['TelefonoProfesor1'] = '';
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
                    $_POST['TelefonoProfesor1'] = '';
                    $Paso= false;
                }
                elseif($telefono1 == $telefono2 ||$telefono1 == $TlfResidencial)
                {
                    echo '<div class="alert alert-danger">El Tlf 1 no puede repetirse</div>';
                    $_POST['TelefonoPadre2'] = '';
                    $_POST['TelefonoResidencial'];
                    $Paso= false;
                }
                    
                if (NumOP($telefono2, $Mens[0],$telefono1, $TlfResidencial)) 
                {
                    $_POST['TelefonoProfesor2'] = '';
                    $Paso= false;
                }
                

                if (!(filter_var($correo, FILTER_VALIDATE_EMAIL))) 
                {
                    echo '<div class="alert alert-danger">El correo electr贸nico no es v谩lido</div>';
                    $_POST['CorreoProfesor'] = '';
                    $Paso= false;
                }
                elseif(strlen($correo) > 40)
                {
                    echo '<div class="alert alert-danger">El correo electr贸nico es muy largo</div>';
                    $_POST['CorreoProfesor'] = '';
                    $Paso= false;
                }
                elseif(VC($correo,0))
                {
                    $_POST['CorreoProfesor'] = '';
                    $Paso= false;
                }
                elseif($correo == $correo2)
                {
                    echo ('<div class="alert alert-danger">Los correos no pueden ser iguales</div>');
                    $_POST['CorreoProfesor2'] = '';
                    $Paso= false;
                }
                

                if (VerC($correo2,1)) 
                {
                    $_POST['CorreoProfesor2'] = '';
                    $Paso= false;
                } 


                if($Paso == true)
                {
                        //Transformar el nombre y el apellido a minusculas y poner en mayuscula la primera letra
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

                        $sql_persona = "INSERT INTO persona (Id_Persona, Cedula, Nombre, Apellido, EstadoCivil, DireccionVive, Telefono1, Telefono2, CorreoElectronico) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
                        $stmt_persona = $conexion->prepare($sql_persona);

                        if ($stmt_persona) 
                        {
                            $stmt_persona->bind_param("issssisss", $nextIdPersona, $cedula, $nombre, $apellido, $estado_civil, $direccion_vive, $telefono1, $telefono2, $correo,);

                            if ($stmt_persona->execute()) {

                                $IdProfesor = $_POST['IdProfesor'];
                                // Obtener el ID de la persona reci茅n insertada

                                // Insertar en la tabla profesor
                                $sql_profesor = "INSERT INTO profesor (Id_Profesor, Id_Persona, Sexo, FechaNacimiento, LugarNacimiento, TelefonoResidencial, CorreoElectronico2	, CargoActual) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
                                $stmt_profesor = $conexion->prepare($sql_profesor);

                                if ($stmt_profesor) 
                                {
                                    $stmt_profesor->bind_param("iississs", $IdProfesor, $nextIdPersona, $Sexo, $Fnacimiento, $direccion_Nacimiento, $TlfResidencial, $correo2,  $cargo);

                                    if ($stmt_profesor->execute()) 
                                    {
                                        header('location:../Lista_Profesor.php?success=1');
                                    } 
                                    else 
                                    {
                                        echo "Error al insertar en profesor: " . $stmt_profesor->error;
                                    }

                                    $stmt_profesor->close();
                                } 
                                else 
                                {
                                    echo "Error en la preparaci贸n de la consulta para profesor: " . $conexion->error;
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
                            echo "Error en la preparaci贸n de la consulta para persona: " . $conexion->error;
                        }
                    
                }
            }
        }

        


        
        
        
    } 
    else 
    {
        echo '<div class="alert alert-warning">Algunos campos est谩n vac铆os</div>';
    }
}
?>

<script>
    window.history.replaceState(null, null, window.location.pathname);
</script>