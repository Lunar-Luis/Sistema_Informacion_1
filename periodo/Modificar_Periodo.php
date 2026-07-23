<?php
require_once __DIR__ . '/../config/config.php';
$pageTitle  = 'Domicilio / Modificar Periodo Escolar';
$breadcrumb = 'Domicilio / Modificar Periodo Escolar';
$active     = 'periodo';
require __DIR__ . '/../includes/header.php';
?>
<div class="card-surface">
                <form method="post">
                    <?php

                    include "../periodo/Control_Periodo.php";

                    while ($datos = $sql->fetch_object()) { ?>
                        <div class="d-flex pb-2 border-bottom border-info">
                            <div class="me-3">
                                <label for="ejemploid" class="form-label">Id Periodo Escolar:</label>
                                <input type="text" class="form-control" name="IdEscolar" value="<?= $datos->Id_PeriodoE ?>" readonly>
                            </div>
                            <div class="me-9">
                                <label for="ejemploPeriodo" class="form-label">Nombre del Periodo:</label>
                                <input type="text" class="form-control" placeholder="Nombre del Periodo" name="NombrePeriodo" value="<?= $datos->Descripcion_PE ?>" required>
                            </div>
                        </div>
                        <div class="d-flex pb-2">

                            <div class="me-3 col_one_third col_last c-azul">
                                <label for="FInicio" class="form-label d-block mb-2"><u>Fecha de Inicio:</u></label>
                                <input type="date" id="FInicio" name="FInicio" class="sm-form-control" value="<?= $datos->Fecha_Inicio ?>" required>
                            </div>

                            <div class="me-3 col_one_third col_last c-azul">
                                <label for="FFinal" class="form-label d-block mb-2"><u>Fecha de Final:</u></label>
                                <input type="date" id="FFinal" name="FFinal" class="sm-form-control" value="<?= $datos->Fecha_Final ?>" required>
                            </div>
                        </div>
                        <div class="d-grid gap-2 d-md-block mt-3">
                            <button type="submit" class="btn btn-primary me-md-2" name="btnModificar" value="ok">Modificar</button>
                            <a href="../Lista_PeriodoEscolar.php" type="button" class="btn btn-secondary me-md-2">Cancelar</a>
                        </div>

                    <?php
                    }
                    ?>

                </form>
            </div>


    <?php require __DIR__ . '/../includes/footer.php'; ?>
