<?php
require_once __DIR__ . '/../config/config.php';
$conexion = db();
require __DIR__ . '/registro_parroquia.php';

// Datos para selects en cascada.
$estados = [];
$res = $conexion->query("SELECT Id_Estados, Descripcion_E, Id_Pais FROM estado WHERE Status_E = 'Activo' ORDER BY Descripcion_E ASC");
while ($r = $res->fetch_object()) {
    $estados[$r->Id_Pais][] = ['Id_Estados' => $r->Id_Estados, 'Descripcion_E' => $r->Descripcion_E];
}
$municipios = [];
$res = $conexion->query("SELECT Id_Municipio, Descripcion_M, Id_Estado FROM municipio ORDER BY Descripcion_M ASC");
while ($r = $res->fetch_object()) {
    $municipios[$r->Id_Estado][] = ['Id_Municipio' => $r->Id_Municipio, 'Descripcion_M' => $r->Descripcion_M];
}

$pageTitle  = 'Ingresar Parroquia';
$breadcrumb = 'Domicilio / Parroquias / Ingresar';
$active     = 'parroquias';
require __DIR__ . '/../includes/header.php';
?>

<div class="card-surface">
    <h2 class="page-heading">Ingresar parroquia</h2>
    <p class="page-subtitle">Selecciona país, estado y municipio, luego escribe el nombre.</p>

    <form method="post">
        <div class="row g-3">
            <div class="col-md-12">
                <label class="form-label">Nombre de la parroquia</label>
                <input type="text" class="form-control" placeholder="Nombre de la parroquia" name="NombreParroquia" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">País</label>
                <select class="form-select" id="selPais">
                    <option value="">Seleccionar un país</option>
                    <?php
                    $pais = $conexion->query("SELECT Id_Pais, Descripcion FROM pais WHERE Status = 'Activo' ORDER BY Descripcion ASC");
                    while ($p = $pais->fetch_object()) {
                        echo '<option value="' . e($p->Id_Pais) . '">' . e($p->Descripcion) . '</option>';
                    }
                    ?>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Estado</label>
                <select class="form-select" id="selEstado"><option value="">Seleccionar un estado</option></select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Municipio</label>
                <select class="form-select" name="Select_Municipio" id="selMunicipio" required><option value="">Seleccionar un municipio</option></select>
            </div>
        </div>
        <div class="mt-4">
            <button type="submit" class="btn btn-primary" name="btnAgregar" value="ok"><i class="bi bi-check-lg"></i> Ingresar</button>
            <a href="<?= url('Lista_Parroquias.php') ?>" class="btn btn-secondary">Cancelar</a>
        </div>
    </form>
</div>

<script>
    const estadosPorPais = <?= json_encode($estados) ?>;
    const municipiosPorEstado = <?= json_encode($municipios) ?>;
    const selPais = document.getElementById('selPais');
    const selEstado = document.getElementById('selEstado');
    const selMunicipio = document.getElementById('selMunicipio');

    selPais.addEventListener('change', function () {
        selEstado.innerHTML = '<option value="">Seleccionar un estado</option>';
        selMunicipio.innerHTML = '<option value="">Seleccionar un municipio</option>';
        (estadosPorPais[this.value] || []).forEach(e => {
            const o = document.createElement('option'); o.value = e.Id_Estados; o.text = e.Descripcion_E; selEstado.appendChild(o);
        });
    });
    selEstado.addEventListener('change', function () {
        selMunicipio.innerHTML = '<option value="">Seleccionar un municipio</option>';
        (municipiosPorEstado[this.value] || []).forEach(m => {
            const o = document.createElement('option'); o.value = m.Id_Municipio; o.text = m.Descripcion_M; selMunicipio.appendChild(o);
        });
    });
</script>

<?php require __DIR__ . '/../includes/footer.php'; ?>
