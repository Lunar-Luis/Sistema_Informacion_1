<?php
/** Devuelve (JSON) los datos de una persona por cédula. Consulta preparada. */
require_once __DIR__ . '/../config/config.php';
$conexion = db();
header('Content-Type: application/json');

if (!isset($_GET['cedula'])) {
    echo json_encode(null);
    exit;
}

$cedula = trim($_GET['cedula']);
$sql = "SELECT p.Id_Persona, p.Cedula, p.Nombre, p.Apellido, p.EstadoCivil, p.Telefono1, p.Telefono2,
               p.CorreoElectronico, p.Status, p.DireccionVive,
               c.Descripcion_C AS Ciudad, c.Id_Ciudad,
               par.Descripcion_P AS Parroquia, par.Id_Parroquia,
               mun.Descripcion_M AS Municipio, mun.Id_Municipio,
               est.Descripcion_E AS Estado, est.Id_Estados,
               pais.Descripcion AS Pais, pais.Id_Pais
        FROM persona p
        LEFT JOIN ciudad c ON p.DireccionVive = c.Id_Ciudad
        LEFT JOIN parroquia par ON c.Id_Parroquias = par.Id_Parroquia
        LEFT JOIN municipio mun ON par.Id_Municipios = mun.Id_Municipio
        LEFT JOIN estado est ON mun.Id_Estado = est.Id_Estados
        LEFT JOIN pais ON est.Id_Pais = pais.Id_Pais
        WHERE p.Cedula = ?";
$stmt = $conexion->prepare($sql);
$stmt->bind_param('s', $cedula);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();
$stmt->close();

echo json_encode($row ?: null);
