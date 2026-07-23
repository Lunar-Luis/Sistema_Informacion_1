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
                    <span class="navbar-brand mb-1 h6">Personas / Ingresar Profesor</span>
                </div>
            </nav>
            <div class="col-12 p-4">
                <form method="post">
                    <?php
                    include "../conexion/conexion.php";
                    include "../profesor/registro_profesor.php";

                    function getNextId($conexion)
                    {
                        $sql = "SELECT MAX(Id_Profesor) AS max_id FROM profesor";
                        $result = $conexion->query($sql);
                        $row = $result->fetch_assoc();
                        $nextId = $row['max_id'] + 1;
                        return $nextId;
                    }

                    // Obtener el siguiente ID
                    $nextId = getNextId($conexion);

                    ?>
                    <div class="row g-3 pb-2 border-bottom border-info">
                        <div class="col-2 ">
                            <label for="ejemploid" class="form-label"><u>ID:</u></label>
                            <input type="text" class="form-control" name="IdProfesor" value="<?php echo $nextId; ?>" readonly>
                        </div>
                        <div class="col-3">
                            <label for="ejemploCedula" class="form-label"><u>Cedula:</u></label>
                            <div class="input-group">
                                <input type="text" class="form-control" placeholder="Cedula del Profesor" name="CedulaProfesor" id="CedulaProfesor" value="<?php echo isset($_POST['CedulaProfesor']) ? $_POST['CedulaProfesor'] : ''; ?>" required>
                                <button type="button" class="btn btn-primary" id="btnBuscarCedula" data-bs-toggle="modal" data-bs-target="#cedulaModal">
                                    Buscar Cédula
                                </button>

                            </div>
                        </div>
                        <div class="col-2">
                            <label for="ejemploProfesorN" class="form-label"><u>Nombre:</u></label>
                            <input type="text" class="form-control" placeholder="Nombre del Profesor" name="NombreProfesor" value="<?php echo isset($_POST['NombreProfesor']) ? $_POST['NombreProfesor'] : ''; ?>" required>
                        </div>
                        <div class="col-2">
                            <label for="ejemploProfesorA" class="form-label"><u>Apellido:</u></label>
                            <input type="text" class="form-control" placeholder="Apellido del Profesor" name="ApellidoProfesor" value="<?php echo isset($_POST['ApellidoProfesor']) ? $_POST['ApellidoProfesor'] : ''; ?>" required>
                        </div>

                    </div>

                    <div class="d-flex pb-2 border-bottom border-info">
                        <div class="me-3">
                            <label for="Sexo"><u>Sexo:</u></label>
                            <select class="form-select mb-2" name="Sele_Sexo" required>
                                <option value="">Seleccionar Sexo</option>
                                <option value="Masculino" <?php echo (isset($_POST['Sele_Sexo']) && $_POST['Sele_Sexo'] == 'Masculino') ? 'selected' : ''; ?>>Masculino</option>
                                <option value="Femenino" <?php echo (isset($_POST['Sele_Sexo']) && $_POST['Sele_Sexo'] == 'Femenino') ? 'selected' : ''; ?>>Femenino</option>
                            </select>
                        </div>
                        <div class="me-3">
                            <label for="EstadoCivil"><u>Estado civil:</u></label>
                            <select class="form-select mb-2" name="Sele_EstadoCivil" required>
                                <option value="">Seleccionar Estado Civil</option>
                                <option value="Soltero" <?php echo (isset($_POST['Sele_EstadoCivil']) && $_POST['Sele_EstadoCivil'] == 'Soltero') ? 'selected' : ''; ?>>Soltero</option>
                                <option value="Casado" <?php echo (isset($_POST['Sele_EstadoCivil']) && $_POST['Sele_EstadoCivil'] == 'Casado') ? 'selected' : ''; ?>>Casado</option>
                                <option value="Divorciado" <?php echo (isset($_POST['Sele_EstadoCivil']) && $_POST['Sele_EstadoCivil'] == 'Divorciado') ? 'selected' : ''; ?>>Divorciado</option>
                                <option value="Viudo" <?php echo (isset($_POST['Sele_EstadoCivil']) && $_POST['Sele_EstadoCivil'] == 'Viudo') ? 'selected' : ''; ?>>Viudo</option>
                            </select>
                        </div>
                        <div class="col_one_third col_last c-azul">
                            <label for="Fnacimiento" class="form-label d-block mb-2"><u>Fecha de nacimiento:</u></label>
                            <input type="date" id="Fnacimiento" name="Fnacimiento" class="sm-form-control" value="<?php echo isset($_POST['Fnacimiento']) ? $_POST['Fnacimiento'] : ''; ?>" required>
                        </div>
                    </div>


                    <div></div>
                    <h6><u>Donde vive:</u></h6>
                    <div class="d-flex pb-2 border-bottom border-info">
                        <!-- Columna izquierda: Donde vive -->
                        <div class="me-3">
                            <label for="Pais_Vive">País de Ubicación:</label>
                            <select class="form-select mb-2" name="Sele_Pais_Vive" id="Sele_Pais_Vive" required>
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
                            <select class="form-select mb-2" name="Select_Estado_Vive" id="Select_Estado_Vive" required>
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
                            <select class="form-select mb-2" name="Select_Municipio_Vive" id="Select_Municipio_Vive" required>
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
                            <select class="form-select mb-2" name="Select_Parroquia_Vive" id="Select_Parroquia_Vive" required>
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
                            <select class="form-select mb-2" name="Select_Ciudad_Vive" id="Select_Ciudad_Vive" required>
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

                    <!-- Columna derecha: Donde Nacio -->
                    <h6><u>Lugar de Nacimiento:</u></h6>
                    <div class="d-flex pb-2 border-bottom border-info">
                        <div class="me-3">
                            <label for="Pais_Nacimiento">País de Ubicación:</label>
                            <select class="form-select mb-2" name="Sele_Pais_Nacimiento" id="Sele_Pais_Nacimiento" required>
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
                            <select class="form-select mb-2" name="Select_Estado_Nacimiento" id="Select_Estado_Nacimiento" required>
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
                            <select class="form-select mb-2" name="Select_Municipio_Nacimiento" id="Select_Municipio_Nacimiento" required>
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
                            <select class="form-select mb-2" name="Select_Parroquia_Nacimiento" id="Select_Parroquia_Nacimiento" required>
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
                            <select class="form-select mb-2" name="Select_Ciudad_Nacimiento" id="Select_Ciudad_Nacimiento" required>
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

                    <div class="row g-3 pb-2 border-bottom border-info">
                        <div class="col-2">
                            <label for="ejemploTelefono1" class="form-label"><u>Telefono N°1:</u></label>
                            <input type="text" class="form-control" placeholder="Primer telefono del Profesor" name="TelefonoProfesor1" value="<?php echo isset($_POST['TelefonoProfesor1']) ? $_POST['TelefonoProfesor1'] : ''; ?>" required>
                        </div>
                        <div class="col-2">
                            <label for="ejemploTelefono2" class="form-label"><u>Telefono N°2(Opcional):</u></label>
                            <input type="text" class="form-control" placeholder="Segundo telefono del Profesor" name="TelefonoProfesor2" value="<?php echo isset($_POST['TelefonoProfesor2']) ? $_POST['TelefonoProfesor2'] : ''; ?>">
                        </div>
                        <div class="col-2">
                            <label for="ejemploTlfResidencial" class="form-label"><u>Telefono de Residencia:</u></label>
                            <input type="text" class="form-control" placeholder="Telefono de Residencia" name="TelefonoResidencial" value="<?php echo isset($_POST['TelefonoResidencial']) ? $_POST['TelefonoResidencial'] : ''; ?>">
                        </div>
                        <<div class="col-2">
                            <label for="ejemploCorreo" class="form-label"><u>Correo Electronico:</u></label>
                            <input type="text" class="form-control" placeholder="Correo electronico del Profesor" name="CorreoProfesor" value="<?php echo isset($_POST['CorreoProfesor']) ? $_POST['CorreoProfesor'] : ''; ?>" required>
                    </div>
                    <div class="col-2">
                        <label for="ejemploCorreo2" class="form-label"><u>Correo Electronico N°2 (Opcional):</u></label>
                        <input type="text" class="form-control" placeholder="Segundo Correo electronico del Profesor" name="CorreoProfesor2" value="<?php echo isset($_POST['CorreoProfesor2']) ? $_POST['CorreoProfesor2'] : ''; ?>">
                    </div>
            </div>

            <div class="row g-3 pb-2">
                <div class="col-2">
                    <label for="ejemploCargo" class="form-label"><u>Cargo Actual:</u></label>
                    <input type="text" class="form-control" placeholder="Cargo Actual del Profesor" name="CargoActual" value="<?php echo isset($_POST['CargoActual']) ? $_POST['CargoActual'] : ''; ?>" required>
                </div>
            </div>

            <div class="d-grid gap-2 d-md-block mt-3">
                <button type="submit" class="btn btn-primary me-md-2" name="btnAgregar" value="ok">Ingresar</button>
                <a href="../Lista_Profesor.php" type="button" class="btn btn-secondary me-md-2">Cancelar</a>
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
                        <!-- Las cédulas se cargarán aquí dinámicamente -->
                    </ul>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        const estadosPorPais = <?php echo json_encode($estados); ?>; // Datos de estados en objeto JS  
        const municipiosPorEstado = <?php echo json_encode($municipios); ?>; // Datos de municipios en objeto JS  
        const parroquiasPorMunicipio = <?php echo json_encode($parroquias); ?>; // Datos de parroquias en objeto JS  
        const ciudadesPorParroquia = <?php echo json_encode($ciudades); ?>; // Datos de ciudades en objeto JS  

        document.addEventListener("DOMContentLoaded", function() {
            // Selectores para "Donde vive"
            const selectPaisVive = document.querySelector("select[name='Sele_Pais_Vive']");
            const selectEstadoVive = document.querySelector("select[name='Select_Estado_Vive']");
            const selectMunicipioVive = document.querySelector("select[name='Select_Municipio_Vive']");
            const selectParroquiaVive = document.querySelector("select[name='Select_Parroquia_Vive']");
            const selectCiudadVive = document.querySelector("select[name='Select_Ciudad_Vive']");

            // Selectores para "Donde Nacimiento"
            const selectPaisNacimiento = document.querySelector("select[name='Sele_Pais_Nacimiento']");
            const selectEstadoNacimiento = document.querySelector("select[name='Select_Estado_Nacimiento']");
            const selectMunicipioNacimiento = document.querySelector("select[name='Select_Municipio_Nacimiento']");
            const selectParroquiaNacimiento = document.querySelector("select[name='Select_Parroquia_Nacimiento']");
            const selectCiudadNacimiento = document.querySelector("select[name='Select_Ciudad_Nacimiento']");

            // Función para manejar el cambio de país
            function handlePaisChange(selectPais, selectEstado, selectMunicipio, selectParroquia, selectCiudad) {
                selectPais.addEventListener("change", function() {
                    const paisId = this.value;

                    // Limpiar los selects dependientes
                    selectEstado.innerHTML = '<option value="">Seleccionar un Estado</option>';
                    selectMunicipio.innerHTML = '<option value="">Seleccionar un Municipio</option>';
                    selectParroquia.innerHTML = '<option value="">Seleccionar una Parroquia</option>';
                    selectCiudad.innerHTML = '<option value="">Seleccionar una Ciudad</option>';

                    if (estadosPorPais[paisId]) {
                        estadosPorPais[paisId].forEach(estado => {
                            const option = document.createElement("option");
                            option.value = estado.Id_Estados;
                            option.text = estado.Descripcion_E;
                            selectEstado.appendChild(option);
                        });
                    }
                });
            }

            // Función para manejar el cambio de estado
            function handleEstadoChange(selectEstado, selectMunicipio, selectParroquia, selectCiudad) {
                selectEstado.addEventListener("change", function() {
                    const estadoId = this.value;

                    // Limpiar los selects dependientes
                    selectMunicipio.innerHTML = '<option value="">Seleccionar un Municipio</option>';
                    selectParroquia.innerHTML = '<option value="">Seleccionar una Parroquia</option>';
                    selectCiudad.innerHTML = '<option value="">Seleccionar una Ciudad</option>';

                    if (municipiosPorEstado[estadoId]) {
                        municipiosPorEstado[estadoId].forEach(municipio => {
                            const option = document.createElement("option");
                            option.value = municipio.Id_Municipio;
                            option.text = municipio.Descripcion_M;
                            selectMunicipio.appendChild(option);
                        });
                    }
                });
            }

            // Función para manejar el cambio de municipio
            function handleMunicipioChange(selectMunicipio, selectParroquia, selectCiudad) {
                selectMunicipio.addEventListener("change", function() {
                    const municipioId = this.value;

                    // Limpiar los selects dependientes
                    selectParroquia.innerHTML = '<option value="">Seleccionar una Parroquia</option>';
                    selectCiudad.innerHTML = '<option value="">Seleccionar una Ciudad</option>';

                    if (parroquiasPorMunicipio[municipioId]) {
                        parroquiasPorMunicipio[municipioId].forEach(parroquia => {
                            const option = document.createElement("option");
                            option.value = parroquia.Id_Parroquia;
                            option.text = parroquia.Descripcion_P;
                            selectParroquia.appendChild(option);
                        });
                    }
                });
            }

            // Función para manejar el cambio de parroquia
            function handleParroquiaChange(selectParroquia, selectCiudad) {
                selectParroquia.addEventListener("change", function() {
                    const parroquiaId = this.value;

                    // Limpiar el select de Ciudad
                    selectCiudad.innerHTML = '<option value="">Seleccionar una Ciudad</option>';

                    if (ciudadesPorParroquia[parroquiaId]) {
                        ciudadesPorParroquia[parroquiaId].forEach(ciudad => {
                            const option = document.createElement("option");
                            option.value = ciudad.Id_Ciudad;
                            option.text = ciudad.Descripcion_C;
                            selectCiudad.appendChild(option);
                        });
                    }
                });
            }

            // Configurar eventos para "Donde vive"
            handlePaisChange(selectPaisVive, selectEstadoVive, selectMunicipioVive, selectParroquiaVive, selectCiudadVive);
            handleEstadoChange(selectEstadoVive, selectMunicipioVive, selectParroquiaVive, selectCiudadVive);
            handleMunicipioChange(selectMunicipioVive, selectParroquiaVive, selectCiudadVive);
            handleParroquiaChange(selectParroquiaVive, selectCiudadVive);

            // Configurar eventos para "Donde Nacimiento"
            handlePaisChange(selectPaisNacimiento, selectEstadoNacimiento, selectMunicipioNacimiento, selectParroquiaNacimiento, selectCiudadNacimiento);
            handleEstadoChange(selectEstadoNacimiento, selectMunicipioNacimiento, selectParroquiaNacimiento, selectCiudadNacimiento);
            handleMunicipioChange(selectMunicipioNacimiento, selectParroquiaNacimiento, selectCiudadNacimiento);
            handleParroquiaChange(selectParroquiaNacimiento, selectCiudadNacimiento);
        });
    </script>

    <script>
        function cargarDatosPorCedula() {
            const cedula = document.getElementById('CedulaProfesor').value;

            if (cedula) {
                fetch(`../profesor/buscarPorCedula.php?cedula=${cedula}`)
                    .then(response => response.json())
                    .then(data => {
                        console.log('Datos obtenidos:', data); // Depuración
                        if (data) {
                            // Llenar los campos con los datos obtenidos
                            document.querySelector("input[name='NombreProfesor']").value = data.Nombre || '';
                            document.querySelector("input[name='ApellidoProfesor']").value = data.Apellido || '';
                            document.querySelector("select[name='Sele_EstadoCivil']").value = data.EstadoCivil || '';
                            document.querySelector("input[name='TelefonoProfesor1']").value = data.Telefono1 || '';
                            document.querySelector("input[name='TelefonoProfesor2']").value = data.Telefono2 || '';
                            document.querySelector("input[name='CorreoProfesor']").value = data.CorreoElectronico || '';
                            // Bloquear los campos después de cargar los datos
                            document.querySelector("input[name='CedulaProfesor']").readOnly = true;
                            document.querySelector("input[name='NombreProfesor']").readOnly = true;
                            document.querySelector("input[name='ApellidoProfesor']").readOnly = true;
                            document.querySelector("input[name='TelefonoProfesor1']").readOnly = true;
                            document.querySelector("input[name='TelefonoProfesor2']").readOnly = true;
                            document.querySelector("input[name='CorreoProfesor']").readOnly = true;
                            makeSelectReadOnly(document.querySelector("select[name='Sele_EstadoCivil']"));

                            // Llenar los campos de "Donde Vive" con las descripciones
                            if (data.DireccionVive) {
                                console.log('Llenando datos de "Donde Vive"...'); // Depuración

                                // Seleccionar el país y actualizar los estados
                                seleccionarOpcionPorTexto("Sele_Pais_Vive", data.Pais).then(() => {
                                    // Seleccionar el estado y actualizar los municipios
                                    seleccionarOpcionPorTexto("Select_Estado_Vive", data.Estado).then(() => {
                                        // Seleccionar el municipio y actualizar las parroquias
                                        seleccionarOpcionPorTexto("Select_Municipio_Vive", data.Municipio).then(() => {
                                            // Seleccionar la parroquia y actualizar las ciudades
                                            seleccionarOpcionPorTexto("Select_Parroquia_Vive", data.Parroquia).then(() => {
                                                // Seleccionar la ciudad
                                                seleccionarOpcionPorTexto("Select_Ciudad_Vive", data.Ciudad);
                                            });
                                        });
                                    });
                                });
                                makeSelectReadOnly(document.querySelector("select[name='Sele_Pais_Vive']"));
                                makeSelectReadOnly(document.querySelector("select[name='Select_Estado_Vive']"));
                                makeSelectReadOnly(document.querySelector("select[name='Select_Municipio_Vive']"));
                                makeSelectReadOnly(document.querySelector("select[name='Select_Parroquia_Vive']"));
                                makeSelectReadOnly(document.querySelector("select[name='Select_Ciudad_Vive']"));
                            } else {
                                console.log('No se encontró dirección.'); // Depuración
                            }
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
            const cedulaInput = document.getElementById('CedulaProfesor');

            // Función para cargar las cédulas, nombres y apellidos en el modal
            function cargarCedulas() {
                fetch('../profesor/obtenerCedulas.php') // Endpoint para obtener las cédulas, nombres y apellidos
                    .then(response => response.json())
                    .then(data => {
                        cedulaList.innerHTML = ''; // Limpiar la lista
                        data.forEach(persona => {
                            const li = document.createElement('li');
                            li.className = 'list-group-item';
                            li.textContent = `${persona.Cedula} - ${persona.Nombre} ${persona.Apellido}`;
                            li.style.cursor = 'pointer';
                            li.addEventListener('click', () => {
                                cedulaInput.value = persona.Cedula; // Llenar el campo de cédula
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
            const cedulaInput = document.getElementById('CedulaProfesor');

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