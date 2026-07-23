<?php
require_once __DIR__ . '/../config/config.php';
$pageTitle  = 'Domicilio / Modificar Año Escolar';
$breadcrumb = 'Domicilio / Modificar Año Escolar';
$active     = 'anio';
require __DIR__ . '/../includes/header.php';
?>
<div class="card-surface">
                <form method="post">
                    <?php

                    include "../anio/Controlador_Anio.php";

                    while ($datos = $sql->fetch_object()) { ?>
                        <div class="d-flex pb-2 border-bottom border-info">
                            <div class="me-3">
                                <label for="ejemploid" class="form-label">Id Año Escolar:</label>
                                <input type="text" class="form-control" name="IdEscolar" value="<?= $datos->Id_AñoE ?>" readonly>
                            </div>
                            <div class="me-9">
                                <label for="ejemploPais" class="form-label">Nombre del Grado:</label>
                                <input type="text" class="form-control" placeholder="Nombre del Grado" name="NombreGrado" value="<?= $datos->Descripcion_AÑ ?>" required>
                            </div>
                        </div>
                        <div class="d-flex pb-2">
                            <div class="me-2">
                                <label for="Nivel">Nivel:</label>
                                <select class="form-select" name="Nivel">
                                    <option value="Primaria" <?php if ($datos->Nivel == "Primaria") echo 'selected'; ?>>Primaria</option>
                                    <option value="Secundaria" <?php if ($datos->Nivel == "Secundaria") echo 'selected'; ?>>Secundaria</option>
                                </select>
                            </div>
                        </div>
                        <div class="d-grid gap-2 d-md-block mt-3">
                            <button type="submit" class="btn btn-primary me-md-2" name="btnModificar" value="ok">Modificar</button>
                            <a href="../Lista_Anio.php" type="button" class="btn btn-secondary me-md-2">Cancelar</a>
                        </div>

                    <?php
                    }
                    ?>

                </form>
            </div>


    <?php require __DIR__ . '/../includes/footer.php'; ?>
