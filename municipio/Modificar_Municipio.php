<?php
require_once __DIR__ . '/../config/config.php';
$conexion = db();
require __DIR__ . '/Controlador_Municipio_M.php';

$id = (int) ($_GET['id'] ?? 0);
$stmt = $conexion->prepare("SELECT m.Id_Municipio, m.Descripcion_M, m.Id_Estado, e.Id_Pais
                            FROM municipio m INNER JOIN estado e ON m.Id_Estado = e.Id_Estados
                            WHERE m.Id_Municipio = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$datos = $stmt->get_result()->fetch_object();
$stmt->close();

if (!$datos) {
    redirect('Lista_Municipios.php');
}

// Estados activos agrupados por país.
$estados = [];
$res = $conexion->query("SELECT Id_Estados, Descripcion_E, Id_Pais FROM estado WHERE Status_E = 'Activo' ORDER BY Descripcion_E ASC");
while ($e = $res->fetch_object()) {
    $estados[$e->Id_Pais][] = ['Id_Estados' => $e->Id_Estados, 'Descripcion_E' => $e->Descripcion_E];
}

$pageTitle  = 'Modificar Municipio';
$breadcrumb = 'Domicilio / Municipios / Modificar';
$active     = 'municipios';
require __DIR__ . '/../includes/header.php';
?>

<div class="card-surface">
    <h2 class="page-heading">Modificar municipio</h2>

    <form method="post">
        <div class="row g-3">
            <div class="col-md-3">
                <label class="form-label">Id Municipio</label>
                <input type="text" class="form-control" name="IdMunicipio" value="<?= e($datos->Id_Municipio) ?>" readonly>
            </div>
            <div class="col-md-9">
                <label class="form-label">Nombre del municipio</label>
                <input type="text" class="form-control" name="NombreMunicipio" value="<?= e($datos->Descripcion_M) ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">País de ubicación</label>
                <select class="form-select" name="Sele_Pais" id="selPais">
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
            <div class="col-md-6">
                <label class="form-label">Estado de ubicación</label>
                <select class="form-select" name="Select_Estado" id="selEstado" required></select>
            </div>
        </div>
        <div class="mt-4">
            <button type="submit" class="btn btn-primary" name="btnModificar" value="ok"><i class="bi bi-check-lg"></i> Modificar</button>
            <a href="<?= url('Lista_Municipios.php') ?>" class="btn btn-secondary">Cancelar</a>
        </div>
    </form>
</div>

<script>
    const estadosPorPais = <?= json_encode($estados) ?>;
    const selPais = document.getElementById('selPais');
    const selEstado = document.getElementById('selEstado');
    const estadoActual = <?= (int) $datos->Id_Estado ?>;

    function cargarEstados(paisId, seleccionado) {
        selEstado.innerHTML = '<option value="">Seleccionar un estado</option>';
        (estadosPorPais[paisId] || []).forEach(e => {
            const o = document.createElement('option');
            o.value = e.Id_Estados; o.text = e.Descripcion_E;
            if (seleccionado && e.Id_Estados == seleccionado) o.selected = true;
            selEstado.appendChild(o);
        });
    }
    cargarEstados(selPais.value, estadoActual);
    selPais.addEventListener('change', function () { cargarEstados(this.value, null); });
</script>

<?php require __DIR__ . '/../includes/footer.php'; ?>
