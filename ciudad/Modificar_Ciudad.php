<?php
require_once __DIR__ . '/../config/config.php';
$conexion = db();
require __DIR__ . '/Controlador_Ciudad_M.php';

$id = (int) ($_GET['id'] ?? 0);
$stmt = $conexion->prepare("SELECT c.Id_Ciudad, c.Descripcion_C, c.Id_Parroquias, p.Id_Municipios, m.Id_Estado, e.Id_Pais
                            FROM ciudad c
                            INNER JOIN parroquia p ON c.Id_Parroquias = p.Id_Parroquia
                            INNER JOIN municipio m ON p.Id_Municipios = m.Id_Municipio
                            INNER JOIN estado e ON m.Id_Estado = e.Id_Estados
                            WHERE c.Id_Ciudad = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$datos = $stmt->get_result()->fetch_object();
$stmt->close();

if (!$datos) {
    redirect('Lista_Ciudad.php');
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
$parroquias = [];
$res = $conexion->query("SELECT Id_Parroquia, Descripcion_P, Id_Municipios FROM parroquia ORDER BY Descripcion_P ASC");
while ($r = $res->fetch_object()) {
    $parroquias[$r->Id_Municipios][] = ['Id_Parroquia' => $r->Id_Parroquia, 'Descripcion_P' => $r->Descripcion_P];
}

$pageTitle  = 'Modificar Ciudad';
$breadcrumb = 'Domicilio / Ciudades / Modificar';
$active     = 'ciudad';
require __DIR__ . '/../includes/header.php';
?>

<div class="card-surface">
    <h2 class="page-heading">Modificar ciudad</h2>

    <form method="post">
        <div class="row g-3">
            <div class="col-md-3">
                <label class="form-label">Id Ciudad</label>
                <input type="text" class="form-control" name="IdCiudad" value="<?= e($datos->Id_Ciudad) ?>" readonly>
            </div>
            <div class="col-md-9">
                <label class="form-label">Nombre de la ciudad</label>
                <input type="text" class="form-control" name="NombreCiudad" value="<?= e($datos->Descripcion_C) ?>" required>
            </div>
            <div class="col-md-3">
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
            <div class="col-md-3">
                <label class="form-label">Estado</label>
                <select class="form-select" id="selEstado"></select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Municipio</label>
                <select class="form-select" id="selMunicipio"></select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Parroquia</label>
                <select class="form-select" name="Select_Parroquia" id="selParroquia" required></select>
            </div>
        </div>
        <div class="mt-4">
            <button type="submit" class="btn btn-primary" name="btnModificar" value="ok"><i class="bi bi-check-lg"></i> Modificar</button>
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
    const actual = {
        estado: <?= (int) $datos->Id_Estado ?>,
        municipio: <?= (int) $datos->Id_Municipios ?>,
        parroquia: <?= (int) $datos->Id_Parroquias ?>
    };

    function fill(sel, items, valKey, txtKey, placeholder, seleccionado) {
        sel.innerHTML = '<option value="">' + placeholder + '</option>';
        (items || []).forEach(i => {
            const o = document.createElement('option'); o.value = i[valKey]; o.text = i[txtKey];
            if (seleccionado && i[valKey] == seleccionado) o.selected = true;
            sel.appendChild(o);
        });
    }
    fill(selEstado, estadosPorPais[selPais.value], 'Id_Estados', 'Descripcion_E', 'Estado', actual.estado);
    fill(selMunicipio, municipiosPorEstado[actual.estado], 'Id_Municipio', 'Descripcion_M', 'Municipio', actual.municipio);
    fill(selParroquia, parroquiasPorMunicipio[actual.municipio], 'Id_Parroquia', 'Descripcion_P', 'Parroquia', actual.parroquia);

    selPais.addEventListener('change', function () {
        fill(selEstado, estadosPorPais[this.value], 'Id_Estados', 'Descripcion_E', 'Estado', null);
        fill(selMunicipio, [], '', '', 'Municipio', null);
        fill(selParroquia, [], '', '', 'Parroquia', null);
    });
    selEstado.addEventListener('change', function () {
        fill(selMunicipio, municipiosPorEstado[this.value], 'Id_Municipio', 'Descripcion_M', 'Municipio', null);
        fill(selParroquia, [], '', '', 'Parroquia', null);
    });
    selMunicipio.addEventListener('change', function () {
        fill(selParroquia, parroquiasPorMunicipio[this.value], 'Id_Parroquia', 'Descripcion_P', 'Parroquia', null);
    });
</script>

<?php require __DIR__ . '/../includes/footer.php'; ?>
