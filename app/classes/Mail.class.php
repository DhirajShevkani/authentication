<?php

use PHPMailer\PHPMailer\PHPMailer;

require_once("./app/init.php");
class Mail {
    public static function getMailer(string $fromAddress, $fromName): PHPMailer {
        
        $mail = new PHPMailer();
        $mail->isSMTP(); // sets true to smtp protocol
        $mail->Host = 'sandbox.smtp.mailtrap.io'; // host name -> mailtrap(acting as gmail)
        $mail->SMTPAuth = true; //need authentication
        $mail->Port = 2525; //sets the smtp port
        $mail->Username = 'a8b7be995ff9df'; //mailtrp
        $mail->Password = '7a7e1fa4580aca'; // mailtrap
        $mail->SMTPSecure = 'tls';

        $mail->setFrom($fromAddress, $fromName); //sender
        $mail->isHTML();

        return $mail;
    }
}
?>