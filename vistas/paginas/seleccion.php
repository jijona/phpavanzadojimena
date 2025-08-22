<?php

//Hacemos el inicio de sesion.
//si se equivoco al ingresar los datos o si no ingreso, me manda a Registro:
//solo accedo habiendo iniciado sesion.

if (!isset($_SESSION["validarIngreso"])) {
    echo '<script>
    window.location = "index.php?ruta=registro";
    </script>';
    return;
    # code...
}

//selecciono que me muestre todos los registros.
$usuarios = ControladorFormularios::crtSeleccionarRegistros(null, null);

?>

<section class="seleccion">
    <h1>Seguridad</h1>
    <p> Bienvenido al sistema de gestion de usuarios.</p>
    <p> Aca podes eliminar tus datos.</p>
    <table class="tabla">
        <thead>
            <tr>
                <th>ID</th>
                <th>Usuario</th>
                <th>Password</th>

            </tr>
        </thead>

        <tbody>

            <?php foreach ($usuarios as $key => $value): ?>
                <tr>
                    <td> <?php echo ($key + 1); ?></td>
                    <td> <?php echo $value["usuario"]; ?></td>
                    <td> <?php echo $value["password"]; ?></td>

                    <td>


                        <form method="post">
                            <input type="hidden" value="<?php echo $value["id"]; ?>" name="eliminarRegistro">
                            <button type="submit" class="boton_borrar"> Eliminar </button>

                            <?php
                            $eliminar = new ControladorFormularios();
                            $eliminar->ctrEliminarRegistro();
                            ?>

                        </form>
                        </div>
                    </td>


                </tr>
            <?php endforeach ?>

        </tbody>


    </table>
</section>