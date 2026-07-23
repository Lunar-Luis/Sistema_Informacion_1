<?php
require_once __DIR__ . '/config/config.php';
$conexion = db();
require __DIR__ . '/profesor/Eliminar_Profesor.php';

$pageTitle  = 'Profesores — Sistema de Información';
$breadcrumb = 'Personas / Profesores';
$active     = 'profesores';
$topbarAction = '<a href="' . url('profesor/Ingresar_Profesor.php') . '" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Agregar</a>';
require __DIR__ . '/includes/header.php';
?>

<div class="card-surface">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <h2 class="page-heading mb-0">Profesores registrados</h2>
        <form class="d-flex" id="searchForm" role="search">
            <input class="form-control" type="search" id="searchInput" placeholder="Buscar profesor..." aria-label="Buscar">
        </form>
    </div>

    <?php
    if (isset($_GET['success'])) {
        if ($_GET['success'] == 1) echo '<div class="alert alert-success">Profesor ingresado correctamente</div>';
        elseif ($_GET['success'] == 2) echo '<div class="alert alert-success">Profesor modificado correctamente</div>';
    }
    echo $eliminarMensaje ?? '';
    ?>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Cédula</th>
                    <th>Nombre</th>
                    <th>Apellido</th>
                    <th>Sexo</th>
                    <th>Fecha nac.</th>
                    <th>Vivienda</th>
                    <th>Teléfono</th>
                    <th>Correo</th>
                    <th>Cargo</th>
                    <th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = $conexion->query("SELECT pr.Id_Profesor, pr.Sexo, pr.FechaNacimiento, pr.CargoActual,
                        persona.Cedula, persona.Nombre, persona.Apellido, persona.Telefono1, persona.CorreoElectronico,
                        cv.Descripcion_C AS ciudad_vive
                    FROM profesor pr
                    INNER JOIN persona ON pr.Id_Persona = persona.Id_Persona
                    INNER JOIN ciudad cv ON persona.DireccionVive = cv.Id_Ciudad
                    ORDER BY pr.Id_Profesor ASC");
                while ($datos = $sql->fetch_object()) {
                ?>
                    <tr>
                        <td><?= e($datos->Id_Profesor) ?></td>
                        <td><?= e($datos->Cedula) ?></td>
                        <td><?= e($datos->Nombre) ?></td>
                        <td><?= e($datos->Apellido) ?></td>
                        <td><?= e($datos->Sexo) ?></td>
                        <td><?= e($datos->FechaNacimiento) ?></td>
                        <td><?= e($datos->ciudad_vive) ?></td>
                        <td><?= e($datos->Telefono1) ?></td>
                        <td><?= e($datos->CorreoElectronico) ?></td>
                        <td><?= e($datos->CargoActual) ?></td>
                        <td class="text-end text-nowrap">
                            <a href="<?= url('profesor/Consultar_Profesor.php?id=' . urlencode($datos->Id_Profesor)) ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-eye"></i></a>
                            <a href="<?= url('profesor/Modificar_Profesor.php?id=' . urlencode($datos->Id_Profesor)) ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil-square"></i></a>
                            <a href="<?= url('Lista_Profesor.php?id=' . urlencode($datos->Id_Profesor)) ?>" class="btn btn-sm btn-outline-danger" data-confirm="¿Eliminar este profesor?"><i class="bi bi-trash"></i></a>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
