<?php
require_once __DIR__ . '/config/config.php';
$conexion = db();
require __DIR__ . '/parroquia/Eliminar_Parroquia.php';

$pageTitle  = 'Parroquias — Sistema de Información';
$breadcrumb = 'Domicilio / Parroquias';
$active     = 'parroquias';
$topbarAction = '<a href="' . url('parroquia/Ingresar_Parroquia.php') . '" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Agregar</a>';
require __DIR__ . '/includes/header.php';
?>

<div class="card-surface">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <h2 class="page-heading mb-0">Parroquias registradas</h2>
        <form class="d-flex" id="searchForm" role="search">
            <input class="form-control" type="search" id="searchInput" placeholder="Buscar parroquia..." aria-label="Buscar">
        </form>
    </div>

    <?php
    if (isset($_GET['success'])) {
        if ($_GET['success'] == 1) echo '<div class="alert alert-success">Parroquia ingresada correctamente</div>';
        elseif ($_GET['success'] == 2) echo '<div class="alert alert-success">Parroquia modificada correctamente</div>';
    }
    echo $eliminarMensaje ?? '';
    ?>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre de la parroquia</th>
                    <th>Municipio</th>
                    <th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $result = $conexion->query("SELECT parroquia.Id_Parroquia, parroquia.Descripcion_P, municipio.Descripcion_M
                                            FROM parroquia INNER JOIN municipio ON parroquia.Id_Municipios = municipio.Id_Municipio
                                            ORDER BY parroquia.Descripcion_P");
                while ($datos = $result->fetch_object()) {
                ?>
                    <tr>
                        <td><?= e($datos->Id_Parroquia) ?></td>
                        <td><?= e($datos->Descripcion_P) ?></td>
                        <td><?= e($datos->Descripcion_M) ?></td>
                        <td class="text-end">
                            <a href="<?= url('parroquia/Modificar_Parroquia.php?id=' . urlencode($datos->Id_Parroquia)) ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil-square"></i></a>
                            <a href="<?= url('Lista_Parroquias.php?id=' . urlencode($datos->Id_Parroquia)) ?>" class="btn btn-sm btn-outline-danger" data-confirm="¿Eliminar esta parroquia?"><i class="bi bi-trash"></i></a>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
