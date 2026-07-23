<?php
    if (!empty($_POST["btnAgregar"])) {
        if (!empty($_POST["NombreParroquia"]) and !empty($_POST["Select_Municipio"])) {
            
            //Primero, verificamos que el nombre de la parroquia no contenga números ni caracteres especiales
            if (preg_match('/[0-9]/', $_POST["NombreParroquia"]) or preg_match('/[#$%^&*()+=\-\[\]\';,.\/{}|":<>?~\\\\]/', $_POST["NombreParroquia"]))
            {
                echo '<div class="alert alert-danger">El nombre de la Parroquia no puede contener numeros ni caracteres especiales</div>';
                
            }
            else
            {
                //Transformar a minusculas y poner en mayuscula la primera letra
                $NombreParroquia = strtolower($_POST["NombreParroquia"]);
                $NombreParroquia = ucfirst($NombreParroquia);
                
                //Verificar si el Parroquia ya existe
                $SelecMunicipio = $_POST["Select_Municipio"];
                
                $validar = "SELECT * FROM parroquia WHERE Descripcion_P='$NombreParroquia' AND Id_Municipios='$SelecMunicipio'";
                $validando = $conexion->query($validar);
                if ($validando->num_rows > 0) 
                {
                    echo '<div class="alert alert-danger">La Parroquia ya se encuentra registrado</div>';
                } 
                else 
                {
                    //Si llegamos hasta aquí pues podemos insertar.
                    $IdParroquia = $_POST["IdParroquia"];
                    $sql = $conexion->query("insert into parroquia(Id_Parroquia, Descripcion_P, Id_Municipios) values('$IdParroquia', '$NombreParroquia', '$SelecMunicipio')");
        
                    if ($sql) 
                    {
                        
                        header('location:../Lista_Parroquias.php?success=1');
                    } 
                    else 
                    {
                        echo '<div class="alert alert-danger">Error al registrar</div>';
                    }
                }
            }
            
        } 
        else 
        {
            echo '<div class="alert alert-warning">Algunos campos estan vacios</div>';
        } 
        
        ?>

        <script>
            window.history.replaceState(null, null, window.location.pathname);
        </script>

    <?php
    }

?>