<?php

namespace Controllers;

use Model\Cita;
use MVC\Router;
use Model\Servicios;

class APIController{
    public static function index(){
        $servicios =  Servicios::all();
        echo json_encode($servicios);
    }

    public static function guardar(){
       $cita = new Cita($_POST);

       $respuesta = $cita->guardar();

        echo json_encode($respuesta);
    }
}