<?php
/**
 * Helpers compartidos para los módulos que gestionan personas
 * (padres, estudiantes, profesores). Todas las consultas son preparadas.
 */
require_once __DIR__ . '/../config/config.php';

/**
 * Valida un teléfono opcional (Tlf 2). Devuelve un mensaje de error o null.
 */
function validarTelefonoOpcional(?string $tlf): ?string
{
    if (empty($tlf)) {
        return null;
    }
    if (!preg_match('/^[0-9]+$/', $tlf)) {
        return 'El Tlf 2 no puede contener letras ni caracteres';
    }
    if (strlen($tlf) != 11) {
        return 'El Tlf 2 debe tener 11 dígitos';
    }
    return null;
}

/** ¿El correo ya está registrado en persona o profesor (excluyendo una persona)? */
function correoRegistrado(mysqli $conexion, string $correo, int $excludeId = 0): bool
{
    $stmt = $conexion->prepare("SELECT Id_Persona FROM persona WHERE CorreoElectronico = ? AND Id_Persona != ?");
    $stmt->bind_param('si', $correo, $excludeId);
    $stmt->execute();
    $enPersona = $stmt->get_result()->num_rows > 0;
    $stmt->close();

    $stmt = $conexion->prepare("SELECT Id_Profesor FROM profesor WHERE CorreoElectronico2 = ?");
    $stmt->bind_param('s', $correo);
    $stmt->execute();
    $enProfesor = $stmt->get_result()->num_rows > 0;
    $stmt->close();

    return $enPersona || $enProfesor;
}

/** Devuelve el Id_Persona a partir de una cédula, o null si no existe. */
function idPersonaPorCedula(mysqli $conexion, string $cedula): ?int
{
    $stmt = $conexion->prepare("SELECT Id_Persona FROM persona WHERE Cedula = ?");
    $stmt->bind_param('s', $cedula);
    $stmt->execute();
    $obj = $stmt->get_result()->fetch_object();
    $stmt->close();
    return $obj ? (int) $obj->Id_Persona : null;
}

/**
 * Valida los campos básicos de una persona. Devuelve un array de mensajes de
 * error (vacío si todo es válido).
 *
 * @param array $c ['nombre','apellido','cedula','telefono1','telefono2','correo']
 */
function validarPersona(array $c): array
{
    $errores = [];
    $nombre = $c['nombre'] ?? '';
    $apellido = $c['apellido'] ?? '';
    $cedula = $c['cedula'] ?? '';
    $telefono1 = $c['telefono1'] ?? '';
    $telefono2 = $c['telefono2'] ?? '';
    $correo = $c['correo'] ?? '';

    if (preg_match('/[0-9]/', $nombre) || preg_match('/[#$%^&*()+=\-\[\]\';,.\/{}|":<>?~\\\\]/', $nombre)) {
        $errores[] = 'El nombre no puede contener números ni caracteres especiales';
    }
    if (preg_match('/[0-9]/', $apellido) || preg_match('/[#$%^&*()+=\-\[\]\';,.\/{}|":<>?~\\\\]/', $apellido)) {
        $errores[] = 'El apellido no puede contener números ni caracteres especiales';
    }
    if (substr($cedula, 0, 1) === '0') {
        $errores[] = 'La cédula no puede empezar por 0';
    } elseif (!preg_match('/^[0-9]+$/', $cedula)) {
        $errores[] = 'La cédula solo puede contener números';
    } elseif (strlen($cedula) < 7 || strlen($cedula) > 8) {
        $errores[] = 'La cédula debe tener entre 7 y 8 dígitos';
    }
    if (!preg_match('/^[0-9]+$/', $telefono1)) {
        $errores[] = 'El Tlf 1 no puede contener letras ni caracteres';
    } elseif (strlen($telefono1) != 11) {
        $errores[] = 'El Tlf 1 debe tener 11 dígitos';
    } elseif ($telefono1 === $telefono2) {
        $errores[] = 'Los números de teléfono no pueden ser iguales';
    }
    if ($msg = validarTelefonoOpcional($telefono2)) {
        $errores[] = $msg;
    }
    if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $errores[] = 'El correo electrónico no es válido';
    } elseif (strlen($correo) > 40) {
        $errores[] = 'El correo electrónico es muy largo';
    }
    return $errores;
}

/** Imprime una lista de mensajes de error como alertas Bootstrap. */
function mostrarErrores(array $errores): void
{
    foreach ($errores as $msg) {
        echo '<div class="alert alert-danger">' . e($msg) . '</div>';
    }
}
