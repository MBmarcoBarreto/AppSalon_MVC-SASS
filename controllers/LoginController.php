<?php

namespace Controllers;

use MVC\Router;
use Classes\Email;
use Model\Usuarios;

class LoginController{
    public static function login(Router $router){
        $alertas = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST'){
            $auth = new Usuarios($_POST);

            $alertas = $auth->validarLogin();

            if (empty($alertas)) {
                //comprobar que exista el usuario
                $usuario =  Usuarios::where('email', $auth->email);

                if ($usuario) {
                    //verificar password
                    if ($usuario->comprobarPasswordAndVerificado($auth->password)) {
                       session_start();

                       $_SESSION['id'] = $usuario->id;
                        $_SESSION['nombre'] = $usuario->nombre . " " .$usuario->apellido ;
                        $_SESSION['email'] = $usuario->email;
                        $_SESSION['login'] = true;

                       if ($usuario->admin === '1') {
                        $_SESSION['admin'] = $usuario->admin ?? null;

                         header('Location: /admin');
                       } else {
                        header('Location: /cita');
                       }
                       
                    }
                 } else {
                     Usuarios::setAlerta('error','Usuario no encontrado');
                 }
            }
        }

        $alertas = Usuarios::getAlertas();
        $router->render('auth/login',[
            'alertas'=> $alertas
        ]);

    }

    public static function logout(){

    }

    public static function olvide(Router $router){
        $alertas = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST'){
            $auth = new Usuarios($_POST);

            $alertas = $auth->validarEmail();

            if (empty($alertas)){
                $usuario = Usuarios::where('email', $auth->email);

                if ($usuario && $usuario->confirmado === '1') {
                    //Generar un token
                    $usuario->crearToken();
                    $usuario->guardar();

                    // enviar al email
                    $email = new Email($usuario->email,$usuario->nombre, $usuario->token);
                    $email->enviarInstruciones();

                    Usuarios::setAlerta('exito','Revisa el email');
                }else {
                  Usuarios::setAlerta('error','El usuario no existe o no esta confirmado');
                }
            }
        }
        $alertas = Usuarios::getAlertas();
        $router->render('auth/olvide-password',[
            'alertas'=> $alertas
        ]);
    }

    public static function recuperar(Router $router){
        $alertas = [];
        $error = false;

        $token = s($_GET['token']);

        //buscar usuario por su token
        $usuario = Usuarios::where('token', $token);

        if (empty($usuario)) {
           Usuarios::setAlerta('error','Token no valido..');
            $error = true;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST'){
            //leer el nuevo password y guardarlo
            $password = new Usuarios($_POST);
            $alertas = $password->validarPassword();
;
            if (empty($alertas)) {
                $usuario->password = null;

                $usuario->password =  $password->password;
                $usuario->hashPassword();
                $usuario->token = null;

                $resultado = $usuario->guardar();
                if ($resultado) {
                    header('Location: /');
                }
            }
        }
        $alertas = Usuarios::getAlertas();
        $router->render('auth/recuperar-password',[
            'alertas'=> $alertas,
            'error' => $error    
        ]);
    }

    public static function crear(Router $router){
        $usuario = new Usuarios;

        $alertas = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
           $usuario->sincronizar($_POST);

           $alertas= $usuario->validarNuevaCuenta();

           //revisar que alertas esta vacio
           if (empty($alertas)) {
            //verificar que el usuario no este registratodo
              $resultado =  $usuario->existeUsuario();

                if ($resultado->num_rows) {
                    $alertas = Usuarios::getAlertas();
                }else {
                    //hashear el password
                    $usuario->hashPassword();

                    //generar un token unico
                    $usuario->crearToken(); 

                    //enviar el email
                    $email = new Email($usuario->email,$usuario->nombre, $usuario->token);

                    $email->enviarConfirmacion();

                    //crear el usuario 
                    $resultado = $usuario->guardar();

                    if($resultado){
                        header('Location: /mensaje');
                    }
                    
                }
           }
        }

        $router->render('auth/crear-cuenta',[
            'usuarios' => $usuario,
            'alertas'=> $alertas

        ]);
    }

    public static function mensaje(Router $router){
        $router->render('/auth/mensaje',[]);
    }

    public static function confirmar(Router $router) {
        $alertas = [];
        $token = s($_GET['token']);
        $usuario =  Usuarios::where('token', $token);

        if (empty($usuario)) {
            //mostrar mensaje de error 
            Usuarios::setAlerta('error','Token no valido..');
        } else {
            //modificar a usuario confirmado
            $usuario->confirmado = "1";
            $usuario->token = null;
            $usuario->guardar();
            Usuarios::setAlerta('exito','Cuenta comprobada Correctamente');
        }
        //obtener las alertas
        $alertas = Usuarios::getAlertas();

        //renderizar las vistas
        $router->render('/auth/confirmar-cuenta',[
            'alertas'=> $alertas
        ]);
    }

}