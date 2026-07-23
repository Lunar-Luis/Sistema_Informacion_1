<?php
require_once __DIR__ . '/config/config.php';
$conexion = db();
require __DIR__ . '/periodo/Eliminar_Periodo.php';

$pageTitle  = 'Periodos Escolares — Sistema de Información';
$breadcrumb = 'Inscripción / Periodo Escolar';
$active     = 'periodo';
$topbarAction = '<a href="' . url('periodo/Ingresar_Periodo.php') . '" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Agregar</a>';
require __DIR__ . '/includes/header.php';
?>

<div class="card-surface">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <h2 class="page-heading mb-0">Periodos escolares</h2>
        <form class="d-flex" id="searchForm" role="search">
            <input class="form-control" type="search" id="searchInput" placeholder="Buscar periodo..." aria-label="Buscar">
        </form>
    </div>

    <?php
    if (isset($_GET['success'])) {
        if ($_GET['success'] == 1) echo '<div class="alert alert-success">Periodo escolar ingresado correctamente</div>';
        elseif ($_GET['success'] == 2) echo '<div class="alert alert-success">Periodo escolar modificado correctamente</div>';
    }
    echo $eliminarMensaje ?? '';
    ?>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Descripción</th>
                    <th>Fecha inicio</th>
                    <th>Fecha final</th>
                    <th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $result = $conexion->query("SELECT Id_PeriodoE, Descripcion_PE, Fecha_Inicio, Fecha_Final FROM periodoescolar ORDER BY Fecha_Inicio DESC");
                while ($datos = $result->fetch_object()) {
                ?>
                    <tr>
                        <td><?= e($datos->Id_PeriodoE) ?></td>
                        <td><?= e($datos->Descripcion_PE) ?></td>
                        <td><?= e($datos->Fecha_Inicio) ?></td>
                        <td><?= e($datos->Fecha_Final) ?></td>
                        <td class="text-end">
                            <a href="<?= url('periodo/Modificar_Periodo.php?id=' . urlencode($datos->Id_PeriodoE)) ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil-square"></i></a>
                            <a href="<?= url('Lista_PeriodoEscolar.php?id=' . urlencode($datos->Id_PeriodoE)) ?>" class="btn btn-sm btn-outline-danger" data-confirm="¿Eliminar este periodo?"><i class="bi bi-trash"></i></a>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
