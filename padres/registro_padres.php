<?php
/**
 * Alta de padre/madre/representante. Requiere $conexion.
 * Si la cédula ya existe como persona, solo la asocia como representante;
 * si no existe, crea la persona y luego el representante. Consultas preparadas.
 */
require_once __DIR__ . '/../includes/persona_helpers.php';

if (!empty($_POST["btnAgregar"])) {
    if (!empty($_POST["NombrePadre"]) && !empty($_POST["ApellidoPadre"]) && !empty($_POST["CedulaPadre"])
        && !empty($_POST["Select_Ciudad_Vive"]) && !empty($_POST["Select_Ciudad_Trabaja"])) {

        $nombre    = trim($_POST["NombrePadre"]);
        $apellido  = trim($_POST["ApellidoPadre"]);
        $cedula    = trim($_POST['CedulaPadre']);
        $telefono1 = trim($_POST['TelefonoPadre1'] ?? '');
        $telefono2 = !empty($_POST['TelefonoPadre2']) ? trim($_POST['TelefonoPadre2']) : null;
        $correo    = trim($_POST['CorreoPadre'] ?? '');
        $estado_civil      = $_POST['Sele_EstadoCivil'];
        $direccion_vive    = (int) $_POST['Select_Ciudad_Vive'];
        $estatus           = $_POST['estatus'];
        $direccion_trabajo = (int) $_POST['Select_Ciudad_Trabaja'];

        $idExistente = idPersonaPorCedula($conexion, $cedula);

        if ($idExistente !== null) {
            // La persona ya existe: verificar que no sea ya representante.
            $stmt = $conexion->prepare("SELECT Id_Padre FROM padremadrerepresentante WHERE Id_Persona = ?");
            $stmt->bind_param('i', $idExistente);
            $stmt->execute();
            $yaEs = $stmt->get_result()->num_rows > 0;
            $stmt->close();

            if ($yaEs) {
                echo '<div class="alert alert-danger">La cédula ya se encuentra registrada como representante</div>';
            } else {
                $stmt = $conexion->prepare("INSERT INTO padremadrerepresentante (Id_Persona, DireccionTrabajo) VALUES (?, ?)");
                $stmt->bind_param('ii', $idExistente, $direccion_trabajo);
                if ($stmt->execute()) {
                    $stmt->close();
                    redirect('Lista_Padres.php?success=1');
                }
                echo '<div class="alert alert-danger">Error al registrar el representante</div>';
                $stmt->close();
            }
        } else {
            // Persona nueva: validar y crear.
            $errores = validarPersona(compact('nombre', 'apellido', 'cedula', 'telefono1', 'telefono2', 'correo'));
            if (!$errores && correoRegistrado($conexion, $correo)) {
                $errores[] = 'El correo electrónico ya se encuentra registrado';
            }

            if ($errores) {
                mostrarErrores($errores);
            } else {
                $nombre   = ucfirst(strtolower($nombre));
                $apellido = ucfirst(strtolower($apellido));

                $stmt = $conexion->prepare("INSERT INTO persona (Cedula, Nombre, Apellido, EstadoCivil, DireccionVive, Telefono1, Telefono2, CorreoElectronico, Status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
                $stmt->bind_param('ssssissss', $cedula, $nombre, $apellido, $estado_civil, $direccion_vive, $telefono1, $telefono2, $correo, $estatus);
                if ($stmt->execute()) {
                    $nuevoId = $conexion->insert_id;
                    $stmt->close();

                    $stmt = $conexion->prepare("INSERT INTO padremadrerepresentante (Id_Persona, DireccionTrabajo) VALUES (?, ?)");
                    $stmt->bind_param('ii', $nuevoId, $direccion_trabajo);
                    if ($stmt->execute()) {
                        $stmt->close();
                        redirect('Lista_Padres.php?success=1');
                    }
                    echo '<div class="alert alert-danger">Error al registrar el representante</div>';
                    $stmt->close();
                } else {
                    echo '<div class="alert alert-danger">Error al registrar la persona</div>';
                    $stmt->close();
                }
            }
        }
    } else {
        echo '<div class="alert alert-warning">Algunos campos están vacíos</div>';
    }
}
