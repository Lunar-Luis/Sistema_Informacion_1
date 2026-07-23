<!DOCTYPE html>
<html lang="es">

<head> <!--No se ve directamente pero es importante para la pagina, se trata de ciertos atributos de la misma */-->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Interfaz CRUD de Pais</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../prueba/diseño/style.css" ;>
</head>

<body> <!--Lo visible de la pagina-->
    <div class="d-flex">
        <!-- La barra de la izquierda de seleccion -->
        <div class="sidebar p-3">
            <h4 class="text-black large-heading">MÓDULOS</h4>
            <ul class="nav flex-column">
                <li class="dropdown-item"><a class="nav-link" href="index.php"><i class="bi bi-house-fill"></i> Inicio</a></li>
                <li class="nav-item dropdown">
                    <a class="nav-link" href="#" role="button" ><i class="bi bi-globe-americas"></i> Domicilio</a>
                    <a class="nav-link dropdown-toggle" role="button" data-bs-toggle="dropdown" aria-expanded="false"></i> <!-- Icono de flecha --></a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="../prueba/Lista_Pais.php">País</a></li>
                        <li><a class="dropdown-item" href="../prueba/Lista_Estados.php">Estados</a></li>
                        <li><a class="dropdown-item" href="../prueba/Lista_Municipios.php">Municipios</a></li>
                        <li><a class="dropdown-item" href="../prueba/Lista_Parroquias.php">Parroquias</a></li>
                        <li><a class="dropdown-item" href="../prueba/Lista_Ciudad.php">Ciudad</a></li>
                    </ul>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link" href="../prueba/Consulta_Persona.php"><i class="bi bi-person-fill"></i> Personas</a>
                    <a class="nav-link dropdown-toggle" role="button" data-bs-toggle="dropdown" aria-expanded="false"></i></a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="../prueba/Lista_Padres.php">Padres, Madres y/o Representantes</a></li>
                        <li><a class="dropdown-item" href="../prueba/Lista_Estudiante.php">Estudiantes</a></li>
                        <li><a class="dropdown-item" href="../prueba/Lista_Profesor.php">Profesores</a></li>
                    </ul>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link" href="#"><i class="bi bi-person-vcard"></i> Inscripción</a>
                    <a class="nav-link dropdown-toggle" role="button" data-bs-toggle="dropdown" aria-expanded="false"></i></a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="../prueba/Lista_Inscripcion.php">Inscripción</a></li>
                        <li><a class="dropdown-item" href="../prueba/Lista_PeriodoEscolar.php">Periodo Escolar</a></li>
                        <li><a class="dropdown-item" href="../prueba/Lista_Anio.php">Año Escolar</a></li>
                    </ul>
                </li>
            </ul>
        </div>

        <!-- Contenido principal -->
        <div class="main-content col">
            <nav class="navbar bg-primary" data-bs-theme="dark">
                <div class="container-fluid">
                    <span class="navbar-brand mb-1 h6">Personas / Padres, Madres y/o Representantes</span>
                    <a href="../prueba/padres/Ingresar_Padres.php" type="button" class="btn btn-info">Agregar</a>
                </div>
            </nav>
            <div class="d-flex justify-content-end mt-4">
                <form class="d-flex" id="searchForm" role="search">
                    <input class="form-control me-2" type="search" id="searchInput" placeholder="Buscar" aria-label="Search">
                    <button class="btn btn-outline-success" type="submit"><i class="bi bi-search"></i></button>
                </form>
            </div>
            <?php

            include "../prueba/conexion/conexion.php";
            include "../prueba/padres/Eliminar_Padres.php";
            if (isset($_GET['success'])) {
                if ($_GET['success'] == 1) {
                    echo '<div class="alert alert-success">Representante ingresado correctamente</div>';
                } elseif ($_GET['success'] == 2) {
                    echo '<div class="alert alert-success">Representante modificado correctamente</div>';
                }
            }

            ?>
            <table class="table table-striped mt-4"> <!--TABLA PRINCIPAL-->
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Cédula</th>
                        <th>Nombre</th>
                        <th>Apellido</th>
                        <th>Estado civil</th>
                        <th>Dirección de vivienda</th>
                        <th>Dirección de trabajo</th>
                        <th>Telefono N°1</th>
                        <th>Correo electronico</th>
                        <th>Estatus</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody id="stateTableBody">

                    <?php
                    $sql = $conexion->query("SELECT 
                    persona.*,  -- Selecciona todas las columnas de la tabla persona
                    padremadrerepresentante.*, -- Selecciona todas las columnas de la tabla padremadrerepresentante
                    ciudad_vive.Descripcion_C AS ciudad_vive_Descripcion_C,  -- Selecciona la descripción de la ciudad donde vive y le asigna el alias
                    ciudad_trabajo.Descripcion_C AS ciudad_trabajo_Descripcion_C -- Selecciona la descripción de la ciudad donde trabaja y le asigna el alias
                    FROM padremadrerepresentante 
                    INNER JOIN persona ON padremadrerepresentante.Id_Persona = persona.Id_Persona
                    INNER JOIN ciudad AS ciudad_vive ON persona.DireccionVive = ciudad_vive.Id_Ciudad 
                    INNER JOIN ciudad AS ciudad_trabajo ON padremadrerepresentante.DireccionTrabajo = ciudad_trabajo.Id_Ciudad 
                    INNER JOIN parroquia ON ciudad_vive.Id_Parroquias = parroquia.Id_Parroquia 
                    INNER JOIN municipio ON parroquia.Id_Municipios = municipio.Id_Municipio 
                    INNER JOIN estado ON municipio.Id_Estado = estado.Id_Estados 
                    INNER JOIN pais ON estado.Id_Pais = pais.Id_Pais 
                    ORDER BY padremadrerepresentante.Id_Padre ASC");

                    while ($datos = $sql->fetch_object()) {
                    ?>
                        <tr>
                            <td><?= $datos->Id_Padre ?></td>
                            <td><?= $datos->Cedula ?></td>
                            <td><?= $datos->Nombre ?></td>
                            <td><?= $datos->Apellido ?></td>
                            <td><?= $datos->EstadoCivil ?></td>
                            <td><?= $datos->ciudad_vive_Descripcion_C ?></td>
                            <td><?= $datos->ciudad_trabajo_Descripcion_C ?></td>
                            <td><?= $datos->Telefono1 ?></td>
                            <td><?= $datos->CorreoElectronico ?></td>
                            <td><?= $datos->Status ?></td>
                            <td>
                                <a href="../prueba/padres/Consultar_Padre.php?id=<?= $datos->Id_Padre ?>" class="btn btn-primary btn-sm"><i class="bi bi-eye"></i> Consultar</a>
                                <a href="../prueba/padres/Modificar_Padre.php?id=<?= $datos->Id_Padre ?>" class="btn btn-success btn-sm"><i class="bi bi-pencil-square"></i> Actualizar</a>
                                <a onclick="return eliminar()" href="../prueba/Lista_Padres.php?id=<?= $datos->Id_Padre ?>" class="btn btn-danger btn-sm"><i class="bi bi-trash"></i> Eliminar</a>
                            </td>
                        </tr>
                    <?php
                    }
                    ?>

                </tbody>
            </table><!--TABLA PRINCIPAL-->
            <nav>
                <ul class="pagination">
                    <li class="page-item"><a class="page-link" href="#">Anterior</a></li>
                    <li class="page-item active"><a class="page-link" href="#">1</a></li>
                    <li class="page-item"><a class="page-link" href="#">2</a></li>
                    <li class="page-item"><a class="page-link" href="#">Siguiente</a></li>
                </ul>
            </nav>
        </div>
    </div>



    <script>
        function eliminar() {

            if (confirm("¿Estás seguro de que deseas eliminar este registro?")) {

                return true;
            } else {
                return false;
            }
        }
    </script>



    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js" integrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy" crossorigin="anonymous"></script>
</body>

</html>