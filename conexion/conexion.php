<?php
/**
 * Punto de conexión a la base de datos.
 *
 * Se mantiene por compatibilidad con el código existente que hace
 * `include "../conexion/conexion.php";` y usa la variable $conexion.
 * Ahora delega en el singleton definido en config/config.php, de modo que
 * incluir este archivo varias veces (incluso dentro de funciones) reutiliza
 * la misma conexión en lugar de abrir una nueva cada vez.
 */
require_once __DIR__ . '/../config/config.php';

$conexion = db();
