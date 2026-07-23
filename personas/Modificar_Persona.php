<?php
require_once __DIR__ . '/../config/config.php';
$conexion = db();
require __DIR__ . '/Controlador_Persona_M.php';

$id = (int) ($_GET['id'] ?? 0);

// Persona + ubicación actual (país/estado/municipio/parroquia derivados de la ciudad).
$stmt = $conexion->prepare("SELECT persona.*, e.Id_Pais AS Id_Pais, m.Id_Estado AS Id_Estado,
                                   p.Id_Municipios AS Id_Municipio, c.Id_Parroquias AS Id_Parroquia
                            FROM persona
                            INNER JOIN ciudad c ON persona.DireccionVive = c.Id_Ciudad
                            INNER JOIN parroquia p ON c.Id_Parroquias = p.Id_Parroquia
                            INNER JOIN municipio m ON p.Id_Municipios = m.Id_Municipio
                            INNER JOIN estado e ON m.Id_Estado = e.Id_Estados
                            WHERE persona.Id_Persona = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$datos = $stmt->get_result()->fetch_object();
$stmt->close();

if (!$datos) {
    redirect('Consulta_Persona.php');
}

// Datos para selects en cascada de ubicación.
$estados = [];
$res = $conexion->query("SELECT Id_Estados, Descripcion_E, Id_Pais FROM estado WHERE Status_E = 'Activo' ORDER BY Descripcion_E ASC");
while ($r = $res->fetch_object()) $estados[$r->Id_Pais][] = ['Id_Estados' => $r->Id_Estados, 'Descripcion_E' => $r->Descripcion_E];
$municipios = [];
$res = $conexion->query("SELECT Id_Municipio, Descripcion_M, Id_Estado FROM municipio ORDER BY Descripcion_M ASC");
while ($r = $res->fetch_object()) $municipios[$r->Id_Estado][] = ['Id_Municipio' => $r->Id_Municipio, 'Descripcion_M' => $r->Descripcion_M];
$parroquias = [];
$res = $conexion->query("SELECT Id_Parroquia, Descripcion_P, Id_Municipios FROM parroquia ORDER BY Descripcion_P ASC");
while ($r = $res->fetch_object()) $parroquias[$r->Id_Municipios][] = ['Id_Parroquia' => $r->Id_Parroquia, 'Descripcion_P' => $r->Descripcion_P];
$ciudades = [];
$res = $conexion->query("SELECT Id_Ciudad, Descripcion_C, Id_Parroquias FROM ciudad ORDER BY Descripcion_C ASC");
while ($r = $res->fetch_object()) $ciudades[$r->Id_Parroquias][] = ['Id_Ciudad' => $r->Id_Ciudad, 'Descripcion_C' => $r->Descripcion_C];

$estadoCivil = ['Soltero', 'Casado', 'Divorciado', 'Viudo'];

$pageTitle  = 'Modificar Persona';
$breadcrumb = 'Personas / Modificar';
$active     = 'personas';
require __DIR__ . '/../includes/header.php';
?>

<div class="card-surface">
    <h2 class="page-heading">Modificar persona</h2>

    <form method="post">
        <div class="row g-3">
            <div class="col-md-2">
                <label class="form-label">ID</label>
                <input type="text" class="form-control" name="IdPersona" value="<?= e($datos->Id_Persona) ?>" readonly>
            </div>
            <div class="col-md-3">
                <label class="form-label">Cédula</label>
                <input type="text" class="form-control" name="CedulaPersona" value="<?= e($datos->Cedula) ?>" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">Nombre</label>
                <input type="text" class="form-control" name="NombrePersona" value="<?= e($datos->Nombre) ?>" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Apellido</label>
                <input type="text" class="form-control" name="ApellidoPersona" value="<?= e($datos->Apellido) ?>" required>
            </div>

            <div class="col-md-3">
                <label class="form-label">Estado civil</label>
                <select class="form-select" name="Sele_EstadoCivil">
                    <?php foreach ($estadoCivil as $ec): ?>
                        <option value="<?= $ec ?>" <?= $datos->EstadoCivil === $ec ? 'selected' : '' ?>><?= $ec ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Estatus</label>
                <select class="form-select" name="estatus">
                    <option value="Activo" <?= $datos->Status === 'Activo' ? 'selected' : '' ?>>Activo</option>
                    <option value="Inactivo" <?= $datos->Status === 'Inactivo' ? 'selected' : '' ?>>Inactivo</option>
                </select>
            </div>
        </div>

        <h6 class="mt-4 mb-2 text-muted">Dónde vive</h6>
        <div class="row g-3">
            <div class="col-md"><label class="form-label">País</label>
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
            <div class="col-md"><label class="form-label">Estado</label><select class="form-select" id="selEstado"></select></div>
            <div class="col-md"><label class="form-label">Municipio</label><select class="form-select" id="selMunicipio"></select></div>
            <div class="col-md"><label class="form-label">Parroquia</label><select class="form-select" id="selParroquia"></select></div>
            <div class="col-md"><label class="form-label">Ciudad</label><select class="form-select" name="Select_Ciudad_Vive" id="selCiudad" required></select></div>
        </div>

        <div class="row g-3 mt-1">
            <div class="col-md-3">
                <label class="form-label">Teléfono N°1</label>
                <input type="text" class="form-control" name="TelefonoPersona1" value="<?= e($datos->Telefono1) ?>" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">Teléfono N°2 (opcional)</label>
                <input type="text" class="form-control" name="TelefonoPersona2" value="<?= e($datos->Telefono2) ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Correo electrónico</label>
                <input type="email" class="form-control" name="CorreoPersona" value="<?= e($datos->CorreoElectronico) ?>" required>
            </div>
        </div>

        <div class="mt-4">
            <button type="submit" class="btn btn-primary" name="btnModificar" value="ok"><i class="bi bi-check-lg"></i> Modificar</button>
            <a href="<?= url('Consulta_Persona.php') ?>" class="btn btn-secondary">Cancelar</a>
        </div>
    </form>
</div>

<script>
    const estadosPorPais = <?= json_encode($estados) ?>;
    const municipiosPorEstado = <?= json_encode($municipios) ?>;
    const parroquiasPorMunicipio = <?= json_encode($parroquias) ?>;
    const ciudadesPorParroquia = <?= json_encode($ciudades) ?>;
    const actual = {
        estado: <?= (int) $datos->Id_Estado ?>, municipio: <?= (int) $datos->Id_Municipio ?>,
        parroquia: <?= (int) $datos->Id_Parroquia ?>, ciudad: <?= (int) $datos->DireccionVive ?>
    };
    const selPais = document.getElementById('selPais');
    const selEstado = document.getElementById('selEstado');
    const selMunicipio = document.getElementById('selMunicipio');
    const selParroquia = document.getElementById('selParroquia');
    const selCiudad = document.getElementById('selCiudad');

    function fill(sel, items, valKey, txtKey, ph, seleccionado) {
        sel.innerHTML = '<option value="">' + ph + '</option>';
        (items || []).forEach(i => {
            const o = document.createElement('option'); o.value = i[valKey]; o.text = i[txtKey];
            if (seleccionado && i[valKey] == seleccionado) o.selected = true;
            sel.appendChild(o);
        });
    }
    fill(selEstado, estadosPorPais[selPais.value], 'Id_Estados', 'Descripcion_E', 'Estado', actual.estado);
    fill(selMunicipio, municipiosPorEstado[actual.estado], 'Id_Municipio', 'Descripcion_M', 'Municipio', actual.municipio);
    fill(selParroquia, parroquiasPorMunicipio[actual.municipio], 'Id_Parroquia', 'Descripcion_P', 'Parroquia', actual.parroquia);
    fill(selCiudad, ciudadesPorParroquia[actual.parroquia], 'Id_Ciudad', 'Descripcion_C', 'Ciudad', actual.ciudad);

    selPais.addEventListener('change', function () {
        fill(selEstado, estadosPorPais[this.value], 'Id_Estados', 'Descripcion_E', 'Estado', null);
        fill(selMunicipio, [], '', '', 'Municipio', null);
        fill(selParroquia, [], '', '', 'Parroquia', null);
        fill(selCiudad, [], '', '', 'Ciudad', null);
    });
    selEstado.addEventListener('change', function () {
        fill(selMunicipio, municipiosPorEstado[this.value], 'Id_Municipio', 'Descripcion_M', 'Municipio', null);
        fill(selParroquia, [], '', '', 'Parroquia', null);
        fill(selCiudad, [], '', '', 'Ciudad', null);
    });
    selMunicipio.addEventListener('change', function () {
        fill(selParroquia, parroquiasPorMunicipio[this.value], 'Id_Parroquia', 'Descripcion_P', 'Parroquia', null);
        fill(selCiudad, [], '', '', 'Ciudad', null);
    });
    selParroquia.addEventListener('change', function () {
        fill(selCiudad, ciudadesPorParroquia[this.value], 'Id_Ciudad', 'Descripcion_C', 'Ciudad', null);
    });
</script>

<?php require __DIR__ . '/../includes/footer.php'; ?>
