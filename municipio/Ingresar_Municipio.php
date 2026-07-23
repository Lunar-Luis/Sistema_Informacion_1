<?php
require_once __DIR__ . '/../config/config.php';
$conexion = db();
require __DIR__ . '/registro_municipio.php';

// Estados activos agrupados por país (para el select en cascada).
$estados = [];
$res = $conexion->query("SELECT Id_Estados, Descripcion_E, Id_Pais FROM estado WHERE Status_E = 'Activo' ORDER BY Descripcion_E ASC");
while ($e = $res->fetch_object()) {
    $estados[$e->Id_Pais][] = ['Id_Estados' => $e->Id_Estados, 'Descripcion_E' => $e->Descripcion_E];
}

$pageTitle  = 'Ingresar Municipio';
$breadcrumb = 'Domicilio / Municipios / Ingresar';
$active     = 'municipios';
require __DIR__ . '/../includes/header.php';
?>

<div class="card-surface">
    <h2 class="page-heading">Ingresar municipio</h2>
    <p class="page-subtitle">Selecciona el país y estado, luego escribe el nombre del municipio.</p>

    <form method="post">
        <div class="row g-3">
            <div class="col-md-12">
                <label class="form-label">Nombre del municipio</label>
                <input type="text" class="form-control" placeholder="Nombre del municipio" name="NombreMunicipio" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">País de ubicación</label>
                <select class="form-select" name="Sele_Pais" id="selPais">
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
                <label class="form-label">Estado de ubicación</label>
                <select class="form-select" name="Select_Estado" id="selEstado" required>
                    <option value="">Seleccionar un estado</option>
                </select>
            </div>
        </div>
        <div class="mt-4">
            <button type="submit" class="btn btn-primary" name="btnAgregar" value="ok"><i class="bi bi-check-lg"></i> Ingresar</button>
            <a href="<?= url('Lista_Municipios.php') ?>" class="btn btn-secondary">Cancelar</a>
        </div>
    </form>
</div>

<script>
    const estadosPorPais = <?= json_encode($estados) ?>;
    const selPais = document.getElementById('selPais');
    const selEstado = document.getElementById('selEstado');
    selPais.addEventListener('change', function () {
        selEstado.innerHTML = '<option value="">Seleccionar un estado</option>';
        (estadosPorPais[this.value] || []).forEach(e => {
            const o = document.createElement('option');
            o.value = e.Id_Estados; o.text = e.Descripcion_E;
            selEstado.appendChild(o);
        });
    });
</script>

<?php require __DIR__ . '/../includes/footer.php'; ?>
