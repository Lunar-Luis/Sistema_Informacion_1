<?php
require_once __DIR__ . '/../config/config.php';
$conexion = db();

// Procesa la modificación (consultas preparadas).
require __DIR__ . '/Controlador_Pais_M.php';

$id = (int) ($_GET['id'] ?? 0);
$stmt = $conexion->prepare("SELECT Id_Pais, Descripcion, Status FROM pais WHERE Id_Pais = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$datos = $stmt->get_result()->fetch_object();
$stmt->close();

if (!$datos) {
    redirect('Lista_Pais.php');
}

$pageTitle  = 'Modificar País';
$breadcrumb = 'Domicilio / Países / Modificar';
$active     = 'pais';
require __DIR__ . '/../includes/header.php';
?>

<div class="card-surface">
    <h2 class="page-heading">Modificar país</h2>
    <p class="page-subtitle">Actualiza los datos del país seleccionado.</p>

    <form method="post">
        <div class="row g-3">
            <div class="col-md-3">
                <label class="form-label">Id País</label>
                <input type="text" class="form-control" name="IdPais_M" value="<?= e($datos->Id_Pais) ?>" readonly>
            </div>
            <div class="col-md-9">
                <label class="form-label">Nombre del país</label>
                <input type="text" class="form-control" placeholder="Nombre del país" name="NombrePais_M" value="<?= e($datos->Descripcion) ?>" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Estatus</label>
                <select class="form-select" name="estatus_M" required>
                    <option value="Activo" <?= $datos->Status === 'Activo' ? 'selected' : '' ?>>Activo</option>
                    <option value="Inactivo" <?= $datos->Status === 'Inactivo' ? 'selected' : '' ?>>Inactivo</option>
                </select>
            </div>
        </div>
        <div class="mt-4">
            <button type="submit" class="btn btn-primary" name="btnModificar" value="ok"><i class="bi bi-check-lg"></i> Modificar</button>
            <a href="<?= url('Lista_Pais.php') ?>" class="btn btn-secondary">Cancelar</a>
        </div>
    </form>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
