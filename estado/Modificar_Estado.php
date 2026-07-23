<?php
require_once __DIR__ . '/../config/config.php';
$conexion = db();
require __DIR__ . '/Controlador_Estado_M.php';

$id = (int) ($_GET['id'] ?? 0);
$stmt = $conexion->prepare("SELECT Id_Estados, Descripcion_E, Id_Pais, Status_E FROM estado WHERE Id_Estados = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$datos = $stmt->get_result()->fetch_object();
$stmt->close();

if (!$datos) {
    redirect('Lista_Estados.php');
}

$pageTitle  = 'Modificar Estado';
$breadcrumb = 'Domicilio / Estados / Modificar';
$active     = 'estados';
require __DIR__ . '/../includes/header.php';
?>

<div class="card-surface">
    <h2 class="page-heading">Modificar estado</h2>
    <p class="page-subtitle">Actualiza los datos del estado seleccionado.</p>

    <form method="post">
        <div class="row g-3">
            <div class="col-md-3">
                <label class="form-label">Id Estado</label>
                <input type="text" class="form-control" name="IdEstado" value="<?= e($datos->Id_Estados) ?>" readonly>
            </div>
            <div class="col-md-9">
                <label class="form-label">Nombre del estado</label>
                <input type="text" class="form-control" name="NombreEstado" value="<?= e($datos->Descripcion_E) ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">País de ubicación</label>
                <select class="form-select" name="Sele_Pais" required>
                    <?php
                    // Países activos + el país actual (aunque estuviera inactivo).
                    $paises = $conexion->query("SELECT Id_Pais, Descripcion, Status FROM pais ORDER BY Descripcion ASC");
                    while ($p = $paises->fetch_object()) {
                        if ($p->Status === 'Activo' || $p->Id_Pais == $datos->Id_Pais) {
                            $sel = $p->Id_Pais == $datos->Id_Pais ? ' selected' : '';
                            echo '<option value="' . e($p->Id_Pais) . '"' . $sel . '>' . e($p->Descripcion) . '</option>';
                        }
                    }
                    ?>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Estatus</label>
                <select class="form-select" name="estatus" required>
                    <option value="Activo" <?= $datos->Status_E === 'Activo' ? 'selected' : '' ?>>Activo</option>
                    <option value="Inactivo" <?= $datos->Status_E === 'Inactivo' ? 'selected' : '' ?>>Inactivo</option>
                </select>
            </div>
        </div>
        <div class="mt-4">
            <button type="submit" class="btn btn-primary" name="btnModificar" value="ok"><i class="bi bi-check-lg"></i> Modificar</button>
            <a href="<?= url('Lista_Estados.php') ?>" class="btn btn-secondary">Cancelar</a>
        </div>
    </form>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
