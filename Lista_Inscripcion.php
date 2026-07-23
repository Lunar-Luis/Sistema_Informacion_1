<?php
require_once __DIR__ . '/config/config.php';
$conexion = db();
require __DIR__ . '/inscripcion/Eliminar_Inscripcion.php';

$pageTitle  = 'Inscripciones — Sistema de Información';
$breadcrumb = 'Inscripción / Inscripciones';
$active     = 'inscripcion';
$topbarAction = '<a href="' . url('inscripcion/Ingresar_Inscripcion.php') . '" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Agregar</a>';
require __DIR__ . '/includes/header.php';
?>

<div class="card-surface">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <h2 class="page-heading mb-0">Inscripciones registradas</h2>
        <form class="d-flex" id="searchForm" role="search">
            <input class="form-control" type="search" id="searchInput" placeholder="Buscar inscripción..." aria-label="Buscar">
        </form>
    </div>

    <?php
    if (isset($_GET['success'])) {
        if ($_GET['success'] == 1) echo '<div class="alert alert-success">Inscripción ingresada correctamente</div>';
        elseif ($_GET['success'] == 2) echo '<div class="alert alert-success">Inscripción modificada correctamente</div>';
    }
    echo $eliminarMensaje ?? '';
    ?>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Estudiante</th>
                    <th>Periodo escolar</th>
                    <th>Año escolar</th>
                    <th>Fecha</th>
                    <th>Calificación</th>
                    <th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = $conexion->query("SELECT i.Id_Inscripcion, i.Fecha_Inscripcion, i.Calificacion,
                        p.Nombre AS Nombre_Estudiante, p.Apellido AS Apellido_Estudiante,
                        pe.Descripcion_PE AS Periodo, ae.Descripcion_AÑ AS Anio
                    FROM inscripcion i
                    JOIN estudiante e ON i.Id_Estudi = e.Id_Estudiante
                    JOIN persona p ON e.Id_Persona = p.Id_Persona
                    JOIN periodoescolar pe ON i.Id_Perio = pe.Id_PeriodoE
                    JOIN añoescolar ae ON i.Id_Ano = ae.Id_AñoE
                    ORDER BY i.Id_Inscripcion ASC");
                while ($datos = $sql->fetch_object()) {
                ?>
                    <tr>
                        <td><?= e($datos->Id_Inscripcion) ?></td>
                        <td><?= e($datos->Nombre_Estudiante . ' ' . $datos->Apellido_Estudiante) ?></td>
                        <td><?= e($datos->Periodo) ?></td>
                        <td><?= e($datos->Anio) ?></td>
                        <td><?= e($datos->Fecha_Inscripcion) ?></td>
                        <td><?= e($datos->Calificacion) ?></td>
                        <td class="text-end text-nowrap">
                            <a href="<?= url('inscripcion/Consultar_Inscripcion.php?id=' . urlencode($datos->Id_Inscripcion)) ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-eye"></i></a>
                            <a href="<?= url('inscripcion/Modificar_Inscripcion.php?id=' . urlencode($datos->Id_Inscripcion)) ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil-square"></i></a>
                            <a href="<?= url('Lista_Inscripcion.php?id=' . urlencode($datos->Id_Inscripcion)) ?>" class="btn btn-sm btn-outline-danger" data-confirm="¿Eliminar esta inscripción?"><i class="bi bi-trash"></i></a>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
