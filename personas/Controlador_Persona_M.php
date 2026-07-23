<?php
function NumOP($Obt,)
{
    if (!empty($Obt)) {
        if (!(preg_match('/[0-9]/', $Obt)) || preg_match('/[#$%^&*()+=\-\[\]\';,.\/{}|":<>?~\\\\]/', $Obt)) {

            echo '<div class="alert alert-danger">El Tlf 2 no puede contener letras ni caracteres</div>';
            return true;
        } elseif ((strlen($Obt) < 11) || (strlen($Obt) > 11)) {
            if (strlen($Obt) < 11) {
                echo '<div class="alert alert-danger">El Tlf 2 es muy corto</div>';
                return true;
            } elseif (strlen($Obt) > 11) {
                echo '<div class="alert alert-danger">El Tlf 2 es muy largo</div>';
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
function VC($Cor)
{
    include "../conexion/conexion.php";
    $sql = $conexion->query("SELECT * FROM persona WHERE CorreoElectronico = '$Cor'");
    $sql2 = $conexion->query("SELECT * FROM profesor WHERE CorreoElectronico2 = '$Cor'");

    if ($sql->num_rows > 0) {
        echo '<div class="alert alert-danger">El correo electrónico ya se encuentra registrado</div>';
        return true;
    } elseif ($sql2->num_rows > 0) {
        echo '<div class="alert alert-danger">El correo electrónico ya se encuentra registrado</div>';
        return true;
    } else {
        return false;
    }
}
?>


<?php
if (!empty($_POST["btnModificar"])) {
    if (!empty($_POST["NombrePersona"]) && !empty($_POST["ApellidoPersona"]) && !empty($_POST["CedulaPersona"]) && !empty($_POST["Select_Ciudad_Vive"])) {

        //Variable de control
        $Paso = true;


        $nombre = $_POST["NombrePersona"];
        $apellido = $_POST["ApellidoPersona"];
        $cedula = $_POST['CedulaPersona'];
        $telefono1 = $_POST['TelefonoPersona1'];
        $telefono2 = $_POST['TelefonoPersona2'];
        $correo = $_POST['CorreoPersona'];

        if (preg_match('/[0-9]/', $nombre) || preg_match('/[#$%^&*()+=\-\[\]\';,.\/{}|":<>?~\\\\]/', $nombre)) {
            echo '<div class="alert alert-danger">El nombre no puede contener números ni caracteres especiales</div>';
            $Paso = false;
        }

        if (preg_match('/[0-9]/', $apellido) || preg_match('/[#$%^&*()+=\-\[\]\';,.\/{}|":<>?~\\\\]/', $apellido)) {
            echo '<div class="alert alert-danger">El apellido no puede contener números ni caracteres especiales</div>';
            $Paso = false;
        }

        //Verificar que la cedula, su primer digito no sea 0
        if (substr($cedula, 0, 1) == 0) {
            echo '<div class="alert alert-danger">La cedula no puede empezar por 0</div>';
            $_POST['CedulaPadre'] = '';
            $Paso = false;
        } elseif (!(preg_match('/[0-9]/', $cedula)) || preg_match('/[#$%^&*()+=\-\[\]\';,.\/{}|":<>?~\\\\]/', $cedula)) {
            echo '<div class="alert alert-danger">La cedula no puede contener letras ni caracteres</div>';
            $Paso = false;
        } elseif ((strlen($cedula) < 7) || (strlen($cedula) > 12)) {
            if (strlen($cedula) < 7) {
                echo '<div class="alert alert-danger">La cedula es muy corta</div>';
            } elseif (strlen($cedula) > 12) {
                echo '<div class="alert alert-danger">La cedula es muy larga</div>';
            }
            $Paso = false;
        }



        if (!(preg_match('/[0-9]/', $telefono1)) || preg_match('/[#$%^&*()+=\-\[\]\';,.\/{}|":<>?~\\\\]/', $telefono1)) {
            echo '<div class="alert alert-danger">El Tlf 1 no puede contener letras ni caracteres</div>';
            $Paso = false;
        } elseif ((strlen($telefono1) < 11) || (strlen($telefono1) > 11)) {
            if (strlen($telefono1) < 11) {
                echo '<div class="alert alert-danger">El número de Tlf 1 es muy corto</div>';
            } elseif (strlen($telefono1) > 11) {
                echo '<div class="alert alert-danger">El número de Tlf 1 es muy largo</div>';
            }
            $Paso = false;
        } elseif ($telefono1 == $telefono2) {
            echo '<div class="alert alert-danger">Los números de teléfono no pueden ser iguales</div>';
            $Paso = false;
        }

        if (NumOP($telefono2)) {
            $Paso = false;
        }

        if (!(filter_var($correo, FILTER_VALIDATE_EMAIL))) {
            echo '<div class="alert alert-danger">El correo electrónico no es válido</div>';
            $Paso = false;
        } elseif (strlen($correo) > 40) {
            echo '<div class="alert alert-danger">El correo electrónico es muy largo</div>';
            $Paso = false;
        } elseif (VC($correo)) {
            $Paso = false;
        }

        if ($Paso == true) {
            $id_persona = $_POST['IdPersona']; // Recibimos el ID del padre a modificar
            $estado_civil = $_POST['Sele_EstadoCivil'];
            $direccion_vive = $_POST['Select_Ciudad_Vive']; // ID de la ciudad donde vive

            $estatus = $_POST['estatus'];

            // Validar que la cédula no se repita (excepto la del registro actual)
            $validar = "SELECT * FROM persona WHERE cedula='$cedula' AND Id_Persona != $id_persona";
            $validando = $conexion->query($validar);

            if ($validando->num_rows > 0) {
                echo '<div class="alert alert-danger">La cédula ya se encuentra registrada</div>';
            } else {
                // Actualizar la tabla Persona
                $sql_persona = "UPDATE persona SET
                    Cedula = ?,
                    Nombre = ?,
                    Apellido = ?,
                    EstadoCivil = ?,
                    DireccionVive = ?,
                    Telefono1 = ?,
                    Telefono2 = ?,
                    CorreoElectronico = ?,
                    Status = ?
                    WHERE Id_Persona = ?"; // Subconsulta para el WHERE

                $stmt_persona = $conexion->prepare($sql_persona);

                if ($stmt_persona) {
                    $stmt_persona->bind_param("ssssissssi", $cedula, $nombre, $apellido, $estado_civil, $direccion_vive, $telefono1, $telefono2, $correo, $estatus, $id_persona);

                    if ($stmt_persona->execute()) {
                        header('location:../Consulta_Persona.php?success=2'); // Cambiamos el mensaje de éxito
                    } else {
                        echo "Error al actualizar en persona: " . $stmt_persona->error;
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