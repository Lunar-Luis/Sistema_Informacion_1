<?php
include "../conexion/conexion.php";

if (isset($_GET['cedula'])) {
    $cedula = $_GET['cedula'];

    // Consulta para obtener los datos de la persona y la dirección completa
    $sql = "
    SELECT 
        p.Id_Persona,
        p.Cedula, 
        p.Nombre, 
        p.Apellido, 
        p.EstadoCivil, 
        p.Telefono1, 
        p.Telefono2, 
        p.CorreoElectronico, 
        p.Status,
        p.DireccionVive,
        c.Descripcion_C AS Ciudad,
        c.Id_Ciudad,
        par.Descripcion_P AS Parroquia,
        par.Id_Parroquia,
        mun.Descripcion_M AS Municipio,
        mun.Id_Municipio,
        est.Descripcion_E AS Estado,
        est.Id_Estados,
        pais.Descripcion AS Pais,
        pais.Id_Pais
    FROM 
        persona p
    LEFT JOIN 
        ciudad c ON p.DireccionVive = c.Id_Ciudad
    LEFT JOIN 
        parroquia par ON c.Id_Parroquias = par.Id_Parroquia
    LEFT JOIN 
        municipio mun ON par.Id_Municipios = mun.Id_Municipio
    LEFT JOIN 
        estado est ON mun.Id_Estado = est.Id_Estados
    LEFT JOIN 
        pais pais ON est.Id_Pais = pais.Id_Pais
    WHERE 
        p.Cedula = '$cedula'
    ";

    $result = $conexion->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        echo json_encode($row);
    } else {
        echo json_encode(null);
    }
} else {
    echo json_encode(null);
}

$conexion->close();
?>