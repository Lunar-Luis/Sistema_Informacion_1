<?php
require_once __DIR__ . '/config/config.php';
$conexion = db();
require __DIR__ . '/anio/Eliminar_Anio.php';

$pageTitle  = 'Años Escolares — Sistema de Información';
$breadcrumb = 'Inscripción / Año Escolar';
$active     = 'anio';
$topbarAction = '<a href="' . url('anio/Ingresar_Anio.php') . '" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Agregar</a>';
require __DIR__ . '/includes/header.php';
?>

<div class="card-surface">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <h2 class="page-heading mb-0">Años / grados escolares</h2>
        <form class="d-flex" id="searchForm" role="search">
            <input class="form-control" type="search" id="searchInput" placeholder="Buscar grado..." aria-label="Buscar">
        </form>
    </div>

    <?php
    if (isset($_GET['success'])) {
        if ($_GET['success'] == 1) echo '<div class="alert alert-success">Año escolar ingresado correctamente</div>';
        elseif ($_GET['success'] == 2) echo '<div class="alert alert-success">Año escolar modificado correctamente</div>';
    }
    echo $eliminarMensaje ?? '';
    ?>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Descripción</th>
                    <th>Nivel</th>
                    <th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $result = $conexion->query("SELECT Id_AñoE, Descripcion_AÑ, Nivel FROM añoescolar ORDER BY Id_AñoE ASC");
                while ($datos = $result->fetch_object()) {
                ?>
                    <tr>
                        <td><?= e($datos->Id_AñoE) ?></td>
                        <td><?= e($datos->Descripcion_AÑ) ?></td>
                        <td><?= e($datos->Nivel) ?></td>
                        <td class="text-end">
                            <a href="<?= url('anio/Modificar_Anio.php?id=' . urlencode($datos->Id_AñoE)) ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil-square"></i></a>
                            <a href="<?= url('Lista_Anio.php?id=' . urlencode($datos->Id_AñoE)) ?>" class="btn btn-sm btn-outline-danger" data-confirm="¿Eliminar este año escolar?"><i class="bi bi-trash"></i></a>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
