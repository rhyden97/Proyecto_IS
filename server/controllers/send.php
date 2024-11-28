<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/PHPMailer/Exception.php';
require_once __DIR__ . '/PHPMailer/PHPMailer.php';
require_once __DIR__ . '/PHPMailer/SMTP.php';
require_once __DIR__ . '/../database/conection.php';

$mail = new PHPMailer(true);

$patient_id = intval($_POST['user_id'] ?? 0);
$doctor_id = intval($_POST['doctor'] ?? 0);
$appointment_date = trim($_POST['appointment_date'] ?? '');
$appointment_time = trim($_POST['time'] ?? '');

$sql = "SELECT first_name, last_name, email FROM patients WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $patient_id);
$stmt->execute();
$patient = $stmt->get_result()->fetch_assoc();
$stmt->close();
$conn->close();

if (!$patient) {
    exit();
}

$first_name = $patient['first_name'];
$last_name = $patient['last_name'];
$email = $patient['email'];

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
    $mail->Subject = 'Confirmación de Cita Médica';
    $mail->Body = "Estimado/a {$first_name} {$last_name}, su cita médica ha sido confirmada para el {$appointment_date} a las {$appointment_time}.";
    $mail->send();
} catch (Exception $e) {
}
?>