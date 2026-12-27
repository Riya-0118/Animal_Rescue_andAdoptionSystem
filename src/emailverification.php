<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

function sendVerificationEmail($email, $token)
{
    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;

        $mail->Username = 'chakradharriya@gmail.com';
        $mail->Password = 'jqem psos kxii zolj';

        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        $mail->setFrom('chakradharriya@gmail.com', 'KumaCare');
        $mail->addAddress($email);

        $verificationLink =
            "http://localhost:8080/verify.php?token=" .
            urlencode($token);

        $mail->isHTML(true);
        $mail->Subject = 'Verify Your KumaCare Account';

        $mail->Body = "
            <h2>Welcome to KumaCare!</h2>
            <p>Thank you for registering.</p>
            <p>Please click the button below to verify your email.</p>
            <a href='$verificationLink'
               style='background-color:#eb5a36;
                      color:white;
                      padding:12px 20px;
                      text-decoration:none;
                      border-radius:5px;'>
                Verify Email
            </a>
        ";

        $mail->send();
        return true;

    } catch (Exception $e) {
        return false;
    }
}
?>