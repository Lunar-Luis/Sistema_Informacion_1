<?php
require_once __DIR__ . '/../config/config.php';
$pageTitle  = 'Domicilio / Ingresar Periodo Escolar';
$breadcrumb = 'Domicilio / Ingresar Periodo Escolar';
$active     = 'periodo';
require __DIR__ . '/../includes/header.php';
?>
<div class="card-surface">
                <form method="post">
                    <?php
                    include "../conexion/conexion.php";
                    include "../periodo/registrar_Periodo.php";

                    function getNextId($conexion)
                    {
                        $sql = "SELECT MAX(Id_PeriodoE) AS max_id FROM periodoescolar";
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
                            <label for="ejemploid" class="form-label">Id Periodo Escolar:</label>
                            <input type="text" class="form-control" name="IdEscolar" value="<?php echo $nextId; ?>" readonly>
                        </div>
                        <div class="me-3">
                            <label for="ejemploPeriodo" class="form-label">Nombre del Periodo:</label>
                            <input type="text" class="form-control" placeholder="Nombre del Periodo" name="NombrePeriodo" required>
                        </div>
                    </div>
                    <div class="d-flex pb-2">

                        <div class="me-3 col_one_third col_last c-azul">
                            <label for="FInicio" class="form-label d-block mb-2"><u>Fecha de Inicio:</u></label>
                            <input type="date" id="FInicio" name="FInicio" class="sm-form-control" value="<?php echo isset($_POST['FInicio']) ? $_POST['FInicio'] : ''; ?>" required>
                        </div>

                        <div class="me-3 col_one_third col_last c-azul">
                            <label for="FFinal" class="form-label d-block mb-2"><u>Fecha de Final:</u></label>
                            <input type="date" id="FFinal" name="FFinal" class="sm-form-control" value="<?php echo isset($_POST['FFinal']) ? $_POST['FFinal'] : ''; ?>" required>
                        </div>
                    </div>

                    <div class="d-grid gap-2 d-md-block mt-3">
                        <button type="submit" class="btn btn-primary me-md-2" name="btnAgregar" value="ok">Ingresar</button>
                        <a href="../Lista_PeriodoEscolar.php" type="button" class="btn btn-secondary me-md-2">Cancelar</a>
                    </div>
                </form>
            </div>


    <?php require __DIR__ . '/../includes/footer.php'; ?>
