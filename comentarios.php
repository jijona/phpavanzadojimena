<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <?php
    $fecha_actual = date("d/M/Y");
    $texto = "<h3> Nombre: " . $_POST['nombre'] . " " . "Apellido: " . $_POST['apellido'] . "</h3>" . "\n" . "<p> Consulta: " . $_POST['msj'] . "</p>" . "\n" . "<h5>" . "Fecha comentario: " . $fecha_actual . "</h5>";

    $archivo = fopen('comentario.txt', 'a');


    fputs($archivo, $texto);


    echo "<p> Consulta enviada.</p>";


    ?>
</body>

</html>