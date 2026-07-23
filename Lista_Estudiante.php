<?php
require_once __DIR__ . '/config/config.php';
$conexion = db();
require __DIR__ . '/estudiante/Eliminar_Estudiante.php';

$pageTitle  = 'Estudiantes — Sistema de Información';
$breadcrumb = 'Personas / Estudiantes';
$active     = 'estudiantes';
$topbarAction = '<a href="' . url('estudiante/Ingresar_Estudiante.php') . '" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Agregar</a>';
require __DIR__ . '/includes/header.php';
?>

<div class="card-surface">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <h2 class="page-heading mb-0">Estudiantes registrados</h2>
        <form class="d-flex" id="searchForm" role="search">
            <input class="form-control" type="search" id="searchInput" placeholder="Buscar estudiante..." aria-label="Buscar">
        </form>
    </div>

    <?php
    if (isset($_GET['success'])) {
        if ($_GET['success'] == 1) echo '<div class="alert alert-success">Estudiante ingresado correctamente</div>';
        elseif ($_GET['success'] == 2) echo '<div class="alert alert-success">Estudiante modificado correctamente</div>';
    }
    echo $eliminarMensaje ?? '';
    ?>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Cédula</th>
                    <th>Céd. estudiantil</th>
                    <th>Nombre</th>
                    <th>Apellido</th>
                    <th>Sexo</th>
                    <th>Fecha nac.</th>
                    <th>Vivienda</th>
                    <th>Teléfono</th>
                    <th>Tlf. emergencia</th>
                    <th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = $conexion->query("SELECT e.Id_Estudiante, e.CedulaEstudiantil, e.Sexo, e.FechaNacimiento, e.TelefonoEmergencia,
                        persona.Cedula, persona.Nombre, persona.Apellido, persona.Telefono1,
                        cv.Descripcion_C AS ciudad_vive
                    FROM estudiante e
                    INNER JOIN persona ON e.Id_Persona = persona.Id_Persona
                    INNER JOIN ciudad cv ON persona.DireccionVive = cv.Id_Ciudad
                    ORDER BY e.Id_Estudiante ASC");
                while ($datos = $sql->fetch_object()) {
                ?>
                    <tr>
                        <td><?= e($datos->Id_Estudiante) ?></td>
                        <td><?= e($datos->Cedula) ?></td>
                        <td><?= e($datos->CedulaEstudiantil) ?></td>
                        <td><?= e($datos->Nombre) ?></td>
                        <td><?= e($datos->Apellido) ?></td>
                        <td><?= e($datos->Sexo) ?></td>
                        <td><?= e($datos->FechaNacimiento) ?></td>
                        <td><?= e($datos->ciudad_vive) ?></td>
                        <td><?= e($datos->Telefono1) ?></td>
                        <td><?= e($datos->TelefonoEmergencia) ?></td>
                        <td class="text-end text-nowrap">
                            <a href="<?= url('estudiante/Consultar_Estudiante.php?id=' . urlencode($datos->Id_Estudiante)) ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-eye"></i></a>
                            <a href="<?= url('estudiante/Modificar_Estudiante.php?id=' . urlencode($datos->Id_Estudiante)) ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil-square"></i></a>
                            <a href="<?= url('Lista_Estudiante.php?id=' . urlencode($datos->Id_Estudiante)) ?>" class="btn btn-sm btn-outline-danger" data-confirm="¿Eliminar este estudiante?"><i class="bi bi-trash"></i></a>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
