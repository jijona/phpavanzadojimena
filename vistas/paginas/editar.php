<?php
if (isset($_GET["id"])) {
    $item = "id";
    $valor = $_GET["id"];
    $usuario = ControladorFormularios::crtSeleccionarRegistros($item, $valor);
    # code...
}


?>

<div>
    <form class="" method="post">

        <label for="usuario"> Nombre:</label>
        <input type="text" value="<?php echo $usuario['usuario'] ?>" placeholder="Escribi tu usuario" id="usuario" name="actualizarUsuario">


        <label for="password"> Contrasena</label>
        <input type="password" value="<?php echo $usuario['password'] ?>" id="password" name="actualizarPassword">

        <input type="hidden" value="<?php echo $usuario['id'] ?>" name="idUsuario">

        <?php
        $actualizar = ControladorFormularios::ctrActualizarRegistro();
        if ($actualizar == "ok") {
            echo '<script> 
            if ( window.history.replaceState ) {
            window.history.replaceState( null, null, window.location.href );
        }
            
            </script>';

            echo '<div class="alert"> El usuario ha sido actualizado</div>';            # code...
        }
        ?>



        <button type="submit" class="btn"> Actualizar</button>
    </form>
</div>