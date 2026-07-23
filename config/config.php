<?php
/**
 * Configuración central del proyecto.
 *
 * - Calcula BASE_URL de forma dinámica para que la aplicación funcione
 *   sin importar cómo se llame la carpeta donde se despliegue (elimina la
 *   antigua dependencia de que la carpeta se llamara "prueba").
 * - Define las credenciales de la base de datos (configurables por variables
 *   de entorno, con valores por defecto pensados para XAMPP/local).
 * - Expone una conexión mysqli reutilizable (singleton) con errores como
 *   excepciones, y algunos helpers de seguridad.
 */

// ---------------------------------------------------------------------------
// Manejo de errores: en desarrollo mostramos, en producción se recomienda log.
// ---------------------------------------------------------------------------
error_reporting(E_ALL);
ini_set('display_errors', getenv('APP_DEBUG') === 'false' ? '0' : '1');

// Buffer de salida: permite que redirect()/header() funcionen aunque una página
// ya haya impreso HTML (varias vistas incluyen su controlador después del layout).
if (ob_get_level() === 0) {
    ob_start();
}

// ---------------------------------------------------------------------------
// Base URL dinámica.
// Directorio raíz del proyecto = carpeta padre de este archivo (config/).
// ---------------------------------------------------------------------------
$projectRoot = str_replace('\\', '/', dirname(__DIR__));
$docRoot     = str_replace('\\', '/', realpath($_SERVER['DOCUMENT_ROOT'] ?? '') ?: '');

$base = '';
if ($docRoot !== '' && str_starts_with($projectRoot, $docRoot)) {
    $base = substr($projectRoot, strlen($docRoot));
}
define('BASE_URL', rtrim($base, '/'));

// ---------------------------------------------------------------------------
// Credenciales de la base de datos.
// ---------------------------------------------------------------------------
define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') !== false ? getenv('DB_PASS') : '');
define('DB_NAME', getenv('DB_NAME') ?: 'division_territorial');
define('DB_PORT', (int) (getenv('DB_PORT') ?: 3306));

// ---------------------------------------------------------------------------
// Conexión mysqli reutilizable (singleton).
// ---------------------------------------------------------------------------
function db(): mysqli
{
    static $conn = null;
    if ($conn === null) {
        // Que los errores de mysqli lancen excepciones en lugar de warnings.
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        try {
            $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT);
            $conn->set_charset('utf8mb4');
        } catch (\mysqli_sql_exception $e) {
            http_response_code(500);
            exit('<div style="font-family:sans-serif;padding:2rem;color:#b00">'
                . 'No se pudo conectar a la base de datos. Revisa la configuración '
                . 'en <code>config/config.php</code> y que el servidor MySQL esté activo.'
                . '</div>');
        }
    }
    return $conn;
}

// ---------------------------------------------------------------------------
// Helpers.
// ---------------------------------------------------------------------------

/** Escapa una cadena para imprimirla de forma segura en HTML (previene XSS). */
function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Construye una URL absoluta a partir de la raíz del proyecto. */
function url(string $path = ''): string
{
    return BASE_URL . '/' . ltrim($path, '/');
}

/** Redirecciona y termina la ejecución. */
function redirect(string $path): void
{
    header('Location: ' . url($path));
    exit;
}
