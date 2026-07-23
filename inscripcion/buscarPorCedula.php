<?php
require_once __DIR__ . '/../config/config.php';
$conexion = db();
header('Content-Type: application/json');

$cedula = $_GET['cedula'] ?? '';

// Consulta SQL completa
$sql = "
    SELECT 
    e.Id_Estudiante,  -- Incluir el Id_Estudiante
    p_est.Nombre AS NombreEstudiante,  -- Nombre del estudiante
    p_est.Apellido AS ApellidoEstudiante,  -- Apellido del estudiante
    e.Sexo,
    e.FechaNacimiento,
    e.Estatura,
    e.Peso,
    e.TallaCamisa,
    e.TallaCalzado,
    e.TallaPantalon,
    e.AlergicoMedicamento,
    e.AlergicoComida,
    e.Enfermedades,
    p_rep.Cedula AS CedulaRepresentante,
    p_rep.Nombre AS NombreRepresentante,
    p_rep.Apellido AS ApellidoRepresentante,
    p_rep.Telefono1 AS TelefonoRepresentante,
    c_nac.Descripcion_C AS CiudadNacimiento,
    par_nac.Descripcion_P AS ParroquiaNacimiento,
    mun_nac.Descripcion_M AS MunicipioNacimiento,
    est_nac.Descripcion_E AS EstadoNacimiento,
    pais_nac.Descripcion AS PaisNacimiento,
    c_vive.Descripcion_C AS CiudadVive,
    par_vive.Descripcion_P AS ParroquiaVive,
    mun_vive.Descripcion_M AS MunicipioVive,
    est_vive.Descripcion_E AS EstadoVive,
    pais_vive.Descripcion AS PaisVive,
    c_trabaja.Descripcion_C AS CiudadTrabajo,
    par_trabaja.Descripcion_P AS ParroquiaTrabajo,
    mun_trabaja.Descripcion_M AS MunicipioTrabajo,
    est_trabaja.Descripcion_E AS EstadoTrabajo,
    pais_trabaja.Descripcion AS PaisTrabajo
FROM estudiante e
INNER JOIN persona p_est ON e.Id_Persona = p_est.Id_Persona  -- Unir con la tabla persona para obtener nombre y apellido del estudiante
INNER JOIN padremadrerepresentante pmr ON e.ConQuienVive = pmr.Id_Padre
INNER JOIN persona p_rep ON pmr.Id_Persona = p_rep.Id_Persona
LEFT JOIN ciudad c_nac ON e.LugarNacimiento = c_nac.Id_Ciudad
LEFT JOIN parroquia par_nac ON c_nac.Id_Parroquias = par_nac.Id_Parroquia
LEFT JOIN municipio mun_nac ON par_nac.Id_Municipios = mun_nac.Id_Municipio
LEFT JOIN estado est_nac ON mun_nac.Id_Estado = est_nac.Id_Estados
LEFT JOIN pais pais_nac ON est_nac.Id_Pais = pais_nac.Id_Pais
LEFT JOIN ciudad c_vive ON p_rep.DireccionVive = c_vive.Id_Ciudad
LEFT JOIN parroquia par_vive ON c_vive.Id_Parroquias = par_vive.Id_Parroquia
LEFT JOIN municipio mun_vive ON par_vive.Id_Municipios = mun_vive.Id_Municipio
LEFT JOIN estado est_vive ON mun_vive.Id_Estado = est_vive.Id_Estados
LEFT JOIN pais pais_vive ON est_vive.Id_Pais = pais_vive.Id_Pais
LEFT JOIN ciudad c_trabaja ON pmr.DireccionTrabajo = c_trabaja.Id_Ciudad
LEFT JOIN parroquia par_trabaja ON c_trabaja.Id_Parroquias = par_trabaja.Id_Parroquia
LEFT JOIN municipio mun_trabaja ON par_trabaja.Id_Municipios = mun_trabaja.Id_Municipio
LEFT JOIN estado est_trabaja ON mun_trabaja.Id_Estado = est_trabaja.Id_Estados
LEFT JOIN pais pais_trabaja ON est_trabaja.Id_Pais = pais_trabaja.Id_Pais
WHERE e.CedulaEstudiantil = ?
";

$stmt = $conexion->prepare($sql);
$stmt->bind_param('s', $cedula);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();
$stmt->close();

echo json_encode($row ?: null);