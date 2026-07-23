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
                    <span class="navbar-brand mb-1 h6">Domicilio / Modificar Municipio</span>
                </div>
            </nav>
            <div class="col-9 p-5">
                <form method="post">
                    <?php
                    include "../conexion/conexion.php";
                    include "../municipio/Controlador_Municipio_M.php";

                    $id = $_GET["id"];
                    $result = $conexion->query("SELECT * from municipio inner join estado on municipio.Id_Estado = estado.Id_Estados INNER JOIN pais ON estado.Id_Pais = pais.Id_Pais where Id_Municipio=$id");
                    $datos = $result->fetch_object();

                    ?>
                    <div class="row g-2">
                        <div class="col-3">
                            <label for="ejemploid" class="form-label">Id Municipio:</label>
                            <input type="text" class="form-control" name="IdMunicipio" value="<?= $datos->Id_Municipio ?>" readonly>
                        </div>
                        <div class="col-9">
                            <label for="ejemploMunicipio" class="form-label">Nombre del Municipio:</label>
                            <input type="text" class="form-control" placeholder="Nombre del Municipio" name="NombreMunicipio" value="<?= $datos->Descripcion_M ?>" required>
                        </div>
                    </div>

                    <label for="Pais">Pais de Ubicación:</label>
                    <select class="form-select mb-2" name="Sele_Pais">
                        <?php
                        $result1 = $conexion->query(" select * from pais where Id_Pais = $datos->Id_Pais");
                        $datos1 = $result1->fetch_object();
                        ?>
                        <option selected value="<?= $datos1->Id_Pais ?>"><?= $datos1->Descripcion ?></option>
                        <?php
                        $sql3 = $conexion->query("select * from pais ORDER BY Descripcion ASC");
                        while ($datos2 = $sql3->fetch_object()) {
                            if ($datos2->Status == "Activo" && ($datos2->Id_Pais != $datos1->Id_Pais)) {


                        ?>
                                <option value="<?= $datos2->Id_Pais ?>"><?= $datos2->Descripcion ?></option>
                        <?php
                            }
                        }

                        ?>

                    </select>

                    <label for="Estado">Estado de Ubicación:</label>
                    <select class="form-select mb-2" name="Select_Estado">
                        <?php

                        $result2 = $conexion->query("SELECT * from estado where Id_Estados= $datos->Id_Estado");
                        $datos3 = $result2->fetch_object();
                        ?>

                        <option selected value="<?= $datos3->Id_Estados ?>"><?= $datos3->Descripcion_E ?></option>

                        <?php
                        $estado = $conexion->query("SELECT * FROM estado ORDER BY Descripcion_E ASC");
                        $estados = [];
                        while ($datos4 = $estado->fetch_object()) {
                            if ($datos4->Status_E == "Activo") {
                                $estados[$datos4->Id_Pais][] = [
                                    'Id_Estados' => $datos4->Id_Estados,
                                    'Descripcion_E' => $datos4->Descripcion_E
                                ];
                            }
                        }
                        ?>

                    </select>

                    <div class="d-grid gap-2 d-md-block mt-3">
                        <button type="submit" class="btn btn-primary me-md-2" name="btnModificar" value="ok">Modificar</button>
                        <a href="../Lista_Municipios.php" type="button" class="btn btn-secondary me-md-2">Cancelar</a>
                    </div>
                </form>
            </div>

        </div>
    </div>

    <script>
        const estadosPorPais = <?php echo json_encode($estados); ?>; // Datos de estados en objeto JS  

        document.addEventListener("DOMContentLoaded", function() {
            const selectPais = document.querySelector("select[name='Sele_Pais']");
            const selectEstado = document.querySelector("select[name='Select_Estado']");
            //Variables que nos ayudaran con la carga de los datos
            const municipioPaisId = <?php echo $datos1->Id_Pais; ?>;
            const municipioEstadoId = <?php echo $datos3->Id_Estados; ?>;

            // Selecciona automáticamente el país del municipio
            selectPais.value = municipioPaisId;

            // Carga los estados del país seleccionado
            cargarEstados(municipioPaisId, municipioEstadoId);

            selectPais.addEventListener("change", function() {
                const paisId = this.value;
                cargarEstados(paisId);
            });

            function cargarEstados(paisId, selectedEstadoId = null) {
                selectEstado.innerHTML = '<option value="">Seleccionar un Estado</option>';

                if (estadosPorPais[paisId]) {
                    estadosPorPais[paisId].forEach(estado => {
                        const option = document.createElement("option");
                        option.value = estado.Id_Estados;
                        option.text = estado.Descripcion_E;
                        if (estado.Id_Estados == selectedEstadoId) {
                            option.selected = true;
                        }
                        selectEstado.appendChild(option);
                    });
                } else {
                    const option = document.createElement("option");
                    option.value = "";
                    option.text = "No hay estados para este país";
                    selectEstado.appendChild(option);
                }
            }
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js" integrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy" crossorigin="anonymous"></script>
</body>

</html>