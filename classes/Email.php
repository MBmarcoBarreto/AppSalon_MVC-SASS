<?php

namespace Classes;

use PHPMailer\PHPMailer\PHPMailer;

class Email{

    public $email;
    public $nombre;
    public $token;

    public function __construct($email , $nombre , $token){

        $this->email = $email;
        $this->nombre = $nombre;
        $this->token = $token;
    }


    public Function enviarConfirmacion()  {
        //crear el objeto de email
        $mail = new PHPMailer(); // poner true en el () para que funcione el SMTPDebug

        // $mail->SMTPDebug = 4; 
        // $mail->Debugoutput = 'html';

        $mail->isSMTP();
        $mail->Host = 'sandbox.smtp.mailtrap.io';
        $mail->SMTPAuth = true;
        $mail->Port = 2525;
        $mail->Username = '48ec0a83274956';
        $mail->Password = '3397a77e621005';
        $mail->SMTPSecure = 'tls';

        $mail->setFrom('cuentas@appsalon.com');
        $mail->addAddress('cuentas@appsalon.com','AppSalon.com');
        $mail->Subject = 'Confirma tu cuenta';

        //set HTML
        $mail->isHTML(true);
        $mail->CharSet = 'UTF-8';

        $contenido ="<html>";
        $contenido .="<p><strong>Hola ". $this->nombre . "</strong> Has creado tu cuenta en AppSalon , solo debes confirmarla presionando el siguiente enlave</p>";
        $contenido .= "<p>Presiona aqui:  <a href='http://localhost:3000/confirmar-cuenta?token=".$this->token ."'>Confirmar Cuenta</a></p>";
        $contenido .= "<p>Si tu no solicitaste esta cuenta , puedes ignorar el mensaje  </p>";
        $contenido .="</html>";

        $mail->Body = $contenido;

        //enviar mail
        $mail->send();
    }

    public function enviarInstruciones(){
        //crear el objeto de email
        $mail = new PHPMailer(); 

        $mail->isSMTP();
        $mail->Host = 'sandbox.smtp.mailtrap.io';
        $mail->SMTPAuth = true;
        $mail->Port = 2525;
        $mail->Username = '48ec0a83274956';
        $mail->Password = '3397a77e621005';
        $mail->SMTPSecure = 'tls';

        $mail->setFrom('cuentas@appsalon.com');
        $mail->addAddress('cuentas@appsalon.com','AppSalon.com');
        $mail->Subject = 'Reestrablece tu password';

        //set HTML
        $mail->isHTML(true);
        $mail->CharSet = 'UTF-8';

        $contenido ="<html>";
        $contenido .="<p><strong>Hola ". $this->nombre . "</strong> Has solicitado reestrablecer tu password , sigue el siguente enlace para hacerlo</p>";
        $contenido .= "<p>Presiona aqui:  <a href='http://localhost:3000/recuperar?token=".$this->token ."'>Reestrablecer Password</a></p>";
        $contenido .= "<p>Si tu no solicitaste esta cuenta , puedes ignorar el mensaje  </p>";
        $contenido .="</html>";

        $mail->Body = $contenido;

        //enviar mail
        $mail->send();
    }
}



