<?php
session_start();
require_once __DIR__ . '/../database/conection.php';

if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'patients') {
    header("Location: ../../client/views/login.php");
    exit();
}

$patient_id = $_SESSION['id'];
$appointment_date = trim($_POST['appointment_date'] ?? '');
$doctor_id = intval($_POST['doctor'] ?? 0);
$appointment_time = trim($_POST['time'] ?? '');
$status = 'scheduled';

if (empty($appointment_date) || empty($doctor_id) || empty($appointment_time)) {
    $_SESSION['error'] = "Por favor, seleccione todos los campos para agendar su cita.";
    header("Location: ../../client/views/patient/dashboard.php");
    exit();
}

$checkSql = "SELECT appointment_id FROM appointments WHERE doctor_id = ? AND appointment_date = ? AND appointment_time = ? AND status = 'scheduled'";
$checkStmt = $conn->prepare($checkSql);
$checkStmt->bind_param("iss", $doctor_id, $appointment_date, $appointment_time);
$checkStmt->execute();
$checkRes = $checkStmt->get_result();

if ($checkRes->num_rows > 0) {
    $checkStmt->close();
    $_SESSION['error'] = "El doctor ya tiene una cita programada en ese horario. Por favor seleccione otro.";
    header("Location: ../../client/views/patient/dashboard.php");
    exit();
}
$checkStmt->close();

$stmt = $conn->prepare("INSERT INTO appointments (patient_id, doctor_id, appointment_date, appointment_time, status) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("iisss", $patient_id, $doctor_id, $appointment_date, $appointment_time, $status);

if ($stmt->execute()) {
    $_SESSION['success'] = "¡Cita médica agendada exitosamente!";
} else {
    $_SESSION['error'] = "No se pudo agendar la cita. Inténtelo más tarde.";
}

$stmt->close();
$conn->close();

header("Location: ../../client/views/patient/dashboard.php");
exit();