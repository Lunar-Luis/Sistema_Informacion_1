<?php
    function NumOP($Obt, $obt2, $obt3)
    {
        if (!empty($Obt)) 
        {
            if (!(preg_match('/[0-9]/', $Obt)) || preg_match('/[#$%^&*()+=\-\[\]\';,.\/{}|":<>?~\\\\]/', $Obt)) 
            {
                
                echo '<div class="alert alert-danger"> El Tlf Residencial no puede contener letras ni caracteres</div>';
                return true;
                
            }
            elseif((strlen($Obt) < 11) || (strlen($Obt) > 11))
            {
                if(strlen($Obt) < 11)
                {
                    echo '<div class="alert alert-danger">El Tlf Residencial es muy corto</div>';
                    return true;
                }
                elseif(strlen($Obt) > 11)
                {
                    echo '<div class="alert alert-danger">El Tlf Residencial es muy largo</div>';
                    return true;
                }
            }
            elseif($Obt == $obt2 || $Obt == $obt3)
            { 
                echo '<div class="alert alert-danger">El Tlf Residencial no puede repetirse</div>';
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
    function VerC($mail, $mail2)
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
            elseif($mail == $mail2)
            {
                echo '<div class="alert alert-danger">El correo electr贸nico 2 no puede repetirse</div>';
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
if (!empty($_POST["btnModificar"])) {
    if (!empty($_POST["Select_Ciudad_Nacimiento"])) 
    {
        
        //Variable de control
        $control = true;



        $TlfResidencial=$_POST['TelefonoResidencial'];
        $Fnacimiento=$_POST['Fnacimiento'];
        $correo2=$_POST['CorreoProfesor2'];
        $id_profesor = $_POST['IdProfesor']; // Recibimos el ID del padre a modificar
        $Sexo=$_POST['Sele_Sexo'];
        $cargo=$_POST['CargoActual'];
        $direccion_Nacimiento = $_POST['Select_Ciudad_Nacimiento']; // ID de la ciudad donde trabaja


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
                $control = false;
            }
            else
            {
                echo '<div class="alert alert-danger">馃拃馃拃馃拃馃拃馃拃馃拃馃拃馃拃馃拃馃拃馃拃馃拃馃拃馃拃馃拃馃拃馃拃馃拃馃拃馃拃</div>';
                $control = false;     
            }
            
        }

        if(NumOP($TlfResidencial, $_POST['TelefonoProfesor1'], $_POST['TelefonoProfesor2']))
        {
            $control = false;
        }

        if(VerC($correo2, $_POST['CorreoProfesor']))
        {
            $control = false;
        }
        elseif(VC2($correo2,(ObtenerID($_POST['CedulaProfesor']))))
        {
            $control = false;
        }

        if($control == true)
        {
            // Actualizar la tabla Profesor
            $sql_profesor = "UPDATE profesor SET
            Sexo = ?,
            FechaNacimiento = ?,
            LugarNacimiento = ?,
            TelefonoResidencial = ?,
            CorreoElectronico2 = ?,
            CargoActual = ?
            WHERE Id_Profesor = ?";
        
            $stmt_profesor = $conexion->prepare($sql_profesor);
            if ($stmt_profesor) 
            {
                $stmt_profesor->bind_param("ssisssi", $Sexo, $Fnacimiento, $direccion_Nacimiento, $TlfResidencial, $correo2, $cargo, $id_profesor);
        
                if ($stmt_profesor->execute()) 
                {
                    header('location:../Lista_Profesor.php?success=2'); // Cambiamos el mensaje de 茅xito
                } 
                else 
                {
                    echo "Error al actualizar en profesor: " . $stmt_profesor->error;
                }
        
                $stmt_profesor->close();
        
            }
            else 
            {
                echo "Error en la preparaci贸n de la consulta para profesor: " . $conexion->error;
            }
        }

    } 
    else 
    {
        echo '<div class="alert alert-warning">Algunos campos est谩n vac铆os</div>';
    }
}
?>