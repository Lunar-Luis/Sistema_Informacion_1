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
                    <a class="nav-link" href="#" role="button" ><i class="bi bi-globe-americas"></i> Domicilio</a>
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
                    <span class="navbar-brand mb-1 h6">Domicilio / Ingresar Ciudad</span>
                </div>
            </nav>
            <div class="col-9 p-5">
                <form method="post">
                    <?php
                    include "../conexion/conexion.php";
                    include "../ciudad/registro_ciudad.php";

                    function getNextId($conexion)
                    {
                        $sql = "SELECT MAX(Id_Ciudad) AS max_id FROM ciudad";
                        $result = $conexion->query($sql);
                        $row = $result->fetch_assoc();
                        $nextId = $row['max_id'] + 1;
                        return $nextId;
                    }

                    // Obtener el siguiente ID
                    $nextId = getNextId($conexion);

                    ?>
                    <div class="row g-2">
                        <div class="col-3">
                            <label for="ejemploid" class="form-label">Id Ciudad:</label>
                            <input type="text" class="form-control" name="IdCiudad" value="<?php echo $nextId; ?>" readonly>
                        </div>
                        <div class="col-9">
                            <label for="ejemploCIudad" class="form-label">Nombre de Ciudad:</label>
                            <input type="text" class="form-control" placeholder="Nombre de Ciudad" name="NombreCiudad" required>
                        </div>
                    </div>

                    <label for="Pais">Pais de Ubicación:</label>
                    <select class="form-select mb-2" name="Sele_Pais">
                        <option value="">Seleccionar un País</option>

                        <?php

                        $pais = $conexion->query("select * from pais ORDER BY Descripcion ASC");
                        while ($datos = $pais->fetch_object()) {
                            if ($datos->Status == "Activo") {


                        ?>

                                <option value="<?= $datos->Id_Pais ?>"><?= $datos->Descripcion ?></option>

                        <?php
                            }
                        }

                        ?>

                    </select>

                    <label for="Estado">Estado de Ubicación:</label>
                    <select class="form-select mb-2" name="Select_Estado">
                        <option value="">Seleccionar un Estado</option>

                        <?php
                        $estado = $conexion->query("SELECT * FROM estado ORDER BY Descripcion_E ASC");
                        $estados = [];
                        while ($datos = $estado->fetch_object()) {
                            if ($datos->Status_E == "Activo") {
                                $estados[$datos->Id_Pais][] = [
                                    'Id_Estados' => $datos->Id_Estados,
                                    'Descripcion_E' => $datos->Descripcion_E
                                ];
                            }
                        }
                        ?>

                    </select>

                    <label for="Municipio">Municipio de Ubicación:</label>
                    <select class="form-select mb-2" name="Select_Municipio">
                        <option value="">Seleccionar un Municipio</option>

                        <?php
                        $municipio = $conexion->query("SELECT * FROM municipio ORDER BY Descripcion_M ASC");
                        $municipios = [];
                        while ($datos = $municipio->fetch_object()) {

                            $municipios[$datos->Id_Estado][] = [
                                'Id_Municipio' => $datos->Id_Municipio,
                                'Descripcion_M' => $datos->Descripcion_M
                            ];
                        }
                        ?>

                    </select>

                    <label for="Parroquia">Parroquia de Ubicación:</label>
                    <select class="form-select mb-2" name="Select_Parroquia">
                        <option value="">Seleccionar una Parroquia</option>

                        <?php
                        $parroquia = $conexion->query("SELECT * FROM parroquia ORDER BY Descripcion_P ASC");
                        $parroquias = [];
                        while ($datos = $parroquia->fetch_object()) {

                            $parroquias[$datos->Id_Municipios][] = [
                                'Id_Parroquia' => $datos->Id_Parroquia,
                                'Descripcion_P' => $datos->Descripcion_P
                            ];
                        }
                        ?>

                    </select>

                    <div class="d-grid gap-2 d-md-block mt-3">
                        <button type="submit" class="btn btn-primary me-md-2" name="btnAgregar" value="ok">Ingresar</button>
                        <a href="../Lista_Ciudad.php" type="button" class="btn btn-secondary me-md-2">Cancelar</a>
                    </div>
                </form>
            </div>

        </div>
    </div>

    <script>
        const estadosPorPais = <?php echo json_encode($estados); ?>; // Datos de estados en objeto JS  
        const municipiosPorEstado = <?php echo json_encode($municipios); ?>; // Datos de municipios en objeto JS  
        const parroquiasPorMunicipio = <?php echo json_encode($parroquias); ?>; // Datos de parroquias en objeto JS  

        document.addEventListener("DOMContentLoaded", function() {
            const selectPais = document.querySelector("select[name='Sele_Pais']");
            const selectEstado = document.querySelector("select[name='Select_Estado']");
            const selectMunicipio = document.querySelector("select[name='Select_Municipio']");
            const selectParroquia = document.querySelector("select[name='Select_Parroquia']");

            selectPais.addEventListener("change", function() {
                const paisId = this.value;

                // Limpiar el segundo y tercer select  
                selectEstado.innerHTML = '<option value="">Seleccionar un Estado</option>';
                selectMunicipio.innerHTML = '<option value="">Seleccionar un Municipio</option>';
                selectParroquia.innerHTML = '<option value="">Seleccionar una Parroquia</option>'; // Limpia parroquias  

                if (estadosPorPais[paisId]) {
                    estadosPorPais[paisId].forEach(estado => {
                        const option = document.createElement("option");
                        option.value = estado.Id_Estados;
                        option.text = estado.Descripcion_E;
                        selectEstado.appendChild(option);
                    });
                }
            });

            selectEstado.addEventListener("change", function() {
                const estadoId = this.value;

                // Limpiar los selects de Municipio y Parroquia  
                selectMunicipio.innerHTML = '<option value="">Seleccionar un Municipio</option>';
                selectParroquia.innerHTML = '<option value="">Seleccionar una Parroquia</option>';

                if (municipiosPorEstado[estadoId]) {
                    municipiosPorEstado[estadoId].forEach(municipio => {
                        const option = document.createElement("option");
                        option.value = municipio.Id_Municipio;
                        option.text = municipio.Descripcion_M;
                        selectMunicipio.appendChild(option);
                    });
                }
            });

            selectMunicipio.addEventListener("change", function() {
                const municipioId = this.value;

                // Limpiar el select de Parroquia  
                selectParroquia.innerHTML = '<option value="">Seleccionar una Parroquia</option>';

                if (parroquiasPorMunicipio[municipioId]) {
                    parroquiasPorMunicipio[municipioId].forEach(parroquia => {
                        const option = document.createElement("option");
                        option.value = parroquia.Id_Parroquia;
                        option.text = parroquia.Descripcion_P;
                        selectParroquia.appendChild(option);
                    });
                }
            });
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js" integrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy" crossorigin="anonymous"></script>
</body>

</html>