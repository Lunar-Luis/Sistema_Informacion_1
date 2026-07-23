<!DOCTYPE html>
<html lang="es">

<head> <!--No se ve directamente pero es importante para la pagina, se trata de ciertos atributos de la misma */-->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Interfaz CRUD de Estados</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../diseño/style.css" ;>
</head>

<body> <!--Lo visible de la pagina-->
    <div class="d-flex">
        <!-- La barra de la izquierda de seleccion -->
        <div class="sidebar p-3">
            <h4 class="text-black large-heading">MÓDULOS</h4>
            <ul class="nav flex-column">
                <li class="dropdown-item"><a class="nav-link" href="../index.php"><i class="bi bi-house-fill"></i> Inicio</a></li>
                <li class="nav-item dropdown">
                    <a class="nav-link" href="#" role="button"><i class="bi bi-globe-americas"></i> Domicilio</a>
                    <a class="nav-link dropdown-toggle" role="button" data-bs-toggle="dropdown" aria-expanded="false"></i> <!-- Icono de flecha --></a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="../Lista_Pais.php">País</a></li>
                        <li><a class="dropdown-item" href="../Lista_Estados.php">Estados</a></li>
                        <li><a class="dropdown-item" href="../Lista_Municipios.php">Municipios</a></li>
                        <li><a class="dropdown-item" href="../Lista_Parroquias.php">Parroquias</a></li>
                        <li><a class="dropdown-item" href="../Lista_Ciudad.php">Ciudad</a></li>
                    </ul>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link" href="../Consulta_Persona.php"><i class="bi bi-person-fill"></i> Personas</a>
                    <a class="nav-link dropdown-toggle" role="button" data-bs-toggle="dropdown" aria-expanded="false"></i></a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="../Lista_Padres.php">Padres, Madres y/o Representantes</a></li>
                        <li><a class="dropdown-item" href="../Lista_Estudiante.php">Estudiantes</a></li>
                        <li><a class="dropdown-item" href="../Lista_Profesor.php">Profesores</a></li>
                    </ul>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link" href="#"><i class="bi bi-person-vcard"></i> Inscripción</a>
                    <a class="nav-link dropdown-toggle" role="button" data-bs-toggle="dropdown" aria-expanded="false"></i></a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="../Lista_Inscripcion.php">Inscripción</a></li>
                        <li><a class="dropdown-item" href="../Lista_PeriodoEscolar.php">Periodo Escolar</a></li>
                        <li><a class="dropdown-item" href="../Lista_Anio.php">Año Escolar</a></li>
                    </ul>
                </li>
            </ul>
        </div>

        <!-- Contenido principal -->
        <div class="main-content col">
            <nav class="navbar bg-primary" data-bs-theme="dark">
                <div class="container-fluid">
                    <span class="navbar-brand mb-1 h6">Inscripción / Modificar Inscripción</span>
                </div>
            </nav>
            <div class="col-12 p-4">
                <form method="post">
                    <?php
                    include "../conexion/conexion.php";
                    include "../inscripcion/Controlador_Inscripcion.php";

                    $id = (int) ($_GET["id"] ?? 0); // Obtener el ID del estudiante desde la URL

                    // Consulta SQL para obtener los datos del estudiante y su representante
                    $sql = "
                        SELECT 
                        e.Id_Estudiante,
                        e.CedulaEstudiantil,
                        p_est.Nombre AS NombreEstudiante,
                        p_est.Apellido AS ApellidoEstudiante,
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
                        pais_trabaja.Descripcion AS PaisTrabajo,
                        i.Id_Inscripcion,
                        i.Id_Perio AS Id_PeriodoEscolar,
                        i.Id_Ano AS Id_AñoEscolar,
                        i.Fecha_Inscripcion,
                        i.Calificacion
                        FROM inscripcion i
                        INNER JOIN estudiante e ON i.Id_Estudi = e.Id_Estudiante
                        INNER JOIN persona p_est ON e.Id_Persona = p_est.Id_Persona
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
                        WHERE i.Id_Inscripcion = $id";
                    $result = $conexion->query($sql);
                    $datos = $result->fetch_object();
                    ?>

                    <h5>
                        <p><strong><u>Identificación del Estudiante:</u></strong></p>
                    </h5>
                    <div class="row g-3 pb-2 border-bottom border-info">
                        <div class="col-2">
                            <label for="ejemploid" class="form-label"><u>ID:</u></label>
                            <input type="text" class="form-control" name="IdInscripcion" value="<?= $datos->Id_Inscripcion ?>" readonly>
                        </div>
                        <div class="col-3">
                            <label for="ejemploEstudianteC" class="form-label"><u>Cédula Estudiantil:</u></label>
                            <input type="text" class="form-control" name="CedulaEstudiantil" value="<?= $datos->CedulaEstudiantil ?>" readonly>
                        </div>
                        <div class="col-2">
                            <input type="hidden" name="Id_Estudiante" id="Id_Estudiante" value="<?= $datos->Id_Estudiante ?>">
                            <label for="ejemploEstudianteN" class="form-label"><u>Nombre:</u></label>
                            <input type="text" class="form-control" name="NombreEstudiante" value="<?= $datos->NombreEstudiante ?>" readonly>
                        </div>
                        <div class="col-2">
                            <label for="ejemploEstudianteA" class="form-label"><u>Apellido:</u></label>
                            <input type="text" class="form-control" name="ApellidoEstudiante" value="<?= $datos->ApellidoEstudiante ?>" readonly>
                        </div>
                        <div class="col-2">
                            <label for="Sexo"><u>Sexo:</u></label>
                            <select class="form-select mb-2" name="Sele_Sexo">
                                <option value="Masculino" <?= ($datos->Sexo == 'Masculino') ? 'selected' : '' ?>>Masculino</option>
                                <option value="Femenino" <?= ($datos->Sexo == 'Femenino') ? 'selected' : '' ?>>Femenino</option>
                            </select>
                        </div>
                    </div>

                    <div class="row g-3 pb-2 border-bottom border-info">
                        <div class="col-2">
                            <label for="AñoEscolar"><u>Año Escolar:</u></label>
                            <select class="form-select mb-2" name="Select_Año_Escolar" id="Select_Año_Escolar" required>
                                <option value="">Seleccionar un Año Escolar</option>
                                <?php
                                $añoescolar = $conexion->query("SELECT * FROM añoescolar ORDER BY Descripcion_AÑ ASC");
                                while ($añoescolar1 = $añoescolar->fetch_object()) {
                                    $selected = ($datos->Id_AñoEscolar == $añoescolar1->Id_AñoE) ? 'selected' : '';
                                    echo "<option value='{$añoescolar1->Id_AñoE}' $selected>{$añoescolar1->Descripcion_AÑ}</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="col-2">
                            <label for="PeriodoEscolar"><u>Periodo Escolar:</u></label>
                            <select class="form-select mb-2" name="Select_Periodo_Escolar" id="Select_Periodo_Escolar" required>
                                <option value="">Seleccionar un Periodo Escolar</option>
                                <?php
                                $periodoescolar = $conexion->query("SELECT * FROM periodoescolar ORDER BY Descripcion_PE ASC");
                                while ($periodoescolar1 = $periodoescolar->fetch_object()) {
                                    $selected = ($datos->Id_PeriodoEscolar == $periodoescolar1->Id_PeriodoE) ? 'selected' : '';
                                    echo "<option value='{$periodoescolar1->Id_PeriodoE}' $selected>{$periodoescolar1->Descripcion_PE}</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="col-2">
                            <label for="Calificacion"><u>Calificación:</u></label>
                            <select class="form-select mb-2" name="Sele_Calif" id="Sele_Calif" >
                                <option value="">Seleccionar Calificación</option>
                                <option value="A - Excelente" <?= ($datos->Calificacion == 'A - Excelente') ? 'selected' : '' ?>>A - Excelente</option>
                                <option value="B - Bueno" <?= ($datos->Calificacion == 'B - Bueno') ? 'selected' : '' ?>>B - Bueno</option>
                                <option value="C - Regular" <?= ($datos->Calificacion == 'C - Regular') ? 'selected' : '' ?>>C - Regular</option>
                                <option value="D - Deficiente" <?= ($datos->Calificacion == 'D - Deficiente') ? 'selected' : '' ?>>D - Deficiente</option>
                            </select>
                        </div>
                        <div class="col-3 col_one_third col_last c-azul">
                            <label for="FInscripcion" class="form-label d-block mb-2"><u>Fecha de Inscripción:</u></label>
                            <input type="date" id="FInscripcion" name="FInscripcion" class="sm-form-control" value="<?= $datos->Fecha_Inscripcion ?>" required>
                        </div>
                    </div>

                    <div class="d-flex pb-2 border-bottom border-info">
                        <div class="me-3 col_one_third col_last c-azul">
                            <label for="Fnacimiento" class="form-label d-block mb-2"><u>Fecha de Nacimiento:</u></label>
                            <input type="date" id="Fnacimiento" name="Fnacimiento" class="sm-form-control" value="<?= $datos->FechaNacimiento ?>" readonly>
                        </div>
                        <div class="me-2">
                            <label for="ejemploEstatura" class="form-label"><u>Estatura (cm):</u></label>
                            <input type="text" class="form-control" name="Estatura" value="<?= $datos->Estatura ?>" readonly>
                        </div>
                        <div class="me-2">
                            <label for="ejemploPeso" class="form-label"><u>Peso (kg):</u></label>
                            <input type="text" class="form-control" name="Peso" value="<?= $datos->Peso ?>" readonly>
                        </div>
                        <div class="me-2">
                            <label for="ejemploTallaCamisa" class="form-label"><u>Talla de la Camisa (cm):</u></label>
                            <input type="text" class="form-control" name="TallaCamisa" value="<?= $datos->TallaCamisa ?>" readonly>
                        </div>
                        <div class="me-2">
                            <label for="ejemploTallaCalzado" class="form-label"><u>Talla del Calzado (cm):</u></label>
                            <input type="text" class="form-control" name="TallaCalzado" value="<?= $datos->TallaCalzado ?>" readonly>
                        </div>
                        <div class="me-2">
                            <label for="ejemploTallaPantalon" class="form-label"><u>Talla del Pantalon (cm):</u></label>
                            <input type="text" class="form-control" name="TallaPantalon" value="<?= $datos->TallaPantalon ?>" readonly>
                        </div>
                    </div>

                    <!-- Columna derecha: Donde Nació -->
                    <h6><u>Lugar de Nacimiento:</u></h6>
                    <div class="d-flex pb-2 border-bottom border-info">
                        <!-- País de Nacimiento -->
                        <div class="me-3">
                            <label for="Pais_Nacimiento">País de Ubicación:</label>
                            <select class="form-select mb-2" name="Sele_Pais_Nacimiento" id="Sele_Pais_Nacimiento">
                                <?php
                                // Obtener todos los países activos
                                $paises = $conexion->query("SELECT * FROM pais WHERE Status = 'Activo' ORDER BY Descripcion ASC");
                                while ($pais = $paises->fetch_object()) {
                                    $selected = ($pais->Id_Pais == $datos->PaisNacimiento) ? 'selected' : '';
                                    echo "<option value='{$pais->Id_Pais}' $selected>{$datos->PaisNacimiento}</option>";
                                }
                                ?>
                            </select>
                        </div>

                        <!-- Estado de Nacimiento -->
                        <div class="me-3">
                            <label for="Estado_Nacimiento">Estado de Ubicación:</label>
                            <select class="form-select mb-2" name="Select_Estado_Nacimiento" id="Select_Estado_Nacimiento">
                                <?php
                                // Obtener todos los estados activos
                                $estados = $conexion->query("SELECT * FROM estado WHERE Status_E = 'Activo' ORDER BY Descripcion_E ASC");
                                while ($estado = $estados->fetch_object()) {
                                    $selected = ($estado->Id_Estados == $datos->EstadoNacimiento) ? 'selected' : '';
                                    echo "<option value='{$estado->Id_Estados}' $selected>{$datos->EstadoNacimiento}</option>";
                                }
                                ?>
                            </select>
                        </div>

                        <!-- Municipio de Nacimiento -->
                        <div class="me-3">
                            <label for="Municipio_Nacimiento">Municipio de Ubicación:</label>
                            <select class="form-select mb-2" name="Select_Municipio_Nacimiento" id="Select_Municipio_Nacimiento">
                                <?php
                                // Obtener todos los municipios
                                $municipios = $conexion->query("SELECT * FROM municipio ORDER BY Descripcion_M ASC");
                                while ($municipio = $municipios->fetch_object()) {
                                    $selected = ($municipio->Id_Municipio == $datos->MunicipioNacimiento) ? 'selected' : '';
                                    echo "<option value='{$municipio->Id_Municipio}' $selected>{$datos->MunicipioNacimiento}</option>";
                                }
                                ?>
                            </select>
                        </div>

                        <!-- Parroquia de Nacimiento -->
                        <div class="me-3">
                            <label for="Parroquia_Nacimiento">Parroquia de Ubicación:</label>
                            <select class="form-select mb-2" name="Select_Parroquia_Nacimiento" id="Select_Parroquia_Nacimiento">
                                <?php
                                // Obtener todas las parroquias
                                $parroquias = $conexion->query("SELECT * FROM parroquia ORDER BY Descripcion_P ASC");
                                while ($parroquia = $parroquias->fetch_object()) {
                                    $selected = ($parroquia->Id_Parroquia == $datos->ParroquiaNacimiento) ? 'selected' : '';
                                    echo "<option value='{$parroquia->Id_Parroquia}' $selected>{$datos->ParroquiaNacimiento}</option>";
                                }
                                ?>
                            </select>
                        </div>

                        <!-- Ciudad de Nacimiento -->
                        <div class="me-3">
                            <label for="Ciudad_Nacimiento">Ciudad de Ubicación:</label>
                            <select class="form-select mb-2" name="Select_Ciudad_Nacimiento" id="Select_Ciudad_Nacimiento">
                                <?php
                                // Obtener todas las ciudades
                                $ciudades = $conexion->query("SELECT * FROM ciudad ORDER BY Descripcion_C ASC");
                                while ($ciudad = $ciudades->fetch_object()) {
                                    $selected = ($ciudad->Id_Ciudad == $datos->CiudadNacimiento) ? 'selected' : '';
                                    echo "<option value='{$ciudad->Id_Ciudad}' $selected>{$datos->CiudadNacimiento}</option>";
                                }
                                ?>
                            </select>
                        </div>
                    </div>

                    <h6><u>Donde vive:</u></h6>
                    <div class="d-flex pb-2">
                        <!-- Columna izquierda: Donde vive -->
                        <div class="me-3">
                            <label for="Pais_Vive">País de Ubicación:</label>
                            <select class="form-select mb-2" name="Sele_Pais_Vive" id="Sele_Pais_Vive" disabled>
                                <?php
                                // Obtener todos los países activos
                                $paises = $conexion->query("SELECT * FROM pais WHERE Status = 'Activo' ORDER BY Descripcion ASC");
                                while ($pais = $paises->fetch_object()) {
                                    $selected = ($pais->Id_Pais == $datos->PaisVive) ? 'selected' : '';
                                    echo "<option value='{$pais->Id_Pais}' $selected>{$datos->PaisVive}</option>";
                                }
                                ?>
                            </select>
                        </div>

                        <div class="me-3">
                            <label for="Estado_Vive">Estado de Ubicación:</label>
                            <select class="form-select mb-2" name="Select_Estado_Vive" id="Select_Estado_Vive" disabled>
                                <?php
                                // Obtener todos los estados activos
                                $estados = $conexion->query("SELECT * FROM estado WHERE Status_E = 'Activo' ORDER BY Descripcion_E ASC");
                                while ($estado = $estados->fetch_object()) {
                                    $selected = ($estado->Id_Estados == $datos->EstadoVive) ? 'selected' : '';
                                    echo "<option value='{$estado->Id_Estados}' $selected>{$datos->EstadoVive}</option>";
                                }
                                ?>
                            </select>
                        </div>

                        <div class="me-3">
                            <label for="Municipio_Vive">Municipio de Ubicación:</label>
                            <select class="form-select mb-2" name="Select_Municipio_Vive" id="Select_Municipio_Vive" disabled>
                                <?php
                                // Obtener todos los municipios
                                $municipios = $conexion->query("SELECT * FROM municipio ORDER BY Descripcion_M ASC");
                                while ($municipio = $municipios->fetch_object()) {
                                    $selected = ($municipio->Id_Municipio == $datos->MunicipioVive) ? 'selected' : '';
                                    echo "<option value='{$municipio->Id_Municipio}' $selected>{$datos->MunicipioVive}</option>";
                                }
                                ?>
                            </select>
                        </div>

                        <div class="me-3">
                            <label for="Parroquia_Vive">Parroquia de Ubicación:</label>
                            <select class="form-select mb-2" name="Select_Parroquia_Vive" id="Select_Parroquia_Vive" disabled>
                                <?php
                                // Obtener todas las parroquias
                                $parroquias = $conexion->query("SELECT * FROM parroquia ORDER BY Descripcion_P ASC");
                                while ($parroquia = $parroquias->fetch_object()) {
                                    $selected = ($parroquia->Id_Parroquia == $datos->ParroquiaVive) ? 'selected' : '';
                                    echo "<option value='{$parroquia->Id_Parroquia}' $selected>{$datos->ParroquiaVive}</option>";
                                }
                                ?>
                            </select>
                        </div>

                        <div class="me-3">
                            <label for="Ciudad_Vive">Ciudad de Ubicación:</label>
                            <select class="form-select mb-2" name="Select_Ciudad_Vive" id="Select_Ciudad_Vive" disabled>
                                <?php
                                // Obtener todas las ciudades
                                $ciudades = $conexion->query("SELECT * FROM ciudad ORDER BY Descripcion_C ASC");
                                while ($ciudad = $ciudades->fetch_object()) {
                                    $selected = ($ciudad->Id_Ciudad == $datos->CiudadVive) ? 'selected' : '';
                                    echo "<option value='{$ciudad->Id_Ciudad}' $selected>{$datos->CiudadVive}</option>";
                                }
                                ?>
                            </select>
                        </div>
                    </div>



                    <div></div>

                    <!--REGISTRO DEL REPRESENTANTE DEL ESTUDIANTE-->
                    <h5>
                        <p><strong><u>Identificación del Representante:</u></strong></p>
                    </h5>

                    <div class="row g-3 pb-2 border-bottom border-info">

                        <div class="col-2">
                            <label for="ejemploCedula" class="form-label"><u>Cedula del Representante:</u></label>
                            <input type="text" class="form-control" name="CedulaRepresentante" value="<?= $datos->CedulaRepresentante ?>" readonly>
                        </div>

                        <div class="col-2">
                            <label for="ejemploNombreR" class="form-label"><u>Nombre:</u></label>
                            <input type="text" class="form-control" name="NombreRepresentante" value="<?= $datos->NombreRepresentante ?>" readonly>
                        </div>

                        <div class="col-2">
                            <label for="ejemploApellidoR" class="form-label"><u>Apellido:</u></label>
                            <input type="text" class="form-control" name="ApellidoRepresentante" value="<?= $datos->ApellidoRepresentante ?>" readonly>
                        </div>
                        <div class="col-2">
                            <label for="ejemploTelefono1" class="form-label"><u>Telefono N°1:</u></label>
                            <input type="text" class="form-control" name="TelefonoRepresentante" value="<?= $datos->TelefonoRepresentante ?>" readonly>
                        </div>
                    </div>

                    <!-- Columna derecha: Donde trabaja -->
                    <h6><u>Donde trabaja:</u></h6>
                    <div class="d-flex pb-2">
                        <!-- País de Trabajo -->
                        <div class="me-3">
                            <label for="Pais_Trabaja">País de Ubicación:</label>
                            <select class="form-select mb-2" name="Sele_Pais_Trabaja" id="Sele_Pais_Trabaja">
                                <option value="">Seleccionar un País</option>
                                <?php
                                // Obtener todos los países activos
                                $paises = $conexion->query("SELECT * FROM pais WHERE Status = 'Activo' ORDER BY Descripcion ASC");
                                while ($pais = $paises->fetch_object()) {
                                    $selected = ($pais->Descripcion == $datos->PaisTrabajo) ? 'selected' : '';
                                    echo "<option value='{$pais->Id_Pais}' $selected>{$pais->Descripcion}</option>";
                                }
                                ?>
                            </select>
                        </div>

                        <!-- Estado de Trabajo -->
                        <div class="me-3">
                            <label for="Estado_Trabaja">Estado de Ubicación:</label>
                            <select class="form-select mb-2" name="Select_Estado_Trabaja" id="Select_Estado_Trabaja">
                                <option value="">Seleccionar un Estado</option>
                                <?php
                                // Obtener todos los estados activos
                                $estados = $conexion->query("SELECT * FROM estado WHERE Status_E = 'Activo' ORDER BY Descripcion_E ASC");
                                while ($estado = $estados->fetch_object()) {
                                    $selected = ($estado->Descripcion_E == $datos->EstadoTrabajo) ? 'selected' : '';
                                    echo "<option value='{$estado->Id_Estados}' $selected>{$estado->Descripcion_E}</option>";
                                }
                                ?>
                            </select>
                        </div>

                        <!-- Municipio de Trabajo -->
                        <div class="me-3">
                            <label for="Municipio_Trabaja">Municipio de Ubicación:</label>
                            <select class="form-select mb-2" name="Select_Municipio_Trabaja" id="Select_Municipio_Trabaja">
                                <option value="">Seleccionar un Municipio</option>
                                <?php
                                // Obtener todos los municipios
                                $municipios = $conexion->query("SELECT * FROM municipio ORDER BY Descripcion_M ASC");
                                while ($municipio = $municipios->fetch_object()) {
                                    $selected = ($municipio->Descripcion_M == $datos->MunicipioTrabajo) ? 'selected' : '';
                                    echo "<option value='{$municipio->Id_Municipio}' $selected>{$municipio->Descripcion_M}</option>";
                                }
                                ?>
                            </select>
                        </div>

                        <!-- Parroquia de Trabajo -->
                        <div class="me-3">
                            <label for="Parroquia_Trabaja">Parroquia de Ubicación:</label>
                            <select class="form-select mb-2" name="Select_Parroquia_Trabaja" id="Select_Parroquia_Trabaja">
                                <option value="">Seleccionar una Parroquia</option>
                                <?php
                                // Obtener todas las parroquias
                                $parroquias = $conexion->query("SELECT * FROM parroquia ORDER BY Descripcion_P ASC");
                                while ($parroquia = $parroquias->fetch_object()) {
                                    $selected = ($parroquia->Descripcion_P == $datos->ParroquiaTrabajo) ? 'selected' : '';
                                    echo "<option value='{$parroquia->Id_Parroquia}' $selected>{$parroquia->Descripcion_P}</option>";
                                }
                                ?>
                            </select>
                        </div>

                        <!-- Ciudad de Trabajo -->
                        <div class="me-3">
                            <label for="Ciudad_Trabaja">Ciudad de Ubicación:</label>
                            <select class="form-select mb-2" name="Select_Ciudad_Trabaja" id="Select_Ciudad_Trabaja">
                                <option value="">Seleccionar una Ciudad</option>
                                <?php
                                // Obtener todas las ciudades
                                $ciudades = $conexion->query("SELECT * FROM ciudad ORDER BY Descripcion_C ASC");
                                while ($ciudad = $ciudades->fetch_object()) {
                                    $selected = ($ciudad->Descripcion_C == $datos->CiudadTrabajo) ? 'selected' : '';
                                    echo "<option value='{$ciudad->Id_Ciudad}' $selected>{$ciudad->Descripcion_C}</option>";
                                }
                                ?>
                            </select>
                        </div>
                    </div>

                    <!--DATOS DE SALUD DEL ESTUDIANTE-->
                    <h5>
                        <p><strong><u>Datos de Salud del Estudiante:</u></strong></p>
                    </h5>

                    <div class="row g-3 pb-2 ">

                        <div class="col-2">
                            <label for="AlergicoMedicamento" class="form-label"><u>Alergico a Medicamentos:</u></label>
                            <input type="text" name="AlergicoMedicamento" class="form-control" id="AlergicoMedicamento" value="<?= $datos->AlergicoMedicamento ?>" readonly>
                        </div>

                        <div class="col-2">
                            <label for="AlergicoComida" class="form-label"><u>Alergico a Comidas:</u></label>
                            <input type="text" name="AlergicoComida" class="form-control" id="AlergicoComida" value="<?= $datos->AlergicoComida ?>" readonly>
                        </div>

                        <div class="col-2">
                            <label for="Enfermedades" class="form-label"><u>Enfermedades:</u></label>
                            <input type="text" name="Enfermedades" class="form-control" id="Enfermedades" value="<?= $datos->Enfermedades ?>" readonly>
                        </div>
                    </div>

                    <div class="d-grid gap-2 d-md-block mt-3">
                        <button type="submit" class="btn btn-primary me-md-2" name="btnModificar" value="ok">Ingresar</button>
                        <a href="../Lista_Inscripcion.php" type="button" class="btn btn-secondary me-md-2">Cancelar</a>
                    </div>
                </form>
            </div>

        </div>
    </div>

    <script>
        // Función para hacer un select de solo lectura
        function makeSelectReadOnly(selectElement) {
            selectElement.addEventListener('focus', () => {
                selectElement.blur(); // Evita que el usuario interactúe con el select
            });
            selectElement.style.pointerEvents = 'none'; // Desactiva los eventos del mouse
            selectElement.style.backgroundColor = '#f0f0f0'; // Cambia el color para indicar que es de solo lectura
        }

        // Aplicar la función a todos los select cuando la página cargue
        document.addEventListener("DOMContentLoaded", function() {
            // Seleccionar todos los elementos <select> en el formulario
            const selects = document.querySelectorAll("select");

            // Aplicar makeSelectReadOnly a cada select, excepto a los específicos
            selects.forEach(select => {
                // Excluir los select con id "Select_Año_Escolar" y "Select_Periodo_Escolar"
                if (select.id !== "Select_Año_Escolar" && select.id !== "Select_Periodo_Escolar" && select.id !== "Sele_Calif") {
                    makeSelectReadOnly(select);
                }
            });
        });
    </script>

    <script>
        window.onload = function() {
            var today = new Date();
            var dd = today.getDate();
            var mm = today.getMonth() + 1; // Enero es 0!
            var yyyy = today.getFullYear();

            if (dd < 10) {
                dd = '0' + dd;
            }

            if (mm < 10) {
                mm = '0' + mm;
            }

            today = yyyy + '-' + mm + '-' + dd;
            console.log(today); // Verifica en la consola que la fecha esté en el formato correcto
            document.getElementById("FInscripcion").value = today;
        };
    </script>

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js" integrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy" crossorigin="anonymous"></script>
</body>

</html>