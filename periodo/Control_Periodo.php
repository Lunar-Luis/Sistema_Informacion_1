<?php
/** Modificación de periodo escolar. Requiere $conexion. Consultas preparadas. */
if (!empty($_POST["btnModificar"])) {
    if (!empty($_POST["NombrePeriodo"]) && !empty($_POST["FInicio"]) && !empty($_POST["FFinal"])) {
        if (preg_match('/[#$%^&*()+=\\[\]\';,.\/{}|":<>?~\\\\]/', $_POST["NombrePeriodo"])) {
            echo '<div class="alert alert-danger">El nombre del Periodo Escolar no puede contener caracteres especiales</div>';
        } else {
            $NombrePeriodo = ucfirst(strtolower(trim($_POST["NombrePeriodo"])));
            $id      = (int) $_POST["IdEscolar"];
            $FInicio = $_POST["FInicio"];
            $FFinal  = $_POST["FFinal"];

            $stmt = $conexion->prepare("SELECT Id_PeriodoE FROM periodoescolar WHERE Descripcion_PE = ? AND Id_PeriodoE != ?");
            $stmt->bind_param('si', $NombrePeriodo, $id);
            $stmt->execute();
            $duplicado = $stmt->get_result()->num_rows > 0;
            $stmt->close();

            if ($duplicado) {
                echo '<div class="alert alert-danger">El Nombre del Periodo Escolar ya se encuentra registrado</div>';
            } elseif (strtotime($FInicio) > strtotime($FFinal)) {
                echo '<div class="alert alert-danger">La Fecha Final no puede ser menor que la Fecha de Inicio</div>';
            } else {
                $stmt = $conexion->prepare("UPDATE periodoescolar SET Descripcion_PE = ?, Fecha_Inicio = ?, Fecha_Final = ? WHERE Id_PeriodoE = ?");
                $stmt->bind_param('sssi', $NombrePeriodo, $FInicio, $FFinal, $id);
                if ($stmt->execute()) {
                    $stmt->close();
                    redirect('Lista_PeriodoEscolar.php?success=2');
                }
                echo '<div class="alert alert-danger">Error al actualizar el Periodo Escolar.</div>';
                $stmt->close();
            }
        }
    } else {
        echo '<div class="alert alert-warning">Algunos campos están vacíos</div>';
    }
}
