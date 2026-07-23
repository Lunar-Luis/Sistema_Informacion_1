<?php
require_once __DIR__ . '/../config/config.php';
$conexion = db();
require __DIR__ . '/registro_ciudad.php';

// Datos para selects en cascada (país -> estado -> municipio -> parroquia).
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
$parroquias = [];
$res = $conexion->query("SELECT Id_Parroquia, Descripcion_P, Id_Municipios FROM parroquia ORDER BY Descripcion_P ASC");
while ($r = $res->fetch_object()) {
    $parroquias[$r->Id_Municipios][] = ['Id_Parroquia' => $r->Id_Parroquia, 'Descripcion_P' => $r->Descripcion_P];
}

$pageTitle  = 'Ingresar Ciudad';
$breadcrumb = 'Domicilio / Ciudades / Ingresar';
$active     = 'ciudad';
require __DIR__ . '/../includes/header.php';
?>

<div class="card-surface">
    <h2 class="page-heading">Ingresar ciudad</h2>
    <p class="page-subtitle">Selecciona la ubicación completa, luego escribe el nombre.</p>

    <form method="post">
        <div class="row g-3">
            <div class="col-md-12">
                <label class="form-label">Nombre de la ciudad</label>
                <input type="text" class="form-control" placeholder="Nombre de la ciudad" name="NombreCiudad" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">País</label>
                <select class="form-select" id="selPais">
                    <option value="">País</option>
                    <?php
                    $pais = $conexion->query("SELECT Id_Pais, Descripcion FROM pais WHERE Status = 'Activo' ORDER BY Descripcion ASC");
                    while ($p = $pais->fetch_object()) {
                        echo '<option value="' . e($p->Id_Pais) . '">' . e($p->Descripcion) . '</option>';
                    }
                    ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Estado</label>
                <select class="form-select" id="selEstado"><option value="">Estado</option></select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Municipio</label>
                <select class="form-select" id="selMunicipio"><option value="">Municipio</option></select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Parroquia</label>
                <select class="form-select" name="Select_Parroquia" id="selParroquia" required><option value="">Parroquia</option></select>
            </div>
        </div>
        <div class="mt-4">
            <button type="submit" class="btn btn-primary" name="btnAgregar" value="ok"><i class="bi bi-check-lg"></i> Ingresar</button>
            <a href="<?= url('Lista_Ciudad.php') ?>" class="btn btn-secondary">Cancelar</a>
        </div>
    </form>
</div>

<script>
    const estadosPorPais = <?= json_encode($estados) ?>;
    const municipiosPorEstado = <?= json_encode($municipios) ?>;
    const parroquiasPorMunicipio = <?= json_encode($parroquias) ?>;
    const selPais = document.getElementById('selPais');
    const selEstado = document.getElementById('selEstado');
    const selMunicipio = document.getElementById('selMunicipio');
    const selParroquia = document.getElementById('selParroquia');

    function fill(sel, items, valKey, txtKey, placeholder) {
        sel.innerHTML = '<option value="">' + placeholder + '</option>';
        (items || []).forEach(i => { const o = document.createElement('option'); o.value = i[valKey]; o.text = i[txtKey]; sel.appendChild(o); });
    }
    selPais.addEventListener('change', function () {
        fill(selEstado, estadosPorPais[this.value], 'Id_Estados', 'Descripcion_E', 'Estado');
        fill(selMunicipio, [], '', '', 'Municipio');
        fill(selParroquia, [], '', '', 'Parroquia');
    });
    selEstado.addEventListener('change', function () {
        fill(selMunicipio, municipiosPorEstado[this.value], 'Id_Municipio', 'Descripcion_M', 'Municipio');
        fill(selParroquia, [], '', '', 'Parroquia');
    });
    selMunicipio.addEventListener('change', function () {
        fill(selParroquia, parroquiasPorMunicipio[this.value], 'Id_Parroquia', 'Descripcion_P', 'Parroquia');
    });
</script>

<?php require __DIR__ . '/../includes/footer.php'; ?>
