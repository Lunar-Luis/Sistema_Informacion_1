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
                    <span class="navbar-brand mb-1 h6">Inscripción / Ingresar Inscripción</span>
                </div>
            </nav>
            <div class="col-12 p-4">
                <form method="post">
                    <?php
                    include "../conexion/conexion.php";
                    include "../inscripcion/registar_Inscripcion.php";

                    function getNextId3($conexion)
                    {
                        $sql3 = "SELECT MAX(Id_Inscripcion) AS max_id FROM inscripcion";
                        $result = $conexion->query($sql3);
                        $row = $result->fetch_assoc();
                        $nextId = $row['max_id'] + 1;
                        return $nextId;
                    }

                    // Obtener el siguiente ID
                    $nextId3 = getNextId3($conexion);

                    ?>
                    <h5>
                        <p><strong><u>Identificación del Estudiante:</u></strong></p>
                    </h5>
                    <div class="row g-3 pb-2 border-bottom border-info">
                        <div class="col-2">
                            <label for="ejemploid" class="form-label"><u>ID:</u></label>
                            <input type="text" class="form-control" name="IdInscripcion" value="<?php echo $nextId3; ?>" readonly>
                        </div>

                        <div class="col-3">
                            <label for="ejemploEstudianteC" class="form-label"><u>Cedula Estudiantel:</u></label>
                            <div class="input-group">
                                <input type="text" class="form-control" placeholder="Cedula Estudiantil" name="CedulaEstudiantil" id="CedulaEstudiantil" required>
                                <button type="button" class="btn btn-primary" id="btnBuscarCedula" data-bs-toggle="modal" data-bs-target="#cedulaModal">
                                    Buscar Cédula
                                </button>
                            </div>
                        </div>
                        <input type="hidden" name="Id_Estudiante" id="Id_Estudiante">

                        <div class="col-2">
                            <label for="ejemploEstudianteN" class="form-label"><u>Nombre:</u></label>
                            <input type="text" class="form-control" placeholder="Nombre del Estudiante" name="NombreEstudiante" value="<?php echo isset($_POST['NombreEstudiante']) ? $_POST['NombreEstudiante'] : ''; ?>" readonly>
                        </div>

                        <div class="col-2">
                            <label for="ejemploEstudianteA" class="form-label"><u>Apellido:</u></label>
                            <input type="text" class="form-control" placeholder="Apellido del Estudiante" name="ApellidoEstudiante" value="<?php echo isset($_POST['ApellidoEstudiante']) ? $_POST['ApellidoEstudiante'] : ''; ?>" readonly>
                        </div>

                        <div class="col-2">
                            <label for="Sexo"><u>Sexo:</u></label>
                            <select class="form-select mb-2" name="Sele_Sexo">
                                <option value="">Seleccionar Sexo</option>
                                <option value="Masculino" <?php echo (isset($_POST['Sele_Sexo']) && $_POST['Sele_Sexo'] == 'Masculino') ? 'selected' : ''; ?>>Masculino</option>
                                <option value="Femenino" <?php echo (isset($_POST['Sele_Sexo']) && $_POST['Sele_Sexo'] == 'Femenino') ? 'selected' : ''; ?>>Femenino</option>
                            </select>
                        </div>
                    </div>
                    <div class="row g-3 pb-2 border-bottom border-info">
                        <div class="col-2">
                            <label for="AñoEscolar"><u>Año Escolar:</u></label>
                            <select class="form-select mb-2" name="Select_Año_Escolar" id="Select_Año_Escolar" required>
                                <option value="">Selecionar un Año Escolar</option>
                                <?php
                                $añoescolar = $conexion->query("SELECT * from añoescolar ORDER BY Descripcion_AÑ ASC");
                                while ($añoescolar1 = $añoescolar->fetch_object()) {
                                ?>
                                    <option value="<?= $añoescolar1->Id_AñoE ?>"><?= $añoescolar1->Descripcion_AÑ ?></option>
                                <?php
                                }
                                ?>
                            </select>
                        </div>
                        <div class="col-2">
                            <label for="PeriodoEscolar"><u>Periodo Escolar:</u></label>
                            <select class="form-select mb-2" name="Select_Periodo_Escolar" id="Select_Periodo_Escolar" required>
                                <option value="">Selecionar un Periodo Escolar</option>
                                <?php
                                $periodoescolar = $conexion->query("SELECT * from periodoescolar ORDER BY Descripcion_PE ASC");
                                while ($periodoescolar1 = $periodoescolar->fetch_object()) {
                                ?>
                                    <option value="<?= $periodoescolar1->Id_PeriodoE ?>"><?= $periodoescolar1->Descripcion_PE ?></option>
                                <?php
                                }
                                ?>
                            </select>
                        </div>
                        <div class="col-2">
                            <label for="Calificacion"><u>Calificación:</u></label>
                            <select class="form-select mb-2" name="Sele_Calif" id="Sele_Calif" required>
                                <option value="">Seleccionar Calificación</option>
                                <option value="A - Excelente" <?php echo (isset($_POST['Sele_Calif']) && $_POST['Sele_Calif'] == 'A - Excelente') ? 'selected' : ''; ?>>A - Excelente</option>
                                <option value="B - Bueno" <?php echo (isset($_POST['Sele_Calif']) && $_POST['Sele_Calif'] == 'B - Bueno') ? 'selected' : ''; ?>>B - Bueno</option>
                                <option value="C - Regular" <?php echo (isset($_POST['Sele_Calif']) && $_POST['Sele_Calif'] == 'C - Regular') ? 'selected' : ''; ?>>C - Regular</option>
                                <option value="D - Deficiente" <?php echo (isset($_POST['Sele_Calif']) && $_POST['Sele_Calif'] == 'D - Deficiente') ? 'selected' : ''; ?>>D - Deficiente</option>
                            </select>
                        </div>
                        <div class="col-2 col_one_third col_last c-azul">
                            <label for="FInscripcion" class="form-label d-block mb-2"><u>Fecha de Inscripción:</u></label>
                            <input type="date" id="FInscripcion" name="FInscripcion" class="sm-form-control" required>
                        </div>

                    </div>

                    <div class="d-flex pb-2 border-bottom border-info">
                        <div class="me-3 col_one_third col_last c-azul">
                            <label for="Fnacimiento" class="form-label d-block mb-2"><u>Fecha de nacimiento:</u></label>
                            <input type="date" id="Fnacimiento" name="Fnacimiento" class="sm-form-control" value="<?php echo isset($_POST['Fnacimiento']) ? $_POST['Fnacimiento'] : ''; ?>" readonly>
                        </div>
                        <div class="me-2">
                            <label for="ejemploEstatura" class="form-label"><u>Estatura (cm):</u></label>
                            <input type="text" class="form-control" placeholder="Estatura del Estudiante" name="Estatura" value="<?php echo isset($_POST['Estatura']) ? $_POST['Estatura'] : ''; ?>" readonly>
                        </div>
                        <div class="me-2">
                            <label for="ejemploPeso" class="form-label"><u>Peso (kg):</u></label>
                            <input type="text" class="form-control" placeholder="Peso del Estudiante" name="Peso" value="<?php echo isset($_POST['Peso']) ? $_POST['Peso'] : ''; ?>" readonly>
                        </div>
                        <div class="me-2">
                            <label for="ejemploTallaCamisa" class="form-label"><u>Talla de la Camisa (cm):</u></label>
                            <input type="text" class="form-control" placeholder="Talla de la Camisa" name="TallaCamisa" value="<?php echo isset($_POST['TallaCamisa']) ? $_POST['TallaCamisa'] : ''; ?>" readonly>
                        </div>
                        <div class="me-2">
                            <label for="ejemploTallaCalzado" class="form-label"><u>Talla del Calzado (cm):</u></label>
                            <input type="text" class="form-control" placeholder="Talla del Calzado" name="TallaCalzado" value="<?php echo isset($_POST['TallaCalzado']) ? $_POST['TallaCalzado'] : ''; ?>" readonly>
                        </div>
                        <div class="me-2">
                            <label for="ejemploTallaPantalon" class="form-label"><u>Talla del Pantalon (cm):</u></label>
                            <input type="text" class="form-control" placeholder="Talla del Pantalon" name="TallaPantalon" value="<?php echo isset($_POST['TallaPantalon']) ? $_POST['TallaPantalon'] : ''; ?>" readonly>
                        </div>
                    </div>

                    <!-- Columna derecha: Donde Nacio -->
                    <h6><u>Lugar de Nacimiento:</u></h6>
                    <div class="d-flex pb-2 border-bottom border-info">
                        <div class="me-3">
                            <label for="Pais_Nacimiento">País de Ubicación:</label>
                            <select class="form-select mb-2" name="Sele_Pais_Nacimiento" id="Sele_Pais_Nacimiento">
                                <option value="">Seleccionar un País</option>
                                <?php
                                $pais = $conexion->query("SELECT * FROM pais ORDER BY Descripcion ASC");
                                while ($datos = $pais->fetch_object()) {
                                    if ($datos->Status == "Activo") {
                                        $selected = (isset($_POST['Sele_Pais_Nacimiento']) && $_POST['Sele_Pais_Nacimiento'] == $datos->Id_Pais) ? 'selected' : '';
                                        echo "<option value='{$datos->Id_Pais}' $selected>{$datos->Descripcion}</option>";
                                    }
                                }
                                ?>
                            </select>
                        </div>
                        <div class="me-3">

                            <label for="Estado_Nacimiento">Estado de Ubicación:</label>
                            <select class="form-select mb-2" name="Select_Estado_Nacimiento" id="Select_Estado_Nacimiento">
                                <option value="">Seleccionar un Estado</option>
                                <?php
                                $estado = $conexion->query("SELECT * FROM estado ORDER BY Descripcion_E ASC");
                                $estados = [];
                                while ($datos = $estado->fetch_object()) {
                                    if ($datos->Status_E == "Activo") {
                                        $selected = (isset($_POST['Select_Estado_Nacimiento']) && $_POST['Select_Estado_Nacimiento'] == $datos->Id_Estados) ? 'selected' : '';
                                        echo "<option value='{$datos->Id_Estados}' $selected>{$datos->Descripcion_E}</option>";
                                        $estados[$datos->Id_Pais][] = [
                                            'Id_Estados' => $datos->Id_Estados,
                                            'Descripcion_E' => $datos->Descripcion_E
                                        ];
                                    }
                                }
                                ?>
                            </select>
                        </div>
                        <div class="me-3">
                            <label for="Municipio_Nacimiento">Municipio de Ubicación:</label>
                            <select class="form-select mb-2" name="Select_Municipio_Nacimiento" id="Select_Municipio_Nacimiento">
                                <option value="">Seleccionar un Municipio</option>
                                <?php
                                $municipio = $conexion->query("SELECT * FROM municipio ORDER BY Descripcion_M ASC");
                                $municipios = [];
                                while ($datos = $municipio->fetch_object()) {
                                    $selected = (isset($_POST['Select_Municipio_Nacimiento']) && $_POST['Select_Municipio_Nacimiento'] == $datos->Id_Municipio) ? 'selected' : '';
                                    echo "<option value='{$datos->Id_Municipio}' $selected>{$datos->Descripcion_M}</option>";
                                    $municipios[$datos->Id_Estado][] = [
                                        'Id_Municipio' => $datos->Id_Municipio,
                                        'Descripcion_M' => $datos->Descripcion_M
                                    ];
                                }
                                ?>
                            </select>
                        </div>
                        <div class="me-3">
                            <label for="Parroquia_Nacimiento">Parroquia de Ubicación:</label>
                            <select class="form-select mb-2" name="Select_Parroquia_Nacimiento" id="Select_Parroquia_Nacimiento">
                                <option value="">Seleccionar una Parroquia</option>
                                <?php
                                $parroquia = $conexion->query("SELECT * FROM parroquia ORDER BY Descripcion_P ASC");
                                $parroquias = [];
                                while ($datos = $parroquia->fetch_object()) {
                                    $selected = (isset($_POST['Select_Parroquia_Nacimiento']) && $_POST['Select_Parroquia_Nacimiento'] == $datos->Id_Parroquia) ? 'selected' : '';
                                    echo "<option value='{$datos->Id_Parroquia}' $selected>{$datos->Descripcion_P}</option>";
                                    $parroquias[$datos->Id_Municipios][] = [
                                        'Id_Parroquia' => $datos->Id_Parroquia,
                                        'Descripcion_P' => $datos->Descripcion_P
                                    ];
                                }
                                ?>
                            </select>
                        </div>
                        <div class="me-3">
                            <label for="Ciudad_Nacimiento">Ciudad de Ubicación:</label>
                            <select class="form-select mb-2" name="Select_Ciudad_Nacimiento" id="Select_Ciudad_Nacimiento">
                                <option value="">Seleccionar una Ciudad</option>
                                <?php
                                $ciudad = $conexion->query("SELECT * FROM ciudad ORDER BY Descripcion_C ASC");
                                $ciudades = [];
                                while ($datos = $ciudad->fetch_object()) {
                                    $selected = (isset($_POST['Select_Ciudad_Nacimiento']) && $_POST['Select_Ciudad_Nacimiento'] == $datos->Id_Ciudad) ? 'selected' : '';
                                    echo "<option value='{$datos->Id_Ciudad}' $selected>{$datos->Descripcion_C}</option>";
                                    $ciudades[$datos->Id_Parroquias][] = [
                                        'Id_Ciudad' => $datos->Id_Ciudad,
                                        'Descripcion_C' => $datos->Descripcion_C
                                    ];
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
                            <select class="form-select mb-2" name="Sele_Pais_Vive" id="Sele_Pais_Vive">
                                <option value="">Seleccionar un País</option>
                                <?php
                                $pais = $conexion->query("SELECT * FROM pais ORDER BY Descripcion ASC");
                                while ($datos = $pais->fetch_object()) {
                                    if ($datos->Status == "Activo") {
                                        $selected = (isset($_POST['Sele_Pais_Vive']) && $_POST['Sele_Pais_Vive'] == $datos->Id_Pais) ? 'selected' : '';
                                        echo "<option value='{$datos->Id_Pais}' $selected>{$datos->Descripcion}</option>";
                                    }
                                }
                                ?>
                            </select>
                        </div>
                        <div class="me-3">
                            <label for="Estado_Vive">Estado de Ubicación:</label>
                            <select class="form-select mb-2" name="Select_Estado_Vive" id="Select_Estado_Vive">
                                <option value="">Seleccionar un Estado</option>
                                <?php
                                $estado = $conexion->query("SELECT * FROM estado ORDER BY Descripcion_E ASC");
                                $estados = [];
                                while ($datos = $estado->fetch_object()) {
                                    if ($datos->Status_E == "Activo") {
                                        $selected = (isset($_POST['Select_Estado_Vive']) && $_POST['Select_Estado_Vive'] == $datos->Id_Estados) ? 'selected' : '';
                                        echo "<option value='{$datos->Id_Estados}' $selected>{$datos->Descripcion_E}</option>";
                                        $estados[$datos->Id_Pais][] = [
                                            'Id_Estados' => $datos->Id_Estados,
                                            'Descripcion_E' => $datos->Descripcion_E
                                        ];
                                    }
                                }
                                ?>
                            </select>
                        </div>
                        <div class="me-3">
                            <label for="Municipio_Vive">Municipio de Ubicación:</label>
                            <select class="form-select mb-2" name="Select_Municipio_Vive" id="Select_Municipio_Vive">
                                <option value="">Seleccionar un Municipio</option>
                                <?php
                                $municipio = $conexion->query("SELECT * FROM municipio ORDER BY Descripcion_M ASC");
                                $municipios = [];
                                while ($datos = $municipio->fetch_object()) {
                                    $selected = (isset($_POST['Select_Municipio_Vive']) && $_POST['Select_Municipio_Vive'] == $datos->Id_Municipio) ? 'selected' : '';
                                    echo "<option value='{$datos->Id_Municipio}' $selected>{$datos->Descripcion_M}</option>";
                                    $municipios[$datos->Id_Estado][] = [
                                        'Id_Municipio' => $datos->Id_Municipio,
                                        'Descripcion_M' => $datos->Descripcion_M
                                    ];
                                }
                                ?>
                            </select>
                        </div>
                        <div class="me-3">
                            <label for="Parroquia_Vive">Parroquia de Ubicación:</label>
                            <select class="form-select mb-2" name="Select_Parroquia_Vive" id="Select_Parroquia_Vive">
                                <option value="">Seleccionar una Parroquia</option>
                                <?php
                                $parroquia = $conexion->query("SELECT * FROM parroquia ORDER BY Descripcion_P ASC");
                                $parroquias = [];
                                while ($datos = $parroquia->fetch_object()) {
                                    $selected = (isset($_POST['Select_Parroquia_Vive']) && $_POST['Select_Parroquia_Vive'] == $datos->Id_Parroquia) ? 'selected' : '';
                                    echo "<option value='{$datos->Id_Parroquia}' $selected>{$datos->Descripcion_P}</option>";
                                    $parroquias[$datos->Id_Municipios][] = [
                                        'Id_Parroquia' => $datos->Id_Parroquia,
                                        'Descripcion_P' => $datos->Descripcion_P
                                    ];
                                }
                                ?>
                            </select>
                        </div>
                        <div class="me-3">
                            <label for="Ciudad_Vive">Ciudad de Ubicación:</label>
                            <select class="form-select mb-2" name="Select_Ciudad_Vive" id="Select_Ciudad_Vive">
                                <option value="">Seleccionar una Ciudad</option>
                                <?php
                                $ciudad = $conexion->query("SELECT * FROM ciudad ORDER BY Descripcion_C ASC");
                                $ciudades = [];
                                while ($datos = $ciudad->fetch_object()) {
                                    $selected = (isset($_POST['Select_Ciudad_Vive']) && $_POST['Select_Ciudad_Vive'] == $datos->Id_Ciudad) ? 'selected' : '';
                                    echo "<option value='{$datos->Id_Ciudad}' $selected>{$datos->Descripcion_C}</option>";
                                    $ciudades[$datos->Id_Parroquias][] = [
                                        'Id_Ciudad' => $datos->Id_Ciudad,
                                        'Descripcion_C' => $datos->Descripcion_C
                                    ];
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
                            <input type="text" class="form-control" placeholder="Cedula Representante" name="CedulaRepresentante" readonly>
                        </div>

                        <div class="col-2">
                            <label for="ejemploNombreR" class="form-label"><u>Nombre:</u></label>
                            <input type="text" class="form-control" placeholder="Nombre del Representante" name="NombreRepresentante" value="<?php echo isset($_POST['NombreRepresentante']) ? $_POST['NombreRepresentante'] : ''; ?>" readonly>
                        </div>

                        <div class="col-2">
                            <label for="ejemploApellidoR" class="form-label"><u>Apellido:</u></label>
                            <input type="text" class="form-control" placeholder="Apellido del Representante" name="ApellidoRepresentante" value="<?php echo isset($_POST['ApellidoRepresentante']) ? $_POST['ApellidoRepresentante'] : ''; ?>" readonly>
                        </div>
                        <div class="col-2">
                            <label for="ejemploTelefono1" class="form-label"><u>Telefono N°1:</u></label>
                            <input type="text" class="form-control" placeholder="telefono del Representante" name="TelefonoRepresentante" value="<?php echo isset($_POST['TelefonoRepresentante']) ? $_POST['TelefonoRepresentante'] : ''; ?>" readonly>
                        </div>
                    </div>

                    <!-- Columna derecha: Donde trabaja -->
                    <h6><u>Donde trabaja:</u></h6>
                    <div class="d-flex pb-2 ">
                        <div class="me-3">
                            <label for="Pais_Trabaja">País de Ubicación:</label>
                            <select class="form-select mb-2" name="Sele_Pais_Trabaja" id="Sele_Pais_Trabaja">
                                <option value="">Seleccionar un País</option>
                                <?php
                                $pais = $conexion->query("SELECT * FROM pais ORDER BY Descripcion ASC");
                                while ($datos = $pais->fetch_object()) {
                                    if ($datos->Status == "Activo") {
                                        $selected = (isset($_POST['Sele_Pais_Trabaja']) && $_POST['Sele_Pais_Trabaja'] == $datos->Id_Pais) ? 'selected' : '';
                                        echo "<option value='{$datos->Id_Pais}' $selected>{$datos->Descripcion}</option>";
                                    }
                                }
                                ?>
                            </select>
                        </div>
                        <div class="me-3">

                            <label for="Estado_Trabaja">Estado de Ubicación:</label>
                            <select class="form-select mb-2" name="Select_Estado_Trabaja" id="Select_Estado_Trabaja">
                                <option value="">Seleccionar un Estado</option>
                                <?php
                                $estado = $conexion->query("SELECT * FROM estado ORDER BY Descripcion_E ASC");
                                $estados = [];
                                while ($datos = $estado->fetch_object()) {
                                    if ($datos->Status_E == "Activo") {
                                        $selected = (isset($_POST['Select_Estado_Trabaja']) && $_POST['Select_Estado_Trabaja'] == $datos->Id_Estados) ? 'selected' : '';
                                        echo "<option value='{$datos->Id_Estados}' $selected>{$datos->Descripcion_E}</option>";
                                        $estados[$datos->Id_Pais][] = [
                                            'Id_Estados' => $datos->Id_Estados,
                                            'Descripcion_E' => $datos->Descripcion_E
                                        ];
                                    }
                                }
                                ?>
                            </select>
                        </div>
                        <div class="me-3">
                            <label for="Municipio_Trabaja">Municipio de Ubicación:</label>
                            <select class="form-select mb-2" name="Select_Municipio_Trabaja" id="Select_Municipio_Trabaja">
                                <option value="">Seleccionar un Municipio</option>
                                <?php
                                $municipio = $conexion->query("SELECT * FROM municipio ORDER BY Descripcion_M ASC");
                                $municipios = [];
                                while ($datos = $municipio->fetch_object()) {
                                    $selected = (isset($_POST['Select_Municipio_Trabaja']) && $_POST['Select_Municipio_Trabaja'] == $datos->Id_Municipio) ? 'selected' : '';
                                    echo "<option value='{$datos->Id_Municipio}' $selected>{$datos->Descripcion_M}</option>";
                                    $municipios[$datos->Id_Estado][] = [
                                        'Id_Municipio' => $datos->Id_Municipio,
                                        'Descripcion_M' => $datos->Descripcion_M
                                    ];
                                }
                                ?>
                            </select>
                        </div>
                        <div class="me-3">
                            <label for="Parroquia_Trabaja">Parroquia de Ubicación:</label>
                            <select class="form-select mb-2" name="Select_Parroquia_Trabaja" id="Select_Parroquia_Trabaja">
                                <option value="">Seleccionar una Parroquia</option>
                                <?php
                                $parroquia = $conexion->query("SELECT * FROM parroquia ORDER BY Descripcion_P ASC");
                                $parroquias = [];
                                while ($datos = $parroquia->fetch_object()) {
                                    $selected = (isset($_POST['Select_Parroquia_Trabaja']) && $_POST['Select_Parroquia_Trabaja'] == $datos->Id_Parroquia) ? 'selected' : '';
                                    echo "<option value='{$datos->Id_Parroquia}' $selected>{$datos->Descripcion_P}</option>";
                                    $parroquias[$datos->Id_Municipios][] = [
                                        'Id_Parroquia' => $datos->Id_Parroquia,
                                        'Descripcion_P' => $datos->Descripcion_P
                                    ];
                                }
                                ?>
                            </select>
                        </div>
                        <div class="me-3">
                            <label for="Ciudad_Trabaja">Ciudad de Ubicación:</label>
                            <select class="form-select mb-2" name="Select_Ciudad_Trabaja" id="Select_Ciudad_Trabaja">
                                <option value="">Seleccionar una Ciudad</option>
                                <?php
                                $ciudad = $conexion->query("SELECT * FROM ciudad ORDER BY Descripcion_C ASC");
                                $ciudades = [];
                                while ($datos = $ciudad->fetch_object()) {
                                    $selected = (isset($_POST['Select_Ciudad_Trabaja']) && $_POST['Select_Ciudad_Trabaja'] == $datos->Id_Ciudad) ? 'selected' : '';
                                    echo "<option value='{$datos->Id_Ciudad}' $selected>{$datos->Descripcion_C}</option>";
                                    $ciudades[$datos->Id_Parroquias][] = [
                                        'Id_Ciudad' => $datos->Id_Ciudad,
                                        'Descripcion_C' => $datos->Descripcion_C
                                    ];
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
                            <input type="text" name="AlergicoMedicamento" class="form-control" id="AlergicoMedicamento" placeholder="Alergico al Medicamento" value="<?php echo isset($_POST['AlergicoMedicamento']) ? $_POST['AlergicoMedicamento'] : ''; ?>" readonly>
                        </div>

                        <div class="col-2">
                            <label for="AlergicoComida" class="form-label"><u>Alergico a Comidas:</u></label>
                            <input type="text" name="AlergicoComida" class="form-control" id="AlergicoComida" placeholder="Alergico a Comida" value="<?php echo isset($_POST['AlergicoComida']) ? $_POST['AlergicoComida'] : ''; ?>" readonly>
                        </div>

                        <div class="col-2">
                            <label for="Enfermedades" class="form-label"><u>Enfermedades:</u></label>
                            <input type="text" name="Enfermedades" class="form-control" id="Enfermedades" placeholder="Enfermedades" value="<?php echo isset($_POST['Enfermedades']) ? $_POST['Enfermedades'] : ''; ?>" readonly>
                        </div>
                    </div>

                    <div class="d-grid gap-2 d-md-block mt-3">
                        <button type="submit" class="btn btn-primary me-md-2" name="btnAgregar" value="ok">Ingresar</button>
                        <a href="../Lista_Inscripcion.php" type="button" class="btn btn-secondary me-md-2">Cancelar</a>
                    </div>
                </form>
            </div>

        </div>
    </div>

    <!-- Modal para seleccionar cédula -->
    <div class="modal fade" id="cedulaModal" tabindex="-1" aria-labelledby="cedulaModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="cedulaModalLabel">Seleccionar Cédula</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="text" id="searchCedula" class="form-control mb-3" placeholder="Buscar cédula...">
                    <ul id="cedulaList" class="list-group">
                    </ul>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        function cargarDatosPorCedula() {
            const cedula = document.getElementById('CedulaEstudiantil').value;

            if (cedula) {
                fetch(`../inscripcion/buscarPorCedula.php?cedula=${cedula}`)
                    .then(response => response.json())
                    .then(data => {
                        console.log('Datos obtenidos:', data); // Depuración
                        if (data) {
                            // Llenar el campo oculto con el Id_Estudiante
                            document.querySelector("input[name='Id_Estudiante']").value = data.Id_Estudiante || '';
                            // Llenar los campos del estudiante
                            document.querySelector("input[name='NombreEstudiante']").value = data.NombreEstudiante || '';
                            document.querySelector("input[name='ApellidoEstudiante']").value = data.ApellidoEstudiante || '';
                            document.querySelector("select[name='Sele_Sexo']").value = data.Sexo || '';
                            document.querySelector("input[name='Fnacimiento']").value = data.FechaNacimiento || '';
                            document.querySelector("input[name='Estatura']").value = data.Estatura || '';
                            document.querySelector("input[name='Peso']").value = data.Peso || '';
                            document.querySelector("input[name='TallaCamisa']").value = data.TallaCamisa || '';
                            document.querySelector("input[name='TallaCalzado']").value = data.TallaCalzado || '';
                            document.querySelector("input[name='TallaPantalon']").value = data.TallaPantalon || '';
                            document.querySelector("input[name='AlergicoMedicamento']").value = data.AlergicoMedicamento || '';
                            document.querySelector("input[name='AlergicoComida']").value = data.AlergicoComida || '';
                            document.querySelector("input[name='Enfermedades']").value = data.Enfermedades || '';

                            // Llenar los campos del representante
                            document.querySelector("input[name='CedulaRepresentante']").value = data.CedulaRepresentante || '';
                            document.querySelector("input[name='NombreRepresentante']").value = data.NombreRepresentante || '';
                            document.querySelector("input[name='ApellidoRepresentante']").value = data.ApellidoRepresentante || '';
                            document.querySelector("input[name='TelefonoRepresentante']").value = data.TelefonoRepresentante || '';

                            // Llenar los campos de ubicación (lugar de nacimiento, donde vive, donde trabaja)
                            seleccionarOpcionPorTexto("Sele_Pais_Nacimiento", data.PaisNacimiento);
                            seleccionarOpcionPorTexto("Select_Estado_Nacimiento", data.EstadoNacimiento);
                            seleccionarOpcionPorTexto("Select_Municipio_Nacimiento", data.MunicipioNacimiento);
                            seleccionarOpcionPorTexto("Select_Parroquia_Nacimiento", data.ParroquiaNacimiento);
                            seleccionarOpcionPorTexto("Select_Ciudad_Nacimiento", data.CiudadNacimiento);

                            seleccionarOpcionPorTexto("Sele_Pais_Vive", data.PaisVive);
                            seleccionarOpcionPorTexto("Select_Estado_Vive", data.EstadoVive);
                            seleccionarOpcionPorTexto("Select_Municipio_Vive", data.MunicipioVive);
                            seleccionarOpcionPorTexto("Select_Parroquia_Vive", data.ParroquiaVive);
                            seleccionarOpcionPorTexto("Select_Ciudad_Vive", data.CiudadVive);

                            seleccionarOpcionPorTexto("Sele_Pais_Trabaja", data.PaisTrabajo);
                            seleccionarOpcionPorTexto("Select_Estado_Trabaja", data.EstadoTrabajo);
                            seleccionarOpcionPorTexto("Select_Municipio_Trabaja", data.MunicipioTrabajo);
                            seleccionarOpcionPorTexto("Select_Parroquia_Trabaja", data.ParroquiaTrabajo);
                            seleccionarOpcionPorTexto("Select_Ciudad_Trabaja", data.CiudadTrabajo);

                        } else {
                            alert('No se encontraron datos para la cédula proporcionada.');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                    });
            } else {
                alert('Por favor, ingrese una cédula.');
            }
        }

        // Función para seleccionar una opción en un select por su texto
        function seleccionarOpcionPorTexto(selectName, texto) {
            return new Promise((resolve) => {
                const select = document.querySelector(`select[name='${selectName}']`);
                if (select) {
                    for (let i = 0; i < select.options.length; i++) {
                        if (select.options[i].text === texto) {
                            select.selectedIndex = i;
                            // Disparar el evento 'change' para actualizar los selects dependientes
                            select.dispatchEvent(new Event('change'));
                            resolve();
                            break;
                        }
                    }
                }
            });
        }
    </script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const cedulaModal = document.getElementById('cedulaModal');
            const cedulaList = document.getElementById('cedulaList');
            const searchCedula = document.getElementById('searchCedula');
            const cedulaInput = document.getElementById('CedulaEstudiantil');

            // Función para cargar las cédulas, nombres y apellidos en el modal
            function cargarCedulas() {
                fetch('../inscripcion/obtenerCedulaEstudiantil.php') // Endpoint para obtener las cédulas, nombres y apellidos
                    .then(response => response.json())
                    .then(data => {
                        cedulaList.innerHTML = ''; // Limpiar la lista
                        data.forEach(estudiante => {
                            const li = document.createElement('li');
                            li.className = 'list-group-item';
                            li.textContent = `${estudiante.Cedula} - ${estudiante.Nombre} ${estudiante.Apellido}`;
                            li.style.cursor = 'pointer';
                            li.addEventListener('click', () => {
                                cedulaInput.value = estudiante.Cedula; // Llenar el campo de cédula
                                cargarDatosPorCedula(); // Cargar los datos
                                bootstrap.Modal.getInstance(cedulaModal).hide(); // Cerrar el modal
                            });
                            cedulaList.appendChild(li);
                        });
                    })
                    .catch(error => {
                        console.error('Error al cargar las cédulas:', error);
                    });
            }

            // Cargar las cédulas, nombres y apellidos cuando se abra el modal
            cedulaModal.addEventListener('show.bs.modal', cargarCedulas);

            // Buscar cédulas, nombres y apellidos mientras se escribe
            searchCedula.addEventListener('input', function() {
                const searchTerm = this.value.toLowerCase();
                const items = cedulaList.getElementsByTagName('li');
                Array.from(items).forEach(item => {
                    const texto = item.textContent.toLowerCase();
                    if (texto.includes(searchTerm)) {
                        item.style.display = 'block';
                    } else {
                        item.style.display = 'none';
                    }
                });
            });
        });
    </script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const btnBuscarCedula = document.getElementById('btnBuscarCedula');
            const cedulaInput = document.getElementById('CedulaEstudiantil');

            // Función para cambiar el botón a "Cancelar Cédula"
            function cambiarBotonACancelar() {
                btnBuscarCedula.textContent = 'Cancelar Cédula';
                btnBuscarCedula.removeAttribute('data-bs-toggle');
                btnBuscarCedula.removeAttribute('data-bs-target');
                btnBuscarCedula.onclick = function() {
                    location.reload(); // Recargar la página
                };
            }

            // Función para cambiar el botón a "Buscar Cédula"
            function cambiarBotonABuscar() {
                btnBuscarCedula.textContent = 'Buscar Cédula';
                btnBuscarCedula.setAttribute('data-bs-toggle', 'modal');
                btnBuscarCedula.setAttribute('data-bs-target', '#cedulaModal');
                btnBuscarCedula.onclick = null;
            }

            // Evento para cambiar el botón cuando se carga la cédula
            cedulaInput.addEventListener('change', function() {
                if (this.value) {
                    cambiarBotonACancelar();
                } else {
                    cambiarBotonABuscar();
                }
            });

            // Evento para cambiar el botón cuando se carga la cédula desde el modal
            document.getElementById('cedulaList').addEventListener('click', function(event) {
                if (event.target.tagName === 'LI') {
                    cambiarBotonACancelar();
                }
            });
        });
    </script>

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