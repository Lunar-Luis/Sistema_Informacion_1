<?php
    if (!empty($_POST["btnAgregar"])) {
        if (!empty($_POST["NombreCiudad"]) and !empty($_POST["Select_Parroquia"])) {
            
            //Primero, verificamos que el nombre de la ciudad no contenga números ni caracteres especiales
            if (preg_match('/[0-9]/', $_POST["NombreCiudad"]) or preg_match('/[#$%^&*()+=\-\[\]\';,.\/{}|":<>?~\\\\]/', $_POST["NombreCiudad"]))
            {
                echo '<div class="alert alert-danger">El nombre de la ciudad no puede contener numeros ni caracteres especiales</div>';
                
            }
            else
            {
                //Transformar a minusculas y poner en mayuscula la primera letra
                $NombreCiudad = strtolower($_POST["NombreCiudad"]);
                $NombreCiudad = ucfirst($NombreCiudad);
                
                //Verificar si la ciudad ya existe
                $SelectParroquia = $_POST["Select_Parroquia"];
                
                $validar = "SELECT * FROM ciudad WHERE Descripcion_C='$NombreCiudad' AND Id_Parroquias='$SelectParroquia'";
                $validando = $conexion->query($validar);
                if ($validando->num_rows > 0) 
                {
                    echo '<div class="alert alert-danger">La ciudad ya se encuentra registrado</div>';
                } 
                else 
                {
                    //Si llegamos hasta aquí pues podemos insertar.
                    $IdCiudad = $_POST["IdCiudad"];
                    $sql = $conexion->query("insert into ciudad(Id_Ciudad, Descripcion_C, Id_Parroquias) values('$IdCiudad', '$NombreCiudad', '$SelectParroquia')");
        
                    if ($sql) 
                    {
                        
                        header('location:../Lista_Ciudad.php?success=1');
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