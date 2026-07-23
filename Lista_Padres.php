<?php
require_once __DIR__ . '/config/config.php';
$conexion = db();
require __DIR__ . '/padres/Eliminar_Padres.php';

$pageTitle  = 'Padres / Representantes — Sistema de Información';
$breadcrumb = 'Personas / Padres y Representantes';
$active     = 'padres';
$topbarAction = '<a href="' . url('padres/Ingresar_Padres.php') . '" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Agregar</a>';
require __DIR__ . '/includes/header.php';
?>

<div class="card-surface">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <h2 class="page-heading mb-0">Padres, madres y/o representantes</h2>
        <form class="d-flex" id="searchForm" role="search">
            <input class="form-control" type="search" id="searchInput" placeholder="Buscar..." aria-label="Buscar">
        </form>
    </div>

    <?php
    if (isset($_GET['success'])) {
        if ($_GET['success'] == 1) echo '<div class="alert alert-success">Representante ingresado correctamente</div>';
        elseif ($_GET['success'] == 2) echo '<div class="alert alert-success">Representante modificado correctamente</div>';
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
                    <th>Estado civil</th>
                    <th>Vivienda</th>
                    <th>Trabajo</th>
                    <th>Teléfono</th>
                    <th>Correo</th>
                    <th>Estatus</th>
                    <th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = $conexion->query("SELECT pr.Id_Padre, persona.Cedula, persona.Nombre, persona.Apellido,
                        persona.EstadoCivil, persona.Telefono1, persona.CorreoElectronico, persona.Status,
                        cv.Descripcion_C AS ciudad_vive, ct.Descripcion_C AS ciudad_trabajo
                    FROM padremadrerepresentante pr
                    INNER JOIN persona ON pr.Id_Persona = persona.Id_Persona
                    INNER JOIN ciudad cv ON persona.DireccionVive = cv.Id_Ciudad
                    INNER JOIN ciudad ct ON pr.DireccionTrabajo = ct.Id_Ciudad
                    ORDER BY pr.Id_Padre ASC");
                while ($datos = $sql->fetch_object()) {
                    $badge = $datos->Status === 'Activo' ? 'badge-active' : 'badge-inactive';
                ?>
                    <tr>
                        <td><?= e($datos->Id_Padre) ?></td>
                        <td><?= e($datos->Cedula) ?></td>
                        <td><?= e($datos->Nombre) ?></td>
                        <td><?= e($datos->Apellido) ?></td>
                        <td><?= e($datos->EstadoCivil) ?></td>
                        <td><?= e($datos->ciudad_vive) ?></td>
                        <td><?= e($datos->ciudad_trabajo) ?></td>
                        <td><?= e($datos->Telefono1) ?></td>
                        <td><?= e($datos->CorreoElectronico) ?></td>
                        <td><span class="badge-status <?= $badge ?>"><?= e($datos->Status) ?></span></td>
                        <td class="text-end text-nowrap">
                            <a href="<?= url('padres/Consultar_Padre.php?id=' . urlencode($datos->Id_Padre)) ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-eye"></i></a>
                            <a href="<?= url('padres/Modificar_Padre.php?id=' . urlencode($datos->Id_Padre)) ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil-square"></i></a>
                            <a href="<?= url('Lista_Padres.php?id=' . urlencode($datos->Id_Padre)) ?>" class="btn btn-sm btn-outline-danger" data-confirm="¿Eliminar este representante?"><i class="bi bi-trash"></i></a>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
