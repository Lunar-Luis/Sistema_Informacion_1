<?php
    if (!empty($_POST["btnAgregar"])) 
    {
        if (!empty($_POST["NombreEstado"]) and !empty($_POST["Sele_Pais"]) and !empty($_POST["estatus"])) 
        {
            //Primero, verificamos que el nombre del Estado no contenga números ni caracteres especiales
            if (preg_match('/[0-9]/', $_POST["NombreEstado"]) or preg_match('/[#$%^&*()+=\-\[\]\';,.\/{}|":<>?~\\\\]/', $_POST["NombreEstado"]))
            {
                echo '<div class="alert alert-danger">El nombre del Estado no puede contener numeros ni caracteres especiales</div>';
                
            }
            else
            {
                //Transformar a minusculas y poner en mayuscula la primera letra
                $NombreEstado = strtolower($_POST["NombreEstado"]);
                $NombreEstado = ucfirst($NombreEstado);
                 
                //Verificar si el estado ya existe
                /*En este caso, el nombre del estado puede estar repetido porque existe nombres de estados 
                iguales en diferentes paises, por lo que se debe verificar que 
                el estado no exista en el mismo pais*/
                
                $SelecPais=$_POST["Sele_Pais"];
                $validar = "select * from estado where Descripcion_E='$NombreEstado' AND Id_Pais='$SelecPais'";
                $validando = $conexion->query($validar);
                if ($validando->num_rows > 0) 
                {
                    echo '<div class="alert alert-danger">El Estado ya se encuentra registrado</div>';
                } 
                else 
                {
                    //Si llegamos hasta aquí quiere decir que todo está correcto y podemos ingresar los datos a la base de datos.
                    $Estatus = $_POST["estatus"];
                    $idestado = $_POST["IdEstado"];
                    $sql = $conexion->query("insert into estado(Id_Estados, Descripcion_E, Id_Pais, Status_E) values('$idestado', '$NombreEstado', '$SelecPais', '$Estatus')");
    
                    if ($sql) 
                    {
                        header('location:../Lista_Estados.php?success=1');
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