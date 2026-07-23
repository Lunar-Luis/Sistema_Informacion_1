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
                    <span class="navbar-brand mb-1 h6">Domicilio / Modificar Estado</span>
                </div>
            </nav>
            <div class="col-9 p-5">
                <form method="post">
                    <?php
                    include "../conexion/conexion.php";
                    include "../estado/Controlador_Estado_M.php";

                    $id = $_GET["id"];
                    $sql = "select * from estado where Id_Estados=$id";
                    $result = $conexion->query($sql);
                    $datos = $result->fetch_object();

                    ?>
                    <div class="row g-2">
                        <div class="col-3">
                            <label for="ejemploid" class="form-label">Id Estado:</label>
                            <input type="text" class="form-control" name="IdEstado" value="<?= $datos->Id_Estados ?>" readonly>
                        </div>
                        <div class="col-9">
                            <label for="ejemploEstado" class="form-label">Nombre del Estado:</label>
                            <input type="text" class="form-control" placeholder="Nombre del Estado" name="NombreEstado" value="<?= $datos->Descripcion_E ?>" required>
                        </div>
                    </div>

                    <label for="Pais">Pais de Ubicación:</label>
                    <select class="form-select mb-2" name="Sele_Pais">
                        <?php
                        $sql1 = " select * from pais where Id_Pais = $datos->Id_Pais";
                        $result1 = $conexion->query($sql1);
                        $datos1 = $result1->fetch_object();
                        ?>
                        <option selected value="<?= $datos1->Id_Pais ?>"><?= $datos1->Descripcion ?></option>
                        <?php
                        $sql3 = $conexion->query("select * from pais");
                        while ($datos2 = $sql3->fetch_object()) {
                            if ($datos2->Status == "Activo" && ($datos2->Id_Pais != $datos1->Id_Pais)) {
                        ?>
                                <option value="<?= $datos2->Id_Pais ?>"><?= $datos2->Descripcion ?></option>
                        <?php
                            }
                        }

                        ?>

                    </select>

                    <label for="estatus">Estatus:</label>
                    <select class="form-select mb-2" name="estatus">
                        <option value="Activo" <?php if ($datos->Status_E == "Activo") echo 'selected'; ?>>Activo</option>
                        <option value="Inactivo" <?php if ($datos->Status_E == "Inactivo") echo 'selected'; ?>>Inactivo</option>
                    </select>

                    <div class="d-grid gap-2 d-md-block mt-3">
                        <button type="submit" class="btn btn-primary me-md-2" name="btnModificar" value="ok">Modificar</button>
                        <a href="../Lista_Estados.php" type="button" class="btn btn-secondary me-md-2">Cancelar</a>
                    </div>
                </form>
            </div>

        </div>
    </div>


    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js" integrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy" crossorigin="anonymous"></script>
</body>

</html>