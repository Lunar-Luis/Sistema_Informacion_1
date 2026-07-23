<?php
require_once __DIR__ . '/config/config.php';
$conexion = db();
require __DIR__ . '/estado/Eliminar_Estado.php';

$pageTitle  = 'Estados — Sistema de Información';
$breadcrumb = 'Domicilio / Estados';
$active     = 'estados';
$topbarAction = '<a href="' . url('estado/Ingresar_Estado.php') . '" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Agregar</a>';
require __DIR__ . '/includes/header.php';
?>

<div class="card-surface">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <h2 class="page-heading mb-0">Estados registrados</h2>
        <form class="d-flex" id="searchForm" role="search">
            <input class="form-control" type="search" id="searchInput" placeholder="Buscar estado..." aria-label="Buscar">
        </form>
    </div>

    <?php
    if (isset($_GET['success'])) {
        if ($_GET['success'] == 1) echo '<div class="alert alert-success">Estado ingresado correctamente</div>';
        elseif ($_GET['success'] == 2) echo '<div class="alert alert-success">Estado modificado correctamente</div>';
    }
    echo $eliminarMensaje ?? '';
    ?>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre del estado</th>
                    <th>País</th>
                    <th>Estatus</th>
                    <th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $result = $conexion->query("SELECT estado.Id_Estados, estado.Descripcion_E, estado.Status_E, pais.Descripcion
                                            FROM estado INNER JOIN pais ON estado.Id_Pais = pais.Id_Pais
                                            ORDER BY estado.Descripcion_E");
                while ($datos = $result->fetch_object()) {
                    $badge = $datos->Status_E === 'Activo' ? 'badge-active' : 'badge-inactive';
                ?>
                    <tr>
                        <td><?= e($datos->Id_Estados) ?></td>
                        <td><?= e($datos->Descripcion_E) ?></td>
                        <td><?= e($datos->Descripcion) ?></td>
                        <td><span class="badge-status <?= $badge ?>"><?= e($datos->Status_E) ?></span></td>
                        <td class="text-end">
                            <a href="<?= url('estado/Modificar_Estado.php?id=' . urlencode($datos->Id_Estados)) ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil-square"></i></a>
                            <a href="<?= url('Lista_Estados.php?id=' . urlencode($datos->Id_Estados)) ?>" class="btn btn-sm btn-outline-danger" data-confirm="¿Eliminar este estado?"><i class="bi bi-trash"></i></a>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
