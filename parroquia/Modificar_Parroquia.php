<?php
require_once __DIR__ . '/../config/config.php';
$conexion = db();
require __DIR__ . '/Controlador_Parroquia_M.php';

$id = (int) ($_GET['id'] ?? 0);
$stmt = $conexion->prepare("SELECT p.Id_Parroquia, p.Descripcion_P, p.Id_Municipios, m.Id_Estado, e.Id_Pais
                            FROM parroquia p
                            INNER JOIN municipio m ON p.Id_Municipios = m.Id_Municipio
                            INNER JOIN estado e ON m.Id_Estado = e.Id_Estados
                            WHERE p.Id_Parroquia = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$datos = $stmt->get_result()->fetch_object();
$stmt->close();

if (!$datos) {
    redirect('Lista_Parroquias.php');
}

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

$pageTitle  = 'Modificar Parroquia';
$breadcrumb = 'Domicilio / Parroquias / Modificar';
$active     = 'parroquias';
require __DIR__ . '/../includes/header.php';
?>

<div class="card-surface">
    <h2 class="page-heading">Modificar parroquia</h2>

    <form method="post">
        <div class="row g-3">
            <div class="col-md-3">
                <label class="form-label">Id Parroquia</label>
                <input type="text" class="form-control" name="IdParroquia" value="<?= e($datos->Id_Parroquia) ?>" readonly>
            </div>
            <div class="col-md-9">
                <label class="form-label">Nombre de la parroquia</label>
                <input type="text" class="form-control" name="NombreParroquia" value="<?= e($datos->Descripcion_P) ?>" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">País</label>
                <select class="form-select" id="selPais">
                    <?php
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
            <div class="col-md-4">
                <label class="form-label">Estado</label>
                <select class="form-select" id="selEstado"></select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Municipio</label>
                <select class="form-select" name="Select_Municipio" id="selMunicipio" required></select>
            </div>
        </div>
        <div class="mt-4">
            <button type="submit" class="btn btn-primary" name="btnModificar" value="ok"><i class="bi bi-check-lg"></i> Modificar</button>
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
    const estadoActual = <?= (int) $datos->Id_Estado ?>;
    const municipioActual = <?= (int) $datos->Id_Municipios ?>;

    function cargarEstados(paisId, sel) {
        selEstado.innerHTML = '<option value="">Seleccionar un estado</option>';
        (estadosPorPais[paisId] || []).forEach(e => {
            const o = document.createElement('option'); o.value = e.Id_Estados; o.text = e.Descripcion_E;
            if (sel && e.Id_Estados == sel) o.selected = true;
            selEstado.appendChild(o);
        });
    }
    function cargarMunicipios(estadoId, sel) {
        selMunicipio.innerHTML = '<option value="">Seleccionar un municipio</option>';
        (municipiosPorEstado[estadoId] || []).forEach(m => {
            const o = document.createElement('option'); o.value = m.Id_Municipio; o.text = m.Descripcion_M;
            if (sel && m.Id_Municipio == sel) o.selected = true;
            selMunicipio.appendChild(o);
        });
    }
    cargarEstados(selPais.value, estadoActual);
    cargarMunicipios(estadoActual, municipioActual);
    selPais.addEventListener('change', function () { cargarEstados(this.value, null); selMunicipio.innerHTML = '<option value="">Seleccionar un municipio</option>'; });
    selEstado.addEventListener('change', function () { cargarMunicipios(this.value, null); });
</script>

<?php require __DIR__ . '/../includes/footer.php'; ?>
