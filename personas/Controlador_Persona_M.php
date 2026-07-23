<?php
/** Controlador de modificación de persona. Requiere $conexion. Consultas preparadas. */

/** Valida el teléfono 2 (opcional): solo dígitos y 11 de longitud. */
function NumOP(string $Obt): bool
{
    if (empty($Obt)) {
        return false;
    }
    if (!preg_match('/^[0-9]+$/', $Obt)) {
        echo '<div class="alert alert-danger">El Tlf 2 no puede contener letras ni caracteres</div>';
        return true;
    }
    if (strlen($Obt) < 11) {
        echo '<div class="alert alert-danger">El Tlf 2 es muy corto</div>';
        return true;
    }
    if (strlen($Obt) > 11) {
        echo '<div class="alert alert-danger">El Tlf 2 es muy largo</div>';
        return true;
    }
    return false;
}

/** ¿El correo ya existe en persona o profesor (excluyendo la persona actual)? */
function VC(mysqli $conexion, string $Cor, int $excludeId = 0): bool
{
    $stmt = $conexion->prepare("SELECT Id_Persona FROM persona WHERE CorreoElectronico = ? AND Id_Persona != ?");
    $stmt->bind_param('si', $Cor, $excludeId);
    $stmt->execute();
    $enPersona = $stmt->get_result()->num_rows > 0;
    $stmt->close();

    $stmt = $conexion->prepare("SELECT Id_Profesor FROM profesor WHERE CorreoElectronico2 = ?");
    $stmt->bind_param('s', $Cor);
    $stmt->execute();
    $enProfesor = $stmt->get_result()->num_rows > 0;
    $stmt->close();

    if ($enPersona || $enProfesor) {
        echo '<div class="alert alert-danger">El correo electrónico ya se encuentra registrado</div>';
        return true;
    }
    return false;
}

if (!empty($_POST["btnModificar"])) {
    if (!empty($_POST["NombrePersona"]) && !empty($_POST["ApellidoPersona"]) && !empty($_POST["CedulaPersona"]) && !empty($_POST["Select_Ciudad_Vive"])) {
        $Paso      = true;
        $nombre    = trim($_POST["NombrePersona"]);
        $apellido  = trim($_POST["ApellidoPersona"]);
        $cedula    = trim($_POST['CedulaPersona']);
        $telefono1 = trim($_POST['TelefonoPersona1'] ?? '');
        $telefono2 = trim($_POST['TelefonoPersona2'] ?? '');
        $correo    = trim($_POST['CorreoPersona'] ?? '');
        $id_persona = (int) $_POST['IdPersona'];

        if (preg_match('/[0-9]/', $nombre) || preg_match('/[#$%^&*()+=\-\[\]\';,.\/{}|":<>?~\\\\]/', $nombre)) {
            echo '<div class="alert alert-danger">El nombre no puede contener números ni caracteres especiales</div>';
            $Paso = false;
        }
        if (preg_match('/[0-9]/', $apellido) || preg_match('/[#$%^&*()+=\-\[\]\';,.\/{}|":<>?~\\\\]/', $apellido)) {
            echo '<div class="alert alert-danger">El apellido no puede contener números ni caracteres especiales</div>';
            $Paso = false;
        }

        if (substr($cedula, 0, 1) == 0) {
            echo '<div class="alert alert-danger">La cédula no puede empezar por 0</div>';
            $Paso = false;
        } elseif (!preg_match('/^[0-9]+$/', $cedula)) {
            echo '<div class="alert alert-danger">La cédula no puede contener letras ni caracteres</div>';
            $Paso = false;
        } elseif (strlen($cedula) < 7 || strlen($cedula) > 12) {
            echo '<div class="alert alert-danger">La cédula tiene una longitud inválida (7 a 12 dígitos)</div>';
            $Paso = false;
        }

        if (!preg_match('/^[0-9]+$/', $telefono1)) {
            echo '<div class="alert alert-danger">El Tlf 1 no puede contener letras ni caracteres</div>';
            $Paso = false;
        } elseif (strlen($telefono1) != 11) {
            echo '<div class="alert alert-danger">El número de Tlf 1 debe tener 11 dígitos</div>';
            $Paso = false;
        } elseif ($telefono1 === $telefono2) {
            echo '<div class="alert alert-danger">Los números de teléfono no pueden ser iguales</div>';
            $Paso = false;
        }

        if (NumOP($telefono2)) {
            $Paso = false;
        }

        if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
            echo '<div class="alert alert-danger">El correo electrónico no es válido</div>';
            $Paso = false;
        } elseif (strlen($correo) > 40) {
            echo '<div class="alert alert-danger">El correo electrónico es muy largo</div>';
            $Paso = false;
        } elseif (VC($conexion, $correo, $id_persona)) {
            $Paso = false;
        }

        if ($Paso) {
            $estado_civil   = $_POST['Sele_EstadoCivil'];
            $direccion_vive = (int) $_POST['Select_Ciudad_Vive'];
            $estatus        = $_POST['estatus'];

            // Cédula no repetida (excepto el propio registro).
            $stmt = $conexion->prepare("SELECT Id_Persona FROM persona WHERE Cedula = ? AND Id_Persona != ?");
            $stmt->bind_param('si', $cedula, $id_persona);
            $stmt->execute();
            $duplicada = $stmt->get_result()->num_rows > 0;
            $stmt->close();

            if ($duplicada) {
                echo '<div class="alert alert-danger">La cédula ya se encuentra registrada</div>';
            } else {
                $stmt = $conexion->prepare("UPDATE persona SET Cedula = ?, Nombre = ?, Apellido = ?, EstadoCivil = ?, DireccionVive = ?, Telefono1 = ?, Telefono2 = ?, CorreoElectronico = ?, Status = ? WHERE Id_Persona = ?");
                $stmt->bind_param("ssssissssi", $cedula, $nombre, $apellido, $estado_civil, $direccion_vive, $telefono1, $telefono2, $correo, $estatus, $id_persona);
                if ($stmt->execute()) {
                    $stmt->close();
                    redirect('Consulta_Persona.php?success=2');
                }
                echo '<div class="alert alert-danger">Error al actualizar en persona.</div>';
                $stmt->close();
            }
        }
    } else {
        echo '<div class="alert alert-warning">Algunos campos están vacíos</div>';
    }
}
