<div class="registro">
    <p class="registrate"> Registrate asi nos conocemos y podes comenzar a disfrutar de nuestros servicios. Somos un equipo de personas que vivimos nuestros dias rodeados de perros. Nos apasionan, vivimos para ellos y por supuesto nos formamos para poder entender todo acerca de su comportamiento y solucionar todo tipo de conductas que no sean apropiadas</p>



    <div class="registroform">
        <form class="" method="post">
            <div>
                <label for="usuario"> Usuario:</label>
                <input type="usuario" class="" id="usuario" name="registroUsuario">

                <label for="password"> Contrasena</label>
                <input type="password" class="" id="password" name="registroPassword">
            </div>
            <input type="submit" value="enviar" class="enviar">

            <?php
            $registro = ControladorFormularios::crtRegistro();
            ?>

        </form>
    </div>
</div>