<?php
session_start();

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./css/estilos.css">
    <title>Document</title>
</head>

<body>

    <div class="contenedor">
        <div class="header">

            <header>
                <nav class="botonera_principal">
                    <ul>
                        <li> <a href="index.php?ruta=registro"> Registro</a></li>
                        <li> <a href="index.php?ruta=ingreso"> Ingreso</a></li>
                        <li> <a href="index.php?ruta=seleccion"> Tu Perfil</a></li>
                        <li> <a href="index.php?ruta=propuestas"> Propuestas</a></li>




                    </ul>
                </nav>

                <h1 class="educa"> EDUCA TU PERRO</h1>


            </header>


        </div>

        <section id="contenido">

            <?php
            if (isset($_GET['ruta'])) {
                if ($_GET['ruta'] == 'registro' || $_GET['ruta'] == 'ingreso' || $_GET['ruta'] == 'seleccion' || $_GET['ruta'] == 'propuestas') {
                    include "paginas/" . $_GET['ruta'] . ".php";
                    # code...
                } else {
                    include "paginas/error404.php";
                }
                # code...
            } else {
                include "paginas/registro.php";
            }


            ?>



        </section>
    </div>

</body>
<script src="vistas/js/script.js"></script>

</html>