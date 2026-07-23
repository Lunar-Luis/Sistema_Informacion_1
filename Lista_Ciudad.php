<?php
require_once __DIR__ . '/config/config.php';
$conexion = db();
require __DIR__ . '/ciudad/Eliminar_Ciudad.php';

$pageTitle  = 'Ciudades — Sistema de Información';
$breadcrumb = 'Domicilio / Ciudades';
$active     = 'ciudad';
$topbarAction = '<a href="' . url('ciudad/Ingresar_Ciudad.php') . '" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Agregar</a>';
require __DIR__ . '/includes/header.php';
?>

<div class="card-surface">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <h2 class="page-heading mb-0">Ciudades registradas</h2>
        <form class="d-flex" id="searchForm" role="search">
            <input class="form-control" type="search" id="searchInput" placeholder="Buscar ciudad..." aria-label="Buscar">
        </form>
    </div>

    <?php
    if (isset($_GET['success'])) {
        if ($_GET['success'] == 1) echo '<div class="alert alert-success">Ciudad ingresada correctamente</div>';
        elseif ($_GET['success'] == 2) echo '<div class="alert alert-success">Ciudad modificada correctamente</div>';
    }
    echo $eliminarMensaje ?? '';
    ?>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre de la ciudad</th>
                    <th>Parroquia</th>
                    <th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $result = $conexion->query("SELECT ciudad.Id_Ciudad, ciudad.Descripcion_C, parroquia.Descripcion_P
                                            FROM ciudad INNER JOIN parroquia ON ciudad.Id_Parroquias = parroquia.Id_Parroquia
                                            ORDER BY ciudad.Descripcion_C");
                while ($datos = $result->fetch_object()) {
                ?>
                    <tr>
                        <td><?= e($datos->Id_Ciudad) ?></td>
                        <td><?= e($datos->Descripcion_C) ?></td>
                        <td><?= e($datos->Descripcion_P) ?></td>
                        <td class="text-end">
                            <a href="<?= url('ciudad/Modificar_Ciudad.php?id=' . urlencode($datos->Id_Ciudad)) ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil-square"></i></a>
                            <a href="<?= url('Lista_Ciudad.php?id=' . urlencode($datos->Id_Ciudad)) ?>" class="btn btn-sm btn-outline-danger" data-confirm="¿Eliminar esta ciudad?"><i class="bi bi-trash"></i></a>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
