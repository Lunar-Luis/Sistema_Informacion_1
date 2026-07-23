<?php
require_once __DIR__ . '/../config/config.php';
$pageTitle  = 'Domicilio / Ingresar Año Escolar';
$breadcrumb = 'Domicilio / Ingresar Año Escolar';
$active     = 'anio';
require __DIR__ . '/../includes/header.php';
?>
<div class="card-surface">
                <form method="post">
                    <?php
                    include "../conexion/conexion.php";
                    include "../anio/registro_Anio.php";

                    function getNextId($conexion)
                    {
                        $sql = "SELECT MAX(	Id_AñoE) AS max_id FROM añoescolar";
                        $result = $conexion->query($sql);
                        $row = $result->fetch_assoc();
                        $nextId = $row['max_id'] + 1;
                        return $nextId;
                    }

                    // Obtener el siguiente ID
                    $nextId = getNextId($conexion);

                    ?>
                    <div class="d-flex pb-2 border-bottom border-info">
                        <div class="me-3">
                            <label for="ejemploid" class="form-label">Id Año Escolar:</label>
                            <input type="text" class="form-control" name="IdEscolar" value="<?php echo $nextId; ?>" readonly>
                        </div>
                        <div class="me-3">
                            <label for="ejemploGrado" class="form-label">Nombre del Grado:</label>
                            <input type="text" class="form-control" placeholder="Nombre del Grado" name="NombreGrado" required>
                        </div>
                    </div>
                    <div class="d-flex pb-2">
                        <div class="me-2">
                            <label for="Nivel">Nivel:</label>
                            <select class="form-select mb-2" name="Nivel" required>
                                <option value="">Selecciona un Nivel</option>
                                <option value="Primaria">Primaria</option>
                                <option value="Secundaria">Secundaria</option>
                            </select>
                        </div>
                    </div>
                    <div class="d-grid gap-2 d-md-block mt-3">
                        <button type="submit" class="btn btn-primary me-md-2" name="btnAgregar" value="ok">Ingresar</button>
                        <a href="../Lista_Anio.php" type="button" class="btn btn-secondary me-md-2">Cancelar</a>
                    </div>
                </form>
            </div>


    <?php require __DIR__ . '/../includes/footer.php'; ?>
