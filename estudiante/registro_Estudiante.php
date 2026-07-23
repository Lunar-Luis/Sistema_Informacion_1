<?php
function generarCedulaEstudiantil($cedula, $Fnacimiento)
{
    // Extraer los dos últimos dígitos del año de nacimiento
    $anioNacimiento = date('y', strtotime($Fnacimiento));

    // Asegurarse de que la cédula de la madre tenga 8 dígitos
    if (strlen($cedula) < 8) {
        $cedulaMadre = str_pad($cedula, 8, '0', STR_PAD_LEFT);
    }

    // Construir la cédula estudiantil
    $cedulaEstudiantil = 'V1' . $anioNacimiento . $cedula;

    return $cedulaEstudiantil;
}
?>

<?php
function NumOP($Obt, $obt2)
{
    if (!empty($Obt)) {
        if (!(preg_match('/[0-9]/', $Obt)) || preg_match('/[#$%^&*()+=\-\[\]\';,.\/{}|":<>?~\\\\]/', $Obt)) {

            echo '<div class="alert alert-danger">El tlf de emergencia no puede contener letras ni caracteres</div>';
            return true;
        } elseif ((strlen($Obt) < 11) || (strlen($Obt) > 11)) {
            if (strlen($Obt) < 11) {
                echo '<div class="alert alert-danger">El tlf de emergencia es muy corto</div>';
                return true;
            } elseif (strlen($Obt) > 11) {
                echo '<div class="alert alert-danger">El tlf de emergencia es muy largo</div>';
                return true;
            }
        } else {
            return false;
        }
    } else {
        return false;
    }
}
?>

<?php
function Alergicos1($Ale)
{
    if (!empty($Ale)) {
        if (preg_match('/[#$%^&*()+=\-\[\]\';\/{}|":<>?~\\\\]/', $Ale)) {
            echo '<div class="alert alert-danger">El medicamento contener caracteres</div>';
            return true;
        } elseif (strlen($Ale) > 30) {
            echo '<div class="alert alert-danger">El medicamento es muy largo</div>';
            return true;
        } else {
            return false;
        }
    } else {
        return false;
    }
} 
?>

<?php
function Alergicos2($Ale)
{
    if (!empty($Ale)) {
        if (preg_match('/[#$%^&*()+=\-\[\]\'.,;\/{}|":<>?~\\\\]/', $Ale)) {
            echo '<div class="alert alert-danger">La comida no puede contener caracteres</div>';
            return true;
        } elseif (strlen($Ale) > 30) {
            echo '<div class="alert alert-danger">La comida es muy larga</div>';
            return true;
        } else {
            return false;
        }
    } else {
        return false;
    }
}
?>

<?php
function party($Par)
{
    $conexion = db();
    $stmt = $conexion->prepare("SELECT Id_Estudiante FROM estudiante WHERE NoPartidaNacimiento = ?");
    $stmt->bind_param('s', $Par);
    $stmt->execute();
    $existe = $stmt->get_result()->num_rows > 0;
    $stmt->close();

    if ($existe) {
        echo '<div class="alert alert-danger">La partida de nacimiento ya está registrada</div>';
        return true;
    }
    return false;
}
?>



<?php
if (!empty($_POST["btnAgregar"])) {
    // Verificar que los campos obligatorios no estén vacíos
    if (!empty($_POST["NombreEstudiante"]) && !empty($_POST["ApellidoEstudiante"]) && !empty($_POST["CedulaEstudiante"]) && !empty($_POST["Select_Ciudad_Vive"]) && !empty($_POST["Select_Ciudad_Nacimiento"]) && !empty($_POST["Sele_con_quien_vive"])) {


        //Variable de Control
        $paso = true;

        //Variables a validar
        $nombre = $_POST["NombreEstudiante"];
        $apellido = $_POST["ApellidoEstudiante"];
        $cedula = $_POST['CedulaEstudiante'];
        $telefono1 = $_POST['Telefonoestudiantil'];
        $TlfEmergencia = $_POST['TelefonoEmergencia'];
        $Fnacimiento = $_POST['Fnacimiento'];
        $PartidaNacimiento = $_POST['PartidaNacimiento'];
        $correo = $_POST['CorreoEstudiante'];
        $Estatura = $_POST['Estatura'];
        $Peso = $_POST['Peso'];
        $TallaCamisa = $_POST['TallaCamisa'];
        $TallaCalzado = $_POST['TallaCalzado'];
        $TallaPantalon = $_POST['TallaPantalon'];
        $AlergicoMedicamento = $_POST['AlergicoMedicamento'];
        $AlergicoComida = $_POST['AlergicoComida'];
        $Enfermedad = $_POST['Enfermedades'];

        $Vivecon = $_POST['Sele_con_quien_vive'];

        //Variables que no se validan
        $direccion_vive = $_POST['Select_Ciudad_Vive']; // ID de la ciudad donde vive
        $Sexo = $_POST['Sele_Sexo'];
        $estatus = $_POST['estatus'];
        $direccion_Nacimiento = $_POST['Select_Ciudad_Nacimiento']; // ID de la ciudad donde trabaja


        //Aquí obtenemos la fecha actual
        $fecha_actual = new DateTime();
        //Aquí obtenemos la fecha de nacimiento
        $fecha_NAC = new DateTime($Fnacimiento);
        //Aquí se calcula su diferencia
        $diferencia = $fecha_actual->diff($fecha_NAC);
        //Y en "edad" se almacena
        $edad = $diferencia->y;

        //Mensajes de error

        if (preg_match('/[0-9]/', $nombre) || preg_match('/[#$%^&*()+=\-\[\]\';,.\/{}|":<>?~\\\\]/', $nombre)) {
            echo '<div class="alert alert-danger">El nombre no puede contener números ni caracteres especiales</div>';
            $_POST["NombreEstudiante"] = '';
            $paso = false;
        }

        if (preg_match('/[0-9]/', $apellido) || preg_match('/[#$%^&*()+=\-\[\]\';,.\/{}|":<>?~\\\\]/', $apellido)) {
            echo '<div class="alert alert-danger">El apellido no puede contener números ni caracteres especiales</div>';
            $_POST["ApellidoEstudiante"] = '';
            $paso = false;
        }



        if (substr($cedula, 0, 1) == 0) {
            echo '<div class="alert alert-danger">La cedula no puede empezar por 0</div>';
            $_POST['CedulaProfesor'] = '';
            $paso = false;
        }
        if (!(preg_match('/[0-9]/', $cedula)) || preg_match('/[#$%^&*()+=\-\[\]\';,.\/{}|":<>?~\\\\]/', $cedula)) {
            echo '<div class="alert alert-danger">La cedula no puede contener letras ni caracteres</div>';
            $_POST['CedulaEstudiante'] = '';
            $paso = false;
        } elseif ((strlen($cedula) < 7) || (strlen($cedula) > 9)) {
            if (strlen($cedula) < 7) {
                echo '<div class="alert alert-danger">La cedula es muy corta</div>';
            } elseif (strlen($cedula) > 8) {
                echo '<div class="alert alert-danger">La cedula es muy larga</div>';
            }
            $_POST['CedulaProfesor'] = '';
            $paso = false;
        }

        if (!(preg_match('/[0-9]/', $telefono1)) || preg_match('/[#$%^&*()+=\-\[\]\';,.\/{}|":<>?~\\\\]/', $telefono1)) {
            echo '<div class="alert alert-danger">El número de Tlf 1 no puede contener letras ni caracteres</div>';
            $_POST['Telefonoestudiantil'] = '';
            $paso = false;
        } elseif (strlen($telefono1) < 11 || strlen($telefono1) > 11) {
            if (strlen($telefono1) < 11) {
                echo '<div class="alert alert-danger">El número de Tlf 1 es muy corto</div>';
            } else {
                echo '<div class="alert alert-danger">El número de Tlf 1 es muy largo</div>';
            }
            $paso = false;
            $_POST['Telefonoestudiantil'] = '';
        }


        if (NumOP($TlfEmergencia, $telefono1)) {
            $paso = false;
            $_POST['TelefonoEmergencia'] = '';
        }

        if (!(preg_match('/[0-9]/', $PartidaNacimiento)) || preg_match('/[#$%^&*()+=\-\[\]\';,.\/{}|":<>?~\\\\]/', $PartidaNacimiento)) {
            echo '<div class="alert alert-danger">La partida de nacimiento no puede contener letras ni caracteres</div>';
            $_POST['PartidaNacimiento'] = '';
            $paso = false;
        } elseif (party($PartidaNacimiento)) {
            $_POST['PartidaNacimiento'] = '';
            $paso = false;
        }

        if (($edad < 4) || ($edad >= 15)) {
            if ($edad < 4) {
                echo '<div class="alert alert-danger">El niño es muy pequeño </div>';
            } else {
                echo '<div class="alert alert-danger">El niño es muy grande</div>';
            }
        }

        if (!(filter_var($correo, FILTER_VALIDATE_EMAIL))) {
            echo '<div class="alert alert-danger">El correo electrónico no es válido</div>';
            $_POST['CorreoEstudiante'] = '';
            $paso = false;
        } elseif (strlen($correo) > 40) {
            echo '<div class="alert alert-danger">El correo electrónico es muy largo</div>';
            $_POST['CorreoEstudiante'] = '';
            $paso = false;
        }

        if (substr($Estatura, 0, 1) == 0) {
            echo '<div class="alert alert-danger">La estatura no puede empezar por 0</div>';
            $_POST['Estatura'] = '';
            $paso = false;
        } elseif (!(preg_match('/[0-9]/', $Estatura)) || preg_match('/[#$%^&*()+=\-\[\]\';,.\/{}|":<>?~\\\\]/', $Estatura)) {
            echo '<div class="alert alert-danger">La estatura no puede contener letras ni caracteres</div>';
            $_POST['Estatura'] = '';
            $paso = false;
        } elseif (($Estatura < 40) || ($Estatura > 300)) {
            if ($Estatura < 40) {
                echo '<div class="alert alert-danger">Error en la estatura</div>';
            } elseif ($Estatura > 300) {
                echo '<div class="alert alert-danger">La estatura es demasiada</div>';
            }
            $_POST['Estatura'] = '';
            $paso = false;
        }


        if (substr($Peso, 0, 1) == 0) {
            echo '<div class="alert alert-danger">El Peso no puede empezar por 0</div>';
            $_POST['Peso'] = '';
            $paso = false;
        } elseif (!(preg_match('/[0-9]/', $Peso)) || preg_match('/[#$%^&*()+=\-\[\]\';,.\/{}|":<>?~\\\\]/', $Peso)) {
            echo '<div class="alert alert-danger">El Peso no puede contener letras ni caracteres</div>';
            $_POST['Peso'] = '';
            $paso = false;
        } elseif (($Peso > 200)) {
            echo '<div class="alert alert-danger">Error en el peso</div>';
            $_POST['Peso'] = '';
            $paso = false;
        }


        if (substr($TallaCamisa, 0, 1) == 0) {
            echo '<div class="alert alert-danger">La Talla de la Camisa no puede empezar por 0</div>';
            $_POST['TallaCamisa'] = '';
            $paso = false;
        } elseif (!(preg_match('/[0-9]/', $TallaCamisa)) || preg_match('/[#$%^&*()+=\-\[\]\';,.\/{}|":<>?~\\\\]/', $TallaCamisa)) {
            echo '<div class="alert alert-danger">La Talla de la Camisa no puede contener letras ni caracteres</div>';
            $_POST['TallaCamisa'] = '';
            $paso = false;
        } elseif (($TallaCamisa < 20) || ($TallaCamisa > 200)) {
            if ($TallaCamisa < 40) {
                echo '<div class="alert alert-danger">Error en la talla de la camisa</div>';
            } elseif ($TallaCamisa > 200) {
                echo '<div class="alert alert-danger">La Talla de la Camisa es demasiada</div>';
            }
            $_POST['TallaCamisa'] = '';
            $paso = false;
        }

        if (substr($TallaCalzado, 0, 1) == 0) {
            echo '<div class="alert alert-danger">La Talla del Calzado no puede empezar por 0</div>';
            $_POST['TallaCalzado'] = '';
            $paso = false;
        } elseif (!(preg_match('/[0-9]/', $TallaCalzado)) || preg_match('/[#$%^&*()+=\-\[\]\';,.\/{}|":<>?~\\\\]/', $TallaCalzado)) {
            echo '<div class="alert alert-danger">La Talla del Calzado no puede contener letras ni caracteres</div>';
            $_POST['TallaCalzado'] = '';
            $paso = false;
        } elseif (($TallaCalzado < 8) || ($TallaCalzado > 40)) {
            if ($TallaCalzado < 8) {
                echo '<div class="alert alert-danger">Error en la talla del Calzado</div>';
            } elseif ($TallaCalzado > 40) {
                echo '<div class="alert alert-danger">La Talla del Calzado es demasiada</div>';
            }
            $_POST['TallaCalzado'] = '';
            $paso = false;
        }

        if (substr($TallaPantalon, 0, 1) == 0) {
            echo '<div class="alert alert-danger">La Talla del Pantalon no puede empezar por 0</div>';
            $_POST['TallaPantalon'] = '';
            $paso = false;
        } elseif (!(preg_match('/[0-9]/', $TallaPantalon)) || preg_match('/[#$%^&*()+=\-\[\]\';,.\/{}|":<>?~\\\\]/', $TallaPantalon)) {
            echo '<div class="alert alert-danger">La Talla del Pantalon no puede contener letras ni caracteres</div>';
            $_POST['TallaPantalon'] = '';
            $paso = false;
        } elseif (($TallaPantalon < 21) || ($TallaPantalon > 100)) {
            if ($TallaPantalon < 21) {
                echo '<div class="alert alert-danger">Error en la talla del Pantalon</div>';
            } elseif ($TallaPantalon > 100) {
                echo '<div class="alert alert-danger">La Talla del Pantalon es demasiada</div>';
            }
            $_POST['TallaPantalon'] = '';
            $paso = false;
        }


        //validar que no haya más de 1 coma
        /*
        if (substr_count($AlergicoMedicamento, ',') > 1) 
        {
            echo '<div class="alert alert-danger">No puede haber más de una coma en alergico a la comida</div>';
            $_POST['AlergicoComida'] = '';
            $paso = false;
        }
        */
        if (Alergicos1($AlergicoMedicamento)) {
            $_POST['AlergicoMedicamento'] = '';
            $paso = false;
        }


        if (Alergicos2($AlergicoComida)) {
            $_POST['AlergicoComida'] = '';
            $paso = false;
        }


        if (preg_match('/[#$%^&*()+=\-\[\]\';,.\/{}|":<>?~\\\\]/', $Enfermedad)) {
            echo '<div class="alert alert-danger">La Enfermedad  no puede contener caracteres</div>';
            $_POST['Enfermedades'] = '';
            $paso = false;
        } elseif (strlen($Enfermedad) > 30) {

            echo '<div class="alert alert-danger">La Enfermedad es muy larga</div>';
            $_POST['Enfermedades'] = '';
            $paso = false;
        }


        if ($paso == true) {

            //Aquí buscamos si la cedula ya existe y no pertenece a un representante
            $stmt = $conexion->prepare("SELECT Id_Persona FROM persona WHERE Cedula = ? AND Id_Persona NOT IN (SELECT Id_Persona FROM padremadrerepresentante)");
            $stmt->bind_param('s', $cedula);
            $stmt->execute();
            $validando = $stmt->get_result();
            $stmt->close();

            if ($validando->num_rows > 0) {
                echo '<div class="alert alert-danger">La cedula ya existe y no pertenece a un representante </div>';
                $_POST['CedulaEstudiante'] = '';
            } else {
                $cedulaEstudiantil = generarCedulaEstudiantil($cedula, $Fnacimiento);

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

                $sql_persona = "INSERT INTO persona (Id_Persona, Cedula, Nombre, Apellido, DireccionVive, Telefono1, CorreoElectronico, Status) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
                $stmt_persona = $conexion->prepare($sql_persona);

                if ($stmt_persona) {
                    $stmt_persona->bind_param("isssisss", $nextIdPersona, $cedulaEstudiantil, $nombre, $apellido, $direccion_vive, $telefono1, $correo, $estatus);

                    if ($stmt_persona->execute()) {

                        $IdEstudiante = $_POST['IdEstudiante'];
                        // Obtener el ID de la persona recién insertada

                        // Insertar en la tabla estudiante
                        $sql_estudiante = "INSERT INTO estudiante (Id_Estudiante, Id_Persona, CedulaEstudiantil, NoPartidaNacimiento, FechaNacimiento, Sexo, LugarNacimiento, TelefonoEmergencia, AlergicoMedicamento, AlergicoComida, Enfermedades, ConQuienVive, Estatura, Peso, TallaCamisa, TallaCalzado, TallaPantalon) VALUES (?, ?, ?, ?, ?, ?, ?, ?,?,?,?,?,?,?,?,?,?)";
                        $stmt_estudiante = $conexion->prepare($sql_estudiante);

                        if ($stmt_estudiante) {
                            $stmt_estudiante->bind_param("iissssissssisssss", $IdEstudiante, $nextIdPersona, $cedulaEstudiantil, $PartidaNacimiento, $Fnacimiento, $Sexo, $direccion_Nacimiento, $TlfEmergencia, $AlergicoMedicamento,  $AlergicoComida, $Enfermedad, $Vivecon, $Estatura, $Peso, $TallaCamisa, $TallaCalzado, $TallaPantalon);

                            if ($stmt_estudiante->execute()) {
                                $stmt_estudiante->close();
                                redirect('Lista_Estudiante.php?success=1');
                            } else {
                                echo "Error al insertar en estudiante: " . $stmt_estudiante->error;
                            }

                            $stmt_estudiante->close();
                        } else {
                            echo "Error en la preparación de la consulta para estudiante: " . $conexion->error;
                        }
                    } else {
                        echo "Error al insertar en persona: " . $stmt_persona->error;
                    }

                    $stmt_persona->close();
                } else {
                    echo "Error en la preparación de la consulta para persona: " . $conexion->error;
                }
            }
        }
    } else {
        echo '<div class="alert alert-warning">Algunos campos están vacíos</div>';
    }
}
?>

<script>
    window.history.replaceState(null, null, window.location.pathname);
</script>