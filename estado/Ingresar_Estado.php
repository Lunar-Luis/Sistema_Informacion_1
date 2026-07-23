<?php
require_once __DIR__ . '/../config/config.php';
$conexion = db();
require __DIR__ . '/registro_estado.php';

$pageTitle  = 'Ingresar Estado';
$breadcrumb = 'Domicilio / Estados / Ingresar';
$active     = 'estados';
require __DIR__ . '/../includes/header.php';
?>

<div class="card-surface">
    <h2 class="page-heading">Ingresar estado</h2>
    <p class="page-subtitle">Completa los datos del nuevo estado.</p>

    <form method="post">
        <div class="row g-3">
            <div class="col-md-12">
                <label class="form-label">Nombre del estado</label>
                <input type="text" class="form-control" placeholder="Nombre del estado" name="NombreEstado" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">País de ubicación</label>
                <select class="form-select" name="Sele_Pais" required>
                    <option value="">Seleccionar un país</option>
                    <?php
                    $pais = $conexion->query("SELECT Id_Pais, Descripcion FROM pais WHERE Status = 'Activo' ORDER BY Descripcion ASC");
                    while ($p = $pais->fetch_object()) {
                        echo '<option value="' . e($p->Id_Pais) . '">' . e($p->Descripcion) . '</option>';
                    }
                    ?>
                </select>
            </div>
            <div class="col-md-6">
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
            <a href="<?= url('Lista_Estados.php') ?>" class="btn btn-secondary">Cancelar</a>
        </div>
    </form>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
