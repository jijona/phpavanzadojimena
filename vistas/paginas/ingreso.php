<p class="ingresa"> Ingresa tus datos</p>

<div>
    <form class="ingresoform" method="post">
        <div>

            <label for="usuario"> Usuario:</label>
            <input type="usuario" class="" id="usuario" name="ingresoUsuario">

            <label for="password"> Contrasena</label>
            <input type="password" class="" id="password" name="ingresoPassword">
        </div>

        <?php
        $ingreso = new ControladorFormularios();
        $ingreso->ctrIngreso();
        ?>

        <button type="submit" class="enviar"> Ingresar</button>
    </form>
</div>