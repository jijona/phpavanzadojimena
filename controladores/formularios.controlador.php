<?php
class ControladorFormularios
{

    static public function crtRegistro()
    {
        if (isset($_POST["registroUsuario"])) {
            $tabla = "usuarios";
            $datos = array(

                "usuario" => $_POST["registroUsuario"],
                "password" => $_POST["registroPassword"],

            );

            $respuesta = ModeloFormularios::mdlRegistro($tabla, $datos);
            return $respuesta;
            # code...
        }
    }

    static public function crtSeleccionarRegistros($item, $valor)
    {
        $tabla = "usuarios";
        $respuesta = ModeloFormularios::mdlSeleccionarRegistros($tabla, $item, $valor);
        return $respuesta;
    }


    public function ctrIngreso()
    {
        if (isset($_POST["ingresoUsuario"])) {
            $tabla = "usuarios";
            $item = "usuario";
            $valor = $_POST["ingresoUsuario"];
            $respuesta = ModeloFormularios::mdlSeleccionarRegistros($tabla, $item, $valor);

            if ($respuesta["usuario"] == $_POST["ingresoUsuario"] && $respuesta["password"] == $_POST["ingresoPassword"]) {

                $_SESSION["validarIngreso"] = "ok";
                echo '<script>
                if ( window.histoty.replaceState ) {
                window.histoty.replaceState( null, null, window.location.href );
            }
                window.location = "index.php?ruta=registro";                
                </script>';
            } else {
                echo '<script>
                if ( window.histoty.replaceState ) {
                window.histoty.replaceState( null, null, window.location.href );
            }              
                
                </script>';
                echo '<br> <div class="alert alert-danger"> Error al ingresar al sistema, el email o la contrasena no coinciden.</div>';
            }
        }
    }
    //Actualizar registro

    static public function ctrActualizarRegistro()
    {
        if (isset($_POST["actualizarUsuario"])) {
            if ($_POST["actualizarPassword"] != "") {
                $password = $_POST["actualizarPassword"];                # code...
            } else {
                $password = $_POST["passwordActual"];
            }
            $tabla = "usuarios";
            $datos = array(
                "id" => $_POST["idUsuario"],
                "usuario" => $_POST["actualizarUsuario"],
                "password" => $password

            );
            $respuesta = ModeloFormularios::mdlActualizarRegistro($tabla, $datos);

            if ($respuesta == "ok") {
                echo '<script> 

                if ( window.history.replaceState ) {
                window.history.replaceState( null, null, window.location.href );              
                
                }
                window.location = "index.php?ruta=ingreso";               
                
                </script>';
                # code...
            }
            # code...
        }
    }
    //Eliminar
    public function ctrEliminarRegistro()
    {
        if (isset($_POST["eliminarRegistro"])) {
            $tabla = "usuarios";
            $valor = $_POST["eliminarRegistro"];

            $respuesta = ModeloFormularios::mdlEliminarRegistro($tabla, $valor);

            if ($respuesta == "ok") {
                echo '<script>
                if ( window.history.replaceState ) {
                window.history.replaceState( null, null, window.location.href );              
                
                }
                window.location = "index.php?ruta=inicio";  
                
                </script>';
                # code...
            }


            # code...
        }
    }
    //Productos
    static public function ctrSeleccionarProductos($datos){
        $tabla = "productos";
        $respuesta = ModeloFormularios::mdlSeleccionarProductos($tabla, $datos);
        return $respuesta;
    }
}
