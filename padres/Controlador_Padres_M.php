<?php
if (!empty($_POST["btnModificar"])) 
{
    if (!empty($_POST["Select_Ciudad_Trabaja"])) 
    {   
        $id_padre = $_POST['IdPadre']; // Recibimos el ID del padre a modificar
        $direccion_trabajo = $_POST['Select_Ciudad_Trabaja']; // ID de la ciudad donde trabaj
        
        $sql_padre = "UPDATE padremadrerepresentante SET
                    DireccionTrabajo = ?
                    WHERE Id_Padre = ?";

        $stmt_padre = $conexion->prepare($sql_padre);
        if ($stmt_padre) 
        {
            $stmt_padre->bind_param("ii", $direccion_trabajo, $id_padre);
            if ($stmt_padre->execute()) 
            {
                header('location:../Lista_Padres.php?success=2'); // Cambiamos el mensaje de éxito
            } 
            else 
            {
                echo "Error al actualizar en padremadrerepresentante: " . $stmt_padre->error;
            }

            $stmt_padre->close();
        } 
        else 
        {
            echo "Error en la preparación de la consulta para padremadrerepresentante: " . $conexion->error;
        }
           
    }
    else 
    {
        echo '<div class="alert alert-warning">Algunos campos están vacíos</div>';
    }
} 

?>