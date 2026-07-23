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
function party($Par, $idEstudiante = 0)
{
    $conexion = db();
    $stmt = $conexion->prepare("SELECT Id_Estudiante FROM estudiante WHERE NoPartidaNacimiento = ? AND Id_Estudiante != ?");
    $stmt->bind_param('si', $Par, $idEstudiante);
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
if (!empty($_POST["btnModificar"])) {
    // Verificar que los campos obligatorios no estén vacíos
    if (!empty($_POST["Select_Ciudad_Nacimiento"])) {

        //Variable de Control
        $paso = true;

        //Variables a validar
        $TlfEmergencia = $_POST['TelefonoEmergencia'];
        $Fnacimiento = $_POST['Fnacimiento'];
        $PartidaNacimiento = $_POST['PartidaNacimiento'];
        $Estatura = $_POST['Estatura'];
        $Peso = $_POST['Peso'];
        $TallaCamisa = $_POST['TallaCamisa'];
        $TallaCalzado = $_POST['TallaCalzado'];
        $TallaPantalon = $_POST['TallaPantalon'];
        $AlergicoMedicamento = $_POST['AlergicoMedicamento'];
        $AlergicoComida = $_POST['AlergicoComida'];
        $Enfermedad = $_POST['Enfermedades'];



        //Variables que no se validan
        $Vivecon = $_POST['Sele_con_quien_vive'];
        $Sexo = $_POST['Sele_Sexo'];
        $direccion_Nacimiento = $_POST['Select_Ciudad_Nacimiento']; // ID de la ciudad donde trabaja


        //Aquí obtenemos la fecha actual
        $fecha_actual = new DateTime();
        //Aquí obtenemos la fecha de nacimiento
        $fecha_NAC = new DateTime($Fnacimiento);
        //Aquí se calcula su diferencia
        $diferencia = $fecha_actual->diff($fecha_NAC);
        //Y en "edad" se almacena
        $edad = $diferencia->y;




        if (NumOP($TlfEmergencia, $_POST['Telefonoestudiantil'])) {
            $paso = false;
            $_POST['TelefonoEmergencia'] = '';
        }

        if (!(preg_match('/[0-9]/', $PartidaNacimiento)) || preg_match('/[#$%^&*()+=\-\[\]\';,.\/{}|":<>?~\\\\]/', $PartidaNacimiento)) {
            echo '<div class="alert alert-danger">La partida de nacimiento no puede contener letras ni caracteres</div>';
            $_POST['PartidaNacimiento'] = '';
            $paso = false;
        } elseif (party($PartidaNacimiento, (int) ($_POST['IdEstudiante'] ?? 0))) {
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
            $IdEstudiante = $_POST['IdEstudiante'];

            $sql_Estudiante = "UPDATE estudiante SET
                        NoPartidaNacimiento = ?, 
                        FechaNacimiento = ?, 
                        Sexo = ?, 
                        LugarNacimiento = ?, 
                        TelefonoEmergencia = ?, 
                        AlergicoMedicamento = ?, 
                        AlergicoComida = ?, 
                        Enfermedades = ?, 
                        ConQuienVive = ?, 
                        Estatura = ?, 
                        Peso = ?, 
                        TallaCamisa = ?, 
                        TallaCalzado = ?, 
                        TallaPantalon = ?
                    WHERE Id_Estudiante = ?";

            $stmt_Estudiante = $conexion->prepare($sql_Estudiante);

            if ($stmt_Estudiante) {
                $stmt_Estudiante->bind_param("sssissssisssssi", $PartidaNacimiento, $Fnacimiento, $Sexo, $direccion_Nacimiento, $TlfEmergencia, $AlergicoMedicamento, $AlergicoComida, $Enfermedad, $Vivecon, $Estatura, $Peso, $TallaCamisa, $TallaCalzado, $TallaPantalon, $IdEstudiante);
                if ($stmt_Estudiante->execute()) {
                    header('location:../Lista_Estudiante.php?success=2'); // Cambiamos el mensaje de éxito
                } else {
                    echo "Error al actualizar en Estudiante: " . $stmt_Estudiante->error;
                }

                $stmt_Estudiante->close();
            } else {

                echo "Error en la preparación de la consulta para Estudiante: " . $conexion->error;
            }
        }
    } else {
        echo '<div class="alert alert-warning">Algunos campos están vacíos</div>';
    }
}
?>

