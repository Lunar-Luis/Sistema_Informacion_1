<?php
require_once __DIR__ . '/config/config.php';
$conexion = db();
require __DIR__ . '/municipio/Eliminar_Municipios.php';

$pageTitle  = 'Municipios — Sistema de Información';
$breadcrumb = 'Domicilio / Municipios';
$active     = 'municipios';
$topbarAction = '<a href="' . url('municipio/Ingresar_Municipio.php') . '" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Agregar</a>';
require __DIR__ . '/includes/header.php';
?>

<div class="card-surface">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <h2 class="page-heading mb-0">Municipios registrados</h2>
        <form class="d-flex" id="searchForm" role="search">
            <input class="form-control" type="search" id="searchInput" placeholder="Buscar municipio..." aria-label="Buscar">
        </form>
    </div>

    <?php
    if (isset($_GET['success'])) {
        if ($_GET['success'] == 1) echo '<div class="alert alert-success">Municipio ingresado correctamente</div>';
        elseif ($_GET['success'] == 2) echo '<div class="alert alert-success">Municipio modificado correctamente</div>';
    }
    echo $eliminarMensaje ?? '';
    ?>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre del municipio</th>
                    <th>Estado</th>
                    <th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $result = $conexion->query("SELECT municipio.Id_Municipio, municipio.Descripcion_M, estado.Descripcion_E
                                            FROM municipio INNER JOIN estado ON municipio.Id_Estado = estado.Id_Estados
                                            ORDER BY municipio.Descripcion_M");
                while ($datos = $result->fetch_object()) {
                ?>
                    <tr>
                        <td><?= e($datos->Id_Municipio) ?></td>
                        <td><?= e($datos->Descripcion_M) ?></td>
                        <td><?= e($datos->Descripcion_E) ?></td>
                        <td class="text-end">
                            <a href="<?= url('municipio/Modificar_Municipio.php?id=' . urlencode($datos->Id_Municipio)) ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil-square"></i></a>
                            <a href="<?= url('Lista_Municipios.php?id=' . urlencode($datos->Id_Municipio)) ?>" class="btn btn-sm btn-outline-danger" data-confirm="¿Eliminar este municipio?"><i class="bi bi-trash"></i></a>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
