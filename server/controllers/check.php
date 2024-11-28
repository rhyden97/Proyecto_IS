<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/PHPMailer/Exception.php';
require_once __DIR__ . '/PHPMailer/PHPMailer.php';
require_once __DIR__ . '/PHPMailer/SMTP.php';

$mail = new PHPMailer(true);

$first_name = $_SESSION['name'] ?? '';
$last_name = $_SESSION['last'] ?? '';
$email = $_SESSION['email'] ?? '';

if (empty($email)) {
    exit();
}

try {
    $mail->SMTPDebug = 0;
    $mail->isSMTP();
    $mail->Host = getenv('SMTP_HOST') ?: 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = getenv('SMTP_USER') ?: '';
    $mail->Password = getenv('SMTP_PASS') ?: '';
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
    $mail->Port = intval(getenv('SMTP_PORT') ?: 465);

    if (empty($mail->Username) || empty($mail->Password)) {
        exit();
    }

    $mail->setFrom($mail->Username, 'Clínica Virgen de las Nieves');
    $mail->addAddress($email, $first_name . ' ' . $last_name);
    $mail->isHTML(true);
    $mail->CharSet = 'UTF-8';
    $mail->Subject = 'Bienvenido a Clínica Virgen de las Nieves';
    $mail->Body = "Estimado/a {$first_name} {$last_name}, su cuenta ha sido creada exitosamente.";
    $mail->send();
} catch (Exception $e) {
}
?>