<?php
    if (!empty($_POST["btnAgregar"])) {
        if (!empty($_POST["NombreMunicipio"]) and !empty($_POST["Select_Estado"])) {
            
            //Primero, verificamos que el nombre del Municipio no contenga números ni caracteres especiales
            if (preg_match('/[0-9]/', $_POST["NombreMunicipio"]) or preg_match('/[#$%^&*()+=\-\[\]\';,.\/{}|":<>?~\\\\]/', $_POST["NombreMunicipio"]))
            {
                echo '<div class="alert alert-danger">El nombre del Municipio no puede contener numeros ni caracteres especiales</div>';
                
            }
            else
            {
                //Transformar a minusculas y poner en mayuscula la primera letra
                $NombreMunicipio = strtolower($_POST["NombreMunicipio"]);
                $NombreMunicipio = ucfirst($NombreMunicipio);
                
                //Verificar si el Municipio ya existe
                $SelecEstado = $_POST["Select_Estado"];
                
                $validar = "SELECT * FROM municipio WHERE Descripcion_M='$NombreMunicipio' AND Id_Estado='$SelecEstado'";
                $validando = $conexion->query($validar);
                if ($validando->num_rows > 0) 
                {
                    echo '<div class="alert alert-danger">El Municipio ya se encuentra registrado</div>';
                } 
                else 
                {
                    //Si llegamos hasta aquí pues podemos insertar.
                    $IdMunicipio = $_POST["IdMunicipio"];
                    $sql = $conexion->query("insert into municipio(Id_Municipio, Descripcion_M, Id_Estado) values('$IdMunicipio', '$NombreMunicipio', '$SelecEstado')");
        
                    if ($sql) 
                    {
                        
                        header('location:../Lista_Municipios.php?success=1');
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