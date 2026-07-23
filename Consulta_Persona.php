<?php
require_once __DIR__ . '/config/config.php';
$conexion = db();
require __DIR__ . '/personas/Eliminar_Persona.php';

$pageTitle  = 'Personas — Sistema de Información';
$breadcrumb = 'Personas / Consulta';
$active     = 'personas';
require __DIR__ . '/includes/header.php';
?>

<div class="card-surface">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <h2 class="page-heading mb-0">Personas registradas</h2>
        <form class="d-flex" id="searchForm" role="search">
            <input class="form-control" type="search" id="searchInput" placeholder="Buscar persona..." aria-label="Buscar">
        </form>
    </div>

    <?php
    if (isset($_GET['success']) && $_GET['success'] == 2) {
        echo '<div class="alert alert-success">Persona modificada correctamente</div>';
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
                    <th>Ciudad</th>
                    <th>Teléfono 1</th>
                    <th>Teléfono 2</th>
                    <th>Correo</th>
                    <th>Estatus</th>
                    <th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = $conexion->query("SELECT persona.*, ciudad.Descripcion_C AS ciudad_vive_Descripcion_C
                    FROM persona
                    INNER JOIN ciudad ON persona.DireccionVive = ciudad.Id_Ciudad
                    ORDER BY persona.Id_Persona ASC");
                while ($datos = $sql->fetch_object()) {
                    $badge = $datos->Status === 'Activo' ? 'badge-active' : 'badge-inactive';
                ?>
                    <tr>
                        <td><?= e($datos->Id_Persona) ?></td>
                        <td><?= e($datos->Cedula) ?></td>
                        <td><?= e($datos->Nombre) ?></td>
                        <td><?= e($datos->Apellido) ?></td>
                        <td><?= e($datos->EstadoCivil) ?></td>
                        <td><?= e($datos->ciudad_vive_Descripcion_C) ?></td>
                        <td><?= e($datos->Telefono1) ?></td>
                        <td><?= e($datos->Telefono2) ?></td>
                        <td><?= e($datos->CorreoElectronico) ?></td>
                        <td><span class="badge-status <?= $badge ?>"><?= e($datos->Status) ?></span></td>
                        <td class="text-end">
                            <a href="<?= url('personas/Modificar_Persona.php?id=' . urlencode($datos->Id_Persona)) ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil-square"></i></a>
                            <a href="<?= url('Consulta_Persona.php?id=' . urlencode($datos->Id_Persona)) ?>" class="btn btn-sm btn-outline-danger" data-confirm="¿Eliminar esta persona?"><i class="bi bi-trash"></i></a>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
