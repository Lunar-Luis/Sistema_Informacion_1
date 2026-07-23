<?php
/** Modificación de representante (dirección de trabajo). Requiere $conexion. */
if (!empty($_POST["btnModificar"])) {
    if (!empty($_POST["Select_Ciudad_Trabaja"])) {
        $id_padre          = (int) $_POST['IdPadre'];
        $direccion_trabajo = (int) $_POST['Select_Ciudad_Trabaja'];

        $stmt = $conexion->prepare("UPDATE padremadrerepresentante SET DireccionTrabajo = ? WHERE Id_Padre = ?");
        $stmt->bind_param('ii', $direccion_trabajo, $id_padre);
        if ($stmt->execute()) {
            $stmt->close();
            redirect('Lista_Padres.php?success=2');
        }
        echo '<div class="alert alert-danger">Error al actualizar el representante.</div>';
        $stmt->close();
    } else {
        echo '<div class="alert alert-warning">Algunos campos están vacíos</div>';
    }
}
