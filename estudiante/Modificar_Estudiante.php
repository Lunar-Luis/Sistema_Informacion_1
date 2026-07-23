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
                    <span class="navbar-brand mb-1 h6">Personas / Modificar Estudiante</span>
                </div>
            </nav>
            <div class="col-12 p-4">
                <form method="post">
                    <?php
                    include "../conexion/conexion.php";
                    include "../estudiante/Controlador_Estudiante.php";

                    $id = (int) ($_GET["id"] ?? 0);
                    $result = $conexion->query("SELECT *
                    FROM estudiante
                    INNER JOIN persona ON estudiante.Id_Persona = persona.Id_Persona
                    WHERE Id_Estudiante = $id");

                    $datos = $result->fetch_object();
                    ?>
                    <!---->

                    <div class="row g-3 pb-2 border-bottom border-info">
                        <div class="col-2 ">
                            <label for="ejemploid" class="form-label"><u>ID:</u></label>
                            <input type="text" class="form-control" name="IdEstudiante" value="<?= $datos->Id_Estudiante ?>" readonly>
                        </div>
                        <div class="col-3">
                            <label for="ejemploCedula" class="form-label"><u>Cedula:</u></label>
                            <div class="input-group">
                                <input type="text" class="form-control" placeholder="Cedula del Estudiante" name="CedulaEstudiante" id="CedulaEstudiante" value="<?= $datos->Cedula ?>" readonly>
                            </div>
                        </div>
                        <div class="col-2">
                            <label for="ejemploEstudianteC" class="form-label"><u>Cedula Estudiantel:</u></label>
                            <input type="text" class="form-control" placeholder="Cedula Estudiantil" name="CedulaEstudiantil" value="<?= $datos->CedulaEstudiantil ?>" readonly>
                        </div>
                        <div class="col-2">
                            <label for="ejemploEstudianteN" class="form-label"><u>Nombre:</u></label>
                            <input type="text" class="form-control" placeholder="Nombre del Estudiante" name="NombreEstudiante" value="<?= $datos->Nombre ?>" readonly>
                        </div>
                        <div class="col-2">
                            <label for="ejemploEstudianteA" class="form-label"><u>Apellido:</u></label>
                            <input type="text" class="form-control" placeholder="Apellido del Estudiante" name="ApellidoEstudiante" value="<?= $datos->Apellido ?>" readonly>
                        </div>
                    </div>


                    <div class="d-flex pb-2 border-bottom border-info">
                        <div class="me-3">
                            <label for="ejemploPartidaN" class="form-label"><u>Partida de Nacimiento:</u></label>
                            <input type="text" class="form-control" placeholder="Partida de Nacimiento" name="PartidaNacimiento" value="<?= $datos->NoPartidaNacimiento ?>" required>
                        </div>
                        <div class="me-3">
                            <label for="Sexo"><u>Sexo:</u></label>
                            <select class="form-select mb-2" name="Sele_Sexo">
                                <option value="Masculino" <?php if ($datos->Sexo == "Masculino") echo 'selected'; ?>>Masculino</option>
                                <option value="Femenino" <?php if ($datos->Sexo == "Femenino") echo 'selected'; ?>>Femenino</option>
                            </select>
                        </div>
                        <div class="me-3 col_one_third col_last c-azul">
                            <label for="Fnacimiento" class="form-label d-block mb-2"><u>Fecha de nacimiento:</u></label>
                            <input type="date" id="Fnacimiento" name="Fnacimiento" class="sm-form-control" value="<?= $datos->FechaNacimiento ?>">
                        </div>
                        <div class="me-3">
                            <label for="conquienvive"><u>Con quien vive:</u></label>
                            <select class="form-select mb-2" name="Sele_con_quien_vive">
                                <option value="">Seleccionar Persona</option>
                                <?php
                                // Obtener el representante actual del estudiante
                                $result100 = $conexion->query("
                                    SELECT p.Cedula, p.Nombre, p.Apellido, pr.Id_Padre
                                    FROM padremadrerepresentante pr
                                    JOIN persona p ON pr.Id_Persona = p.Id_Persona
                                    JOIN estudiante e ON pr.Id_Padre = e.ConQuienVive
                                    WHERE e.Id_Estudiante = $id
                                ");
                                $datos100 = $result100->fetch_object();

                                // Obtener todos los representantes disponibles
                                $Convive = $conexion->query("  
                                    SELECT p.Cedula, p.Nombre, p.Apellido, pr.Id_Padre   
                                    FROM padremadrerepresentante pr   
                                    JOIN persona p ON pr.Id_Persona = p.Id_Persona   
                                    ORDER BY pr.Id_Padre ASC  
                                ");

                                // Mostrar las opciones
                                while ($datos30 = $Convive->fetch_object()) {
                                    $selected = ($datos100 && $datos30->Id_Padre == $datos100->Id_Padre) ? 'selected' : '';
                                    echo "<option value='{$datos30->Id_Padre}' $selected>{$datos30->Nombre} {$datos30->Apellido} (Cédula: {$datos30->Cedula})</option>";
                                }
                                ?>
                            </select>
                        </div>
                    </div>


                    <!---->
                    <h6><u>Donde vive:</u></h6>
                    <div class="d-flex pb-2 border-bottom border-info">
                        <?php
                        // Consulta para DireccionVive
                        $resultVive = $conexion->query("SELECT
                            persona.*,
                            estudiante.*,
                            ciudad_vive.Descripcion_C AS ciudad_vive_Descripcion_C,
                            pais.Id_Pais AS Id_Pais,
                            estado.Id_Estados AS Id_Estado,
                            municipio.Id_Municipio AS Id_Municipios,
                            parroquia.Id_Parroquia AS Id_Parroquias
                            FROM estudiante
                            INNER JOIN persona ON estudiante.Id_Persona = persona.Id_Persona
                            INNER JOIN ciudad AS ciudad_vive ON persona.DireccionVive = ciudad_vive.Id_Ciudad
                            INNER JOIN parroquia ON ciudad_vive.Id_Parroquias = parroquia.Id_Parroquia
                            INNER JOIN municipio ON parroquia.Id_Municipios = municipio.Id_Municipio
                            INNER JOIN estado ON municipio.Id_Estado = estado.Id_Estados
                            INNER JOIN pais ON estado.Id_Pais = pais.Id_Pais
                            WHERE Id_Estudiante = $id"); // Consulta para DireccionVive
                        $datosVive = $resultVive->fetch_object();
                        ?>

                        <!-- Columna izquierda: Donde vive -->
                        <div class="me-3">
                            <label for="Pais_Vive">País de Ubicación:</label>
                            <select class="form-select mb-2" name="Sele_Pais_Vive" id="Sele_Pais_Vive" disabled>
                                <?php
                                $result1 = $conexion->query(" SELECT * from pais where Id_Pais = $datosVive->Id_Pais");
                                $datos1 = $result1->fetch_object();
                                ?>
                                <option selected value="<?= $datos1->Id_Pais ?>"><?= $datos1->Descripcion ?></option>
                                <?php
                                $pais1 = $conexion->query("select * from pais ORDER BY Descripcion ASC");
                                while ($datos2 = $pais1->fetch_object()) {
                                    if ($datos2->Status == "Activo" && ($datos2->Id_Pais != $datos1->Id_Pais)) {
                                ?>
                                        <option value="<?= $datos2->Id_Pais ?>"><?= $datos2->Descripcion ?></option>
                                <?php
                                    }
                                }
                                ?>
                            </select>
                        </div>
                        <div class="me-3">
                            <label for="Estado_Vive">Estado de Ubicación:</label>
                            <select class="form-select mb-2" name="Select_Estado_Vive" id="Select_Estado_Vive" disabled>
                                <?php
                                $result2 = $conexion->query("SELECT * from estado where Id_Estados= $datosVive->Id_Estado");
                                $datos3 = $result2->fetch_object();
                                ?>
                                <option selected value="<?= $datos3->Id_Estados ?>"><?= $datos3->Descripcion_E ?></option>
                                <?php
                                $estado1 = $conexion->query("SELECT * FROM estado ORDER BY Descripcion_E ASC");
                                $estados1 = [];
                                while ($datos4 = $estado1->fetch_object()) {
                                    if ($datos4->Status_E == "Activo") {
                                        $estados1[$datos4->Id_Pais][] = [
                                            'Id_Estados' => $datos4->Id_Estados,
                                            'Descripcion_E' => $datos4->Descripcion_E
                                        ];
                                    }
                                }
                                ?>
                            </select>
                        </div>
                        <div class="me-3">
                            <label for="Municipio_Vive">Municipio de Ubicación:</label>
                            <select class="form-select mb-2" name="Select_Municipio_Vive" id="Select_Municipio_Vive" disabled>
                                <?php
                                $result3 = $conexion->query("SELECT * from municipio where Id_Municipio= $datosVive->Id_Municipios");
                                $datos5 = $result3->fetch_object();
                                ?>
                                <option selected value="<?= $datos5->Id_Municipio ?>"><?= $datos5->Descripcion_M ?></option>
                                <?php
                                $municipio1 = $conexion->query("SELECT * FROM municipio ORDER BY Descripcion_M ASC");
                                $municipios1 = [];
                                while ($datos6 = $municipio1->fetch_object()) {
                                    $municipios1[$datos6->Id_Estado][] = [
                                        'Id_Municipio' => $datos6->Id_Municipio,
                                        'Descripcion_M' => $datos6->Descripcion_M
                                    ];
                                }
                                ?>
                            </select>
                        </div>
                        <div class="me-3">
                            <label for="Parroquia_Vive">Parroquia de Ubicación:</label>
                            <select class="form-select mb-2" name="Select_Parroquia_Vive" id="Select_Parroquia_Vive" disabled>
                                <?php
                                $result4 = $conexion->query("SELECT * from parroquia where Id_Parroquia= $datosVive->Id_Parroquias");
                                $datos7 = $result4->fetch_object();
                                ?>
                                <option selected value="<?= $datos7->Id_Parroquia ?>"><?= $datos7->Descripcion_P ?></option>
                                <?php
                                $parroquia1 = $conexion->query("SELECT * FROM parroquia ORDER BY Descripcion_P ASC");
                                $parroquias1 = [];
                                while ($datos8 = $parroquia1->fetch_object()) {
                                    $parroquias1[$datos8->Id_Municipios][] = [
                                        'Id_Parroquia' => $datos8->Id_Parroquia,
                                        'Descripcion_P' => $datos8->Descripcion_P
                                    ];
                                }
                                ?>
                            </select>
                        </div>
                        <div class="me-3">
                            <label for="Ciudad_Vive">Ciudad de Ubicación:</label>
                            <select class="form-select mb-2" name="Select_Ciudad_Vive" id="Select_Ciudad_Vive" disabled>
                                <?php
                                $result5 = $conexion->query("SELECT * FROM ciudad WHERE Id_Ciudad = $datosVive->DireccionVive");
                                $datos9 = $result5->fetch_object();
                                ?>
                                <option selected value="<?= $datos9->Id_Ciudad ?>"><?= $datos9->Descripcion_C ?></option>
                                <?php
                                $ciudad1 = $conexion->query("SELECT * FROM ciudad ORDER BY Descripcion_C ASC");
                                $ciudades1 = [];
                                while ($datos10 = $ciudad1->fetch_object()) {
                                    $ciudades1[$datos10->Id_Parroquias][] = [
                                        'Id_Ciudad' => $datos10->Id_Ciudad,
                                        'Descripcion_C' => $datos10->Descripcion_C
                                    ];
                                }
                                ?>
                            </select>
                        </div>
                    </div>

                    <!-- Columna derecha: Donde Nacio -->
                    <h6><u>Lugar de Nacimiento:</u></h6>
                    <div class="d-flex pb-2 border-bottom border-info">
                        <?php
                        // Consulta para LugarNacimiento    
                        $resultNacio = $conexion->query("SELECT
                                    persona.*,
                                    estudiante.*,
                                    ciudad_Nacimiento.Descripcion_C AS ciudad_Nacimiento_Descripcion_C,
                                    pais.Id_Pais AS Id_Pais_Nacimiento,  -- Alias para evitar ambigüedad
                                    estado.Id_Estados AS Id_Estado_Nacimiento, -- Alias para evitar ambigüedad
                                    municipio.Id_Municipio AS Id_Municipios_Nacimientoo, -- Alias para evitar ambigüedad
                                    parroquia.Id_Parroquia AS Id_Parroquias_Nacimiento -- Alias para evitar ambigüedad
                                    FROM estudiante
                                    INNER JOIN persona ON estudiante.Id_Persona = persona.Id_Persona
                                    INNER JOIN ciudad AS ciudad_Nacimiento ON estudiante.LugarNacimiento = ciudad_Nacimiento.Id_Ciudad
                                    INNER JOIN parroquia ON ciudad_Nacimiento.Id_Parroquias = parroquia.Id_Parroquia
                                    INNER JOIN municipio ON parroquia.Id_Municipios = municipio.Id_Municipio
                                    INNER JOIN estado ON municipio.Id_Estado = estado.Id_Estados
                                    INNER JOIN pais ON estado.Id_Pais = pais.Id_Pais
                                    WHERE Id_Estudiante = $id"); // La consulta para LugarNacimiento
                        $datosNacio = $resultNacio->fetch_object();
                        ?>
                        <div class="me-3">
                            <label for="Pais_Nacimiento">País de Ubicación:</label>
                            <select class="form-select mb-2" name="Sele_Pais_Nacimiento" id="Sele_Pais_Nacimiento">
                                <?php
                                $result6 = $conexion->query(" select * from pais where Id_Pais = $datosNacio->Id_Pais_Nacimiento");
                                $datos11 = $result6->fetch_object();
                                ?>
                                <option selected value="<?= $datos11->Id_Pais ?>"><?= $datos11->Descripcion ?></option>
                                <?php
                                $pais2 = $conexion->query("select * from pais ORDER BY Descripcion ASC");
                                while ($datos12 = $pais2->fetch_object()) {
                                    if ($datos12->Status == "Activo" && ($datos12->Id_Pais != $datos11->Id_Pais)) {
                                ?>
                                        <option value="<?= $datos12->Id_Pais ?>"><?= $datos12->Descripcion ?></option>
                                <?php
                                    }
                                }
                                ?>
                            </select>
                        </div>
                        <div class="me-3">
                            <label for="Estado_Nacimiento">Estado de Ubicación:</label>
                            <select class="form-select mb-2" name="Select_Estado_Nacimiento" id="Select_Estado_Nacimiento">
                                <?php
                                $result7 = $conexion->query("SELECT * from estado where Id_Estados= $datosNacio->Id_Estado_Nacimiento");
                                $datos13 = $result7->fetch_object();
                                ?>
                                <option selected value="<?= $datos13->Id_Estados ?>"><?= $datos13->Descripcion_E ?></option>
                                <?php
                                $estado2 = $conexion->query("SELECT * FROM estado ORDER BY Descripcion_E ASC");
                                $estados2 = [];
                                while ($datos14 = $estado2->fetch_object()) {
                                    if ($datos14->Status_E == "Activo") {
                                        $estados2[$datos14->Id_Pais][] = [
                                            'Id_Estados' => $datos14->Id_Estados,
                                            'Descripcion_E' => $datos14->Descripcion_E
                                        ];
                                    }
                                }
                                ?>
                            </select>
                        </div>
                        <div class="me-3">
                            <label for="Municipio_Nacimiento">Municipio de Ubicación:</label>
                            <select class="form-select mb-2" name="Select_Municipio_Nacimiento" id="Select_Municipio_Nacimiento">
                                <?php
                                $result8 = $conexion->query("SELECT * from municipio where Id_Municipio= $datosNacio->Id_Municipios_Nacimientoo");
                                $datos15 = $result8->fetch_object();
                                ?>
                                <option selected value="<?= $datos15->Id_Municipio ?>"><?= $datos15->Descripcion_M ?></option>
                                <?php
                                $municipio2 = $conexion->query("SELECT * FROM municipio ORDER BY Descripcion_M ASC");
                                $municipios2 = [];
                                while ($datos16 = $municipio2->fetch_object()) {
                                    $municipios2[$datos16->Id_Estado][] = [
                                        'Id_Municipio' => $datos16->Id_Municipio,
                                        'Descripcion_M' => $datos16->Descripcion_M
                                    ];
                                }
                                ?>
                            </select>
                        </div>
                        <div class="me-3">
                            <label for="Parroquia_Nacimiento">Parroquia de Ubicación:</label>
                            <select class="form-select mb-2" name="Select_Parroquia_Nacimiento" id="Select_Parroquia_Nacimiento">
                                <?php
                                $result9 = $conexion->query("SELECT * from parroquia where Id_Parroquia= $datosNacio->Id_Parroquias_Nacimiento");
                                $datos17 = $result9->fetch_object();
                                ?>
                                <option selected value="<?= $datos17->Id_Parroquia ?>"><?= $datos17->Descripcion_P ?></option>
                                <?php
                                $parroquia2 = $conexion->query("SELECT * FROM parroquia ORDER BY Descripcion_P ASC");
                                $parroquias2 = [];
                                while ($datos18 = $parroquia2->fetch_object()) {
                                    $parroquias2[$datos18->Id_Municipios][] = [
                                        'Id_Parroquia' => $datos18->Id_Parroquia,
                                        'Descripcion_P' => $datos18->Descripcion_P
                                    ];
                                }
                                ?>
                            </select>
                        </div>
                        <div class="me-3">
                            <label for="Ciudad_Nacimiento">Ciudad de Ubicación:</label>
                            <select class="form-select mb-2" name="Select_Ciudad_Nacimiento" id="Select_Ciudad_Nacimiento">
                                <?php
                                $result10 = $conexion->query("SELECT * FROM ciudad WHERE Id_Ciudad = $datosNacio->LugarNacimiento");
                                $datos19 = $result10->fetch_object();
                                ?>
                                <option selected value="<?= $datos19->Id_Ciudad ?>"><?= $datos19->Descripcion_C ?></option>
                                <?php
                                $ciudad2 = $conexion->query("SELECT * FROM ciudad ORDER BY Descripcion_C ASC");
                                $ciudades2 = [];
                                while ($datos20 = $ciudad2->fetch_object()) {
                                    $ciudades2[$datos20->Id_Parroquias][] = [
                                        'Id_Ciudad' => $datos20->Id_Ciudad,
                                        'Descripcion_C' => $datos20->Descripcion_C
                                    ];
                                }
                                ?>
                            </select>
                        </div>
                    </div>

                    <div class="row g-3 pb-2 border-bottom border-info align-items-center">
                        <div class="col-2">
                            <label for="ejemploTelefono1" class="form-label"><u>Telefono N°1:</u></label>
                            <input type="text" class="form-control" placeholder="telefono del estudiante" name="Telefonoestudiantil" value="<?= $datos->Telefono1 ?>" readonly>
                        </div>
                        <div class="col-2">
                            <label for="ejemploTelefonoE" class="form-label"><u>Telefono de Emergencia:</u></label>
                            <input type="text" class="form-control" placeholder="Telefono de Emergencia" name="TelefonoEmergencia" value="<?= $datos->TelefonoEmergencia ?>" required>
                        </div>
                        <div class="col-1">
                            <label for="ejemploCorreo" class="form-label"><u>Correo:</u></label>
                            <input type="text" class="form-control" placeholder="Correo electronico" name="CorreoEstudiante" value="<?= $datos->CorreoElectronico ?>" readonly>
                        </div>
                        <div class="col-auto">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="opcionMedicamento" id="AM1" value="Si"> <label class="form-check-label" for="AM1">
                                    Si
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="opcionMedicamento" id="AM2" value="No"> <label class="form-check-label" for="AM2">
                                    No
                                </label>
                            </div>
                        </div>
                        <div class="col-2">
                            <label for="AlergicoMedicamento" class="form-label"><u>Alergico a Medicamentos:</u></label>
                            <input type="text" name="AlergicoMedicamento" class="form-control" id="AlergicoMedicamento" placeholder="Alergico al Medicamento" value="<?= $datos->AlergicoMedicamento ?>" required>
                        </div>

                        <div class="col-auto">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="opcionComida" id="AC1" value="Si"> <label class="form-check-label" for="AC1">
                                    Si
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="opcionComida" id="AC2" value="No"> <label class="form-check-label" for="AC2">
                                    No
                                </label>
                            </div>
                        </div>
                        <div class="col-2">
                            <label for="AlergicoComida" class="form-label"><u>Alergico a Comidas:</u></label>
                            <input type="text" name="AlergicoComida" class="form-control" id="AlergicoComida" placeholder="Alergico a Comida" value="<?= $datos->AlergicoComida ?>" required>
                        </div>

                        <div class="col-auto">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="opcionEnfermedades" id="AE1" value="Si"> <label class="form-check-label" for="AE1">
                                    Si
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="opcionEnfermedades" id="AE2" value="No"> <label class="form-check-label" for="AE2">
                                    No
                                </label>
                            </div>
                        </div>
                        <div class="col-1">
                            <label for="Enfermedades" class="form-label"><u>Enfermedades:</u></label>
                            <input type="text" name="Enfermedades" class="form-control" id="Enfermedades" placeholder="Enfermedades" value="<?= $datos->Enfermedades ?>" required>
                        </div>
                    </div>

                    <div class="row g-3 pb-2 border-bottom border-info align-items-center">
                        
                        <div class="col-2">
                            <label for="ejemploEstatura" class="form-label"><u>Estatura(cm):</u></label>
                            <input type="text" class="form-control" placeholder="Estatura del Estudiante" name="Estatura" value="<?= $datos->Estatura ?>">
                        </div>
                        <div class="col-2">
                            <label for="ejemploPeso" class="form-label"><u>Peso (kg):</u></label>
                            <input type="text" class="form-control" placeholder="Peso del Estudiante" name="Peso" value="<?= $datos->Peso ?>">
                        </div>
                        <div class="col-2">
                            <label for="ejemploTallaCamisa" class="form-label"><u>Talla de la Camisa (cm):</u></label>
                            <input type="text" class="form-control" placeholder="Talla de la Camisa" name="TallaCamisa" value="<?= $datos->TallaCamisa ?>">
                        </div>
                        <div class="col-2">
                            <label for="ejemploTallaCalzado" class="form-label"><u>Talla del Calzado (cm):</u></label>
                            <input type="text" class="form-control" placeholder="Talla del Calzado" name="TallaCalzado" value="<?= $datos->TallaCalzado ?>">
                        </div>
                        <div class="col-2">
                            <label for="ejemploTallaPantalon" class="form-label"><u>Talla del Pantalon (cm):</u></label>
                            <input type="text" class="form-control" placeholder="Talla del Pantalon" name="TallaPantalon" value="<?= $datos->TallaPantalon ?>">
                        </div>
                    </div>
                    <div class="d-flex pb-2">
                        <div class="me-3">
                            <label for="estatus">Estatus:</label>
                            <select class="form-select mb-2" name="estatus" diasbled>
                                <option value="Activo" <?php if ($datos->Status == "Activo") echo 'selected'; ?>>Activo</option>
                                <option value="Inactivo" <?php if ($datos->Status == "Inactivo") echo 'selected'; ?>>Inactivo</option>
                            </select>
                        </div>
                    </div>


                    <div class="d-grid gap-2 d-md-block mt-3">
                        <button type="submit" class="btn btn-primary me-md-2" name="btnModificar" value="ok">Modificar</button>
                        <a href="../Lista_Estudiante.php" type="button" class="btn btn-secondary me-md-2">Cancelar</a>
                    </div>
                </form>
            </div>

        </div>
    </div>

    <script>
        const estadosPorPais = <?php echo json_encode($estados1); ?>; // Datos de estados en objeto JS para "Donde vive"
        const municipiosPorEstado = <?php echo json_encode($municipios1); ?>; // Datos de municipios en objeto JS para "Donde vive"
        const parroquiasPorMunicipio = <?php echo json_encode($parroquias1); ?>; // Datos de parroquias en objeto JS para "Donde vive"
        const ciudadesPorParroquia = <?php echo json_encode($ciudades1); ?>; // Datos de ciudades en objeto JS para "Donde vive"

        const estadosPorPaisNacimiento = <?php echo json_encode($estados2); ?>; // Datos de estados en objeto JS para "Lugar de Nacimiento"
        const municipiosPorEstadoNacimiento = <?php echo json_encode($municipios2); ?>; // Datos de municipios en objeto JS para "Lugar de Nacimiento"
        const parroquiasPorMunicipioNacimiento = <?php echo json_encode($parroquias2); ?>; // Datos de parroquias en objeto JS para "Lugar de Nacimiento"
        const ciudadesPorParroquiaNacimiento = <?php echo json_encode($ciudades2); ?>; // Datos de ciudades en objeto JS para "Lugar de Nacimiento"

        document.addEventListener("DOMContentLoaded", function() {
            // Selectores para "Donde vive"
            const selectPaisVive = document.querySelector("select[name='Sele_Pais_Vive']");
            const selectEstadoVive = document.querySelector("select[name='Select_Estado_Vive']");
            const selectMunicipioVive = document.querySelector("select[name='Select_Municipio_Vive']");
            const selectParroquiaVive = document.querySelector("select[name='Select_Parroquia_Vive']");
            const selectCiudadVive = document.querySelector("select[name='Select_Ciudad_Vive']");

            // Selectores para "Lugar de Nacimiento"
            const selectPaisNacimiento = document.querySelector("select[name='Sele_Pais_Nacimiento']");
            const selectEstadoNacimiento = document.querySelector("select[name='Select_Estado_Nacimiento']");
            const selectMunicipioNacimiento = document.querySelector("select[name='Select_Municipio_Nacimiento']");
            const selectParroquiaNacimiento = document.querySelector("select[name='Select_Parroquia_Nacimiento']");
            const selectCiudadNacimiento = document.querySelector("select[name='Select_Ciudad_Nacimiento']");

            // Variables que nos ayudaran con la carga de los datos para "Donde vive"
            const CiudadPaisIdVive = <?php echo $datosVive->Id_Pais; ?>;
            const CiudadEstadoIdVive = <?php echo $datosVive->Id_Estado; ?>;
            const CiudadMunicipioIdVive = <?php echo $datosVive->Id_Municipios; ?>;
            const CiudadParroquiaIdVive = <?php echo $datosVive->Id_Parroquias; ?>;
            const CiudadIdVive = <?php echo $datosVive->DireccionVive; ?>;

            // Variables que nos ayudaran con la carga de los datos para "Lugar de Nacimiento"
            const CiudadPaisIdNacimiento = <?php echo $datosNacio->Id_Pais_Nacimiento; ?>;
            const CiudadEstadoIdNacimiento = <?php echo $datosNacio->Id_Estado_Nacimiento; ?>;
            const CiudadMunicipioIdNacimiento = <?php echo $datosNacio->Id_Municipios_Nacimientoo; ?>;
            const CiudadParroquiaIdNacimiento = <?php echo $datosNacio->Id_Parroquias_Nacimiento; ?>;
            const CiudadIdNacimiento = <?php echo $datosNacio->LugarNacimiento; ?>;

            // Carga inicial para "Donde vive"
            selectPaisVive.value = CiudadPaisIdVive;
            cargarEstados(CiudadPaisIdVive, CiudadEstadoIdVive, selectEstadoVive, estadosPorPais);
            cargarMunicipios(CiudadEstadoIdVive, CiudadMunicipioIdVive, selectMunicipioVive, municipiosPorEstado);
            cargarParroquias(CiudadMunicipioIdVive, CiudadParroquiaIdVive, selectParroquiaVive, parroquiasPorMunicipio);
            cargarCiudades(CiudadParroquiaIdVive, CiudadIdVive, selectCiudadVive, ciudadesPorParroquia);

            // Carga inicial para "Lugar de Nacimiento"
            selectPaisNacimiento.value = CiudadPaisIdNacimiento;
            cargarEstados(CiudadPaisIdNacimiento, CiudadEstadoIdNacimiento, selectEstadoNacimiento, estadosPorPaisNacimiento);
            cargarMunicipios(CiudadEstadoIdNacimiento, CiudadMunicipioIdNacimiento, selectMunicipioNacimiento, municipiosPorEstadoNacimiento);
            cargarParroquias(CiudadMunicipioIdNacimiento, CiudadParroquiaIdNacimiento, selectParroquiaNacimiento, parroquiasPorMunicipioNacimiento);
            cargarCiudades(CiudadParroquiaIdNacimiento, CiudadIdNacimiento, selectCiudadNacimiento, ciudadesPorParroquiaNacimiento);

            // Eventos para "Donde vive"
            selectPaisVive.addEventListener("change", function() {
                const paisId = this.value;
                cargarEstados(paisId, null, selectEstadoVive, estadosPorPais);
                selectMunicipioVive.innerHTML = '<option value="">Seleccionar un Municipio</option>';
                selectParroquiaVive.innerHTML = '<option value="">Seleccionar una Parroquia</option>';
                selectCiudadVive.innerHTML = '<option value="">Seleccionar una Ciudad</option>';
            });

            selectEstadoVive.addEventListener("change", function() {
                const estadoId = this.value;
                cargarMunicipios(estadoId, null, selectMunicipioVive, municipiosPorEstado);
                selectParroquiaVive.innerHTML = '<option value="">Seleccionar una Parroquia</option>';
                selectCiudadVive.innerHTML = '<option value="">Seleccionar una Ciudad</option>';
            });

            selectMunicipioVive.addEventListener("change", function() {
                const municipioId = this.value;
                cargarParroquias(municipioId, null, selectParroquiaVive, parroquiasPorMunicipio);
                selectCiudadVive.innerHTML = '<option value="">Seleccionar una Ciudad</option>';
            });

            selectParroquiaVive.addEventListener("change", function() {
                const parroquiaId = this.value;
                cargarCiudades(parroquiaId, null, selectCiudadVive, ciudadesPorParroquia);
            });

            // Eventos para "Lugar de Nacimiento"
            selectPaisNacimiento.addEventListener("change", function() {
                const paisId = this.value;
                cargarEstados(paisId, null, selectEstadoNacimiento, estadosPorPaisNacimiento);
                selectMunicipioNacimiento.innerHTML = '<option value="">Seleccionar un Municipio</option>';
                selectParroquiaNacimiento.innerHTML = '<option value="">Seleccionar una Parroquia</option>';
                selectCiudadNacimiento.innerHTML = '<option value="">Seleccionar una Ciudad</option>';
            });

            selectEstadoNacimiento.addEventListener("change", function() {
                const estadoId = this.value;
                cargarMunicipios(estadoId, null, selectMunicipioNacimiento, municipiosPorEstadoNacimiento);
                selectParroquiaNacimiento.innerHTML = '<option value="">Seleccionar una Parroquia</option>';
                selectCiudadNacimiento.innerHTML = '<option value="">Seleccionar una Ciudad</option>';
            });

            selectMunicipioNacimiento.addEventListener("change", function() {
                const municipioId = this.value;
                cargarParroquias(municipioId, null, selectParroquiaNacimiento, parroquiasPorMunicipioNacimiento);
                selectCiudadNacimiento.innerHTML = '<option value="">Seleccionar una Ciudad</option>';
            });

            selectParroquiaNacimiento.addEventListener("change", function() {
                const parroquiaId = this.value;
                cargarCiudades(parroquiaId, null, selectCiudadNacimiento, ciudadesPorParroquiaNacimiento);
            });

            // Funciones de carga
            function cargarEstados(paisId, selectedEstadoId = null, selectElement, estadosData) {
                selectElement.innerHTML = '<option value="">Seleccionar un Estado</option>';
                if (estadosData[paisId]) {
                    estadosData[paisId].forEach(estado => {
                        const option = document.createElement("option");
                        option.value = estado.Id_Estados;
                        option.text = estado.Descripcion_E;
                        if (estado.Id_Estados == selectedEstadoId) {
                            option.selected = true;
                        }
                        selectElement.appendChild(option);
                    });
                } else {
                    const option = document.createElement("option");
                    option.value = "";
                    option.text = "No hay estados para este país";
                    selectElement.appendChild(option);
                }
            }

            function cargarMunicipios(estadoId, selectedMunicipioId = null, selectElement, municipiosData) {
                selectElement.innerHTML = '<option value="">Seleccionar un Municipio</option>';
                if (municipiosData[estadoId]) {
                    municipiosData[estadoId].forEach(municipio => {
                        const option = document.createElement("option");
                        option.value = municipio.Id_Municipio;
                        option.text = municipio.Descripcion_M;
                        if (municipio.Id_Municipio == selectedMunicipioId) {
                            option.selected = true;
                        }
                        selectElement.appendChild(option);
                    });
                } else {
                    const option = document.createElement("option");
                    option.value = "";
                    option.text = "No hay municipios para este estado";
                    selectElement.appendChild(option);
                }
            }

            function cargarParroquias(municipioId, selectedParroquiaId = null, selectElement, parroquiasData) {
                selectElement.innerHTML = '<option value="">Seleccionar una Parroquia</option>';
                if (parroquiasData[municipioId]) {
                    parroquiasData[municipioId].forEach(parroquia => {
                        const option = document.createElement("option");
                        option.value = parroquia.Id_Parroquia;
                        option.text = parroquia.Descripcion_P;
                        if (parroquia.Id_Parroquia == selectedParroquiaId) {
                            option.selected = true;
                        }
                        selectElement.appendChild(option);
                    });
                } else {
                    const option = document.createElement("option");
                    option.value = "";
                    option.text = "No hay parroquias para este municipio";
                    selectElement.appendChild(option);
                }
            }

            function cargarCiudades(parroquiaId, selectedCiudadId = null, selectElement, ciudadesData) {
                selectElement.innerHTML = '<option value="">Seleccionar una Ciudad</option>';
                if (ciudadesData[parroquiaId]) {
                    ciudadesData[parroquiaId].forEach(ciudad => {
                        const option = document.createElement("option");
                        option.value = ciudad.Id_Ciudad;
                        option.text = ciudad.Descripcion_C;
                        if (ciudad.Id_Ciudad == selectedCiudadId) {
                            option.selected = true;
                        }
                        selectElement.appendChild(option);
                    });
                } else {
                    const option = document.createElement("option");
                    option.value = "";
                    option.text = "No hay ciudades para esta parroquia";
                    selectElement.appendChild(option);
                }
            }
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const opcionesMedicamento = document.querySelectorAll('input[name="opcionMedicamento"]');
            const inputDeshabilitadoMedicamento = document.getElementById('AlergicoMedicamento');

            opcionesMedicamento.forEach(opcion => {
                opcion.addEventListener('change', function() {
                    inputDeshabilitadoMedicamento.readOnly = (this.id === 'AM2'); // Simplified
                    inputDeshabilitadoMedicamento.value = this.id === 'AM2' ? 'No' : ''; // Simplified
                });
            });

            const opcionesComida = document.querySelectorAll('input[name="opcionComida"]');
            const inputDeshabilitadoComida = document.getElementById('AlergicoComida');

            opcionesComida.forEach(opcion => {
                opcion.addEventListener('change', function() {
                    inputDeshabilitadoComida.readOnly = (this.id === 'AC2'); // Simplified
                    inputDeshabilitadoComida.value = this.id === 'AC2' ? 'No' : ''; // Simplified
                });
            });

            const opcionesEnfermedades = document.querySelectorAll('input[name="opcionEnfermedades"]');
            const inputDeshabilitadoEnfermedades = document.getElementById('Enfermedades');

            opcionesEnfermedades.forEach(opcion => {
                opcion.addEventListener('change', function() {
                    inputDeshabilitadoEnfermedades.readOnly = (this.id === 'AE2'); // Simplified
                    inputDeshabilitadoEnfermedades.value = this.id === 'AE2' ? 'No' : ''; // Simplified
                });
            });
        });
    </script>
    <script>
        makeSelectReadOnly(document.querySelector("select[name='Sele_Pais_Vive']"));
        makeSelectReadOnly(document.querySelector("select[name='Select_Estado_Vive']"));
        makeSelectReadOnly(document.querySelector("select[name='Select_Municipio_Vive']"));
        makeSelectReadOnly(document.querySelector("select[name='Select_Parroquia_Vive']"));
        makeSelectReadOnly(document.querySelector("select[name='Select_Ciudad_Vive']"));
        makeSelectReadOnly(document.querySelector("select[name='estatus']"));

        function makeSelectReadOnly(selectElement) {
            selectElement.addEventListener('focus', () => {
                selectElement.blur(); // Evita que el usuario interactúe con el select
            });
            selectElement.style.pointerEvents = 'none'; // Desactiva los eventos del mouse
            selectElement.style.backgroundColor = '#f0f0f0'; // Cambia el color para indicar que es de solo lectura
        }
    </script>

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js" integrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy" crossorigin="anonymous"></script>
</body>

</html>