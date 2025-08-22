<?php
require_once "controladores/formularios.controlador.php";
require_once "modelos/formularios.modelo.php";

class AjaxFormularios
{
    public $ValidarUsuario;
    public function ajaxValidarUsuario()
    {

        $item = "usuario";
        $valor = $this->ValidarUsuario;

        $respuesta = ControladorFormularios::crtSeleccionarRegistros($item, $valor);
        echo json_encode($respuesta);
    }
}

//Instancio el objeto Ajax que recibe la variable POST

if (isset($_POST["validarUsuario"])) {    # code...


    $valUsuario = new AjaxFormularios();
    $valUsuario->ValidarUsuario = $_POST["validarUsuario"];
    $valUsuario->ajaxValidarUsuario();
}
