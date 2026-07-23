<?php
if (!empty($_POST["btnAgregar"])) {
    if (!empty($_POST["NombrePais"]) and !empty($_POST["estatus"])) 
    {
        //Primero, verificamos que el nombre del país no contenga números ni caracteres especiales
        if (preg_match('/[0-9]/', $_POST["NombrePais"]) or preg_match('/[#$%^&*()+=\-\[\]\';,.\/{}|":<>?~\\\\]/', $_POST["NombrePais"]))
        {
            echo '<div class="alert alert-danger">El nombre del pais no puede contener numeros ni caracteres especiales</div>';
            
        }
        else
        {
            //Transformar a minusculas y poner en mayuscula la primera letra
            $NombrePais = strtolower($_POST["NombrePais"]);
            $NombrePais = ucfirst($NombrePais);
            
            //Verificamos si el país ya existe
            $validar = "select * from pais where Descripcion='$NombrePais' ";
            $validando = $conexion->query($validar);

            if ($validando->num_rows > 0) 
            {
                echo '<div class="alert alert-danger">El Nombre del País ya se encuentra registrado</div>';
            } 
            else 
            {
                //Si llegamos hasta aquí quiere decir que todo está correcto y podemos ingresar los datos a la base de datos.
                $estatus = $_POST["estatus"];
                $idpais = $_POST["IdPais"];
                $sql = $conexion->query("INSERT into pais(Id_Pais, Descripcion, Status) values( $idpais, '$NombrePais', '$estatus')");
                
                if ($sql==1) 
                {
                    header('location:../Lista_Pais.php?success=1');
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