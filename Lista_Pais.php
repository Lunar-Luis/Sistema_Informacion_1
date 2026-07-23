<?php
require_once __DIR__ . '/config/config.php';
$conexion = db();

// Procesa la eliminación (usa consultas preparadas internamente).
require __DIR__ . '/pais/Eliminar_Pais.php';

$pageTitle  = 'Países — Sistema de Información';
$breadcrumb = 'Domicilio / Países';
$active     = 'pais';
$topbarAction = '<a href="' . url('pais/Ingresar_Pais.php') . '" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Agregar</a>';
require __DIR__ . '/includes/header.php';
?>

<div class="card-surface">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <div>
            <h2 class="page-heading mb-0">Países registrados</h2>
        </div>
        <form class="d-flex" id="searchForm" role="search">
            <input class="form-control" type="search" id="searchInput" placeholder="Buscar país..." aria-label="Buscar">
        </form>
    </div>

    <?php
    if (isset($_GET['success'])) {
        if ($_GET['success'] == 1) {
            echo '<div class="alert alert-success">País ingresado correctamente</div>';
        } elseif ($_GET['success'] == 2) {
            echo '<div class="alert alert-success">País modificado correctamente</div>';
        }
    }
    echo $eliminarMensaje ?? '';
    ?>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre del país</th>
                    <th>Estatus</th>
                    <th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $result = $conexion->query("SELECT Id_Pais, Descripcion, Status FROM pais ORDER BY Descripcion");
                while ($datos = $result->fetch_object()) {
                    $badge = $datos->Status === 'Activo' ? 'badge-active' : 'badge-inactive';
                ?>
                    <tr>
                        <td><?= e($datos->Id_Pais) ?></td>
                        <td><?= e($datos->Descripcion) ?></td>
                        <td><span class="badge-status <?= $badge ?>"><?= e($datos->Status) ?></span></td>
                        <td class="text-end">
                            <a href="<?= url('pais/Modificar_Pais.php?id=' . urlencode($datos->Id_Pais)) ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil-square"></i></a>
                            <a href="<?= url('Lista_Pais.php?id=' . urlencode($datos->Id_Pais)) ?>" class="btn btn-sm btn-outline-danger" data-confirm="¿Estás seguro de que deseas eliminar este país?"><i class="bi bi-trash"></i></a>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
