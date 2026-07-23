<?php
if (!empty($_POST["btnAgregar"])) {
    if (!empty($_POST["NombreGrado"]) and !empty($_POST["Nivel"])) 
    {
        //Primero, verificamos que el nombre del país no contenga números ni caracteres especiales
        if (preg_match('/[#$%^&*()+=\-\[\]\';,.\/{}|":<>?~\\\\]/', $_POST["NombreGrado"]))
        {
            echo '<div class="alert alert-danger">El nombre del Grado no puede contener caracteres especiales</div>';
            
        }
        else
        {
            //Transformar a minusculas y poner en mayuscula la primera letra
            $NombreGrado = strtolower($_POST["NombreGrado"]);
            $NombreGrado = ucfirst($NombreGrado);
            
            //Verificamos si el país ya existe
            $validar = "select * from añoescolar where Descripcion_AÑ='$NombreGrado' ";
            $validando = $conexion->query($validar);

            if ($validando->num_rows > 0) 
            {
                echo '<div class="alert alert-danger">El Nombre del Grado ya se encuentra registrado</div>';
            } 
            else 
            {
                //Si llegamos hasta aquí quiere decir que todo está correcto y podemos ingresar los datos a la base de datos.
                $Nivel = $_POST["Nivel"];
                $IdEscolar = $_POST["IdEscolar"];
                $sql = $conexion->query("INSERT into añoescolar(Id_AñoE, Descripcion_AÑ, Nivel) values(  $IdEscolar, '$NombreGrado', '$Nivel')");
                
                if ($sql==1) 
                {
                    header('location:../Lista_Anio.php?success=1');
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
    } ?>

    <script>
        window.history.replaceState(null, null, window.location.pathname);
    </script>

<?php
}

?>