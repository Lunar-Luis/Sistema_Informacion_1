<?php
require_once __DIR__ . '/../config/config.php';
$conexion = db();

// Procesa el alta (consultas preparadas).
require __DIR__ . '/registro_pais.php';

$pageTitle  = 'Ingresar País';
$breadcrumb = 'Domicilio / Países / Ingresar';
$active     = 'pais';
require __DIR__ . '/../includes/header.php';
?>

<div class="card-surface">
    <h2 class="page-heading">Ingresar país</h2>
    <p class="page-subtitle">Completa los datos del nuevo país.</p>

    <form method="post">
        <div class="row g-3">
            <div class="col-md-8">
                <label class="form-label">Nombre del país</label>
                <input type="text" class="form-control" placeholder="Nombre del país" name="NombrePais" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Estatus</label>
                <select class="form-select" name="estatus" required>
                    <option value="">Selecciona un estatus</option>
                    <option value="Activo">Activo</option>
                    <option value="Inactivo">Inactivo</option>
                </select>
            </div>
        </div>
        <div class="mt-4">
            <button type="submit" class="btn btn-primary" name="btnAgregar" value="ok"><i class="bi bi-check-lg"></i> Ingresar</button>
            <a href="<?= url('Lista_Pais.php') ?>" class="btn btn-secondary">Cancelar</a>
        </div>
    </form>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
