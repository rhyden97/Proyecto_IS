<?php
session_start();
require_once __DIR__ . '/../../../server/database/conection.php';

if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'patients') {
    header("Location: ../login.php");
    exit();
}

$patient_id = $_SESSION['id'];
$appointment_id = intval($_GET['id'] ?? 0);

if ($appointment_id <= 0) {
    $_SESSION['error'] = "Identificador de cita no válido.";
    header("Location: dashboard.php");
    exit();
}

$query = "SELECT appointment_date, appointment_time, status FROM appointments WHERE appointment_id = ? AND patient_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("ii", $appointment_id, $patient_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    $_SESSION['error'] = "La cita no existe o no pertenece a tu cuenta.";
    header("Location: dashboard.php");
    exit();
}

$cita = $result->fetch_assoc();
$stmt->close();

$updateStmt = $conn->prepare("UPDATE appointments SET status = 'cancelled' WHERE appointment_id = ? AND patient_id = ?");
$updateStmt->bind_param("ii", $appointment_id, $patient_id);

if ($updateStmt->execute()) {
    $_SESSION['success'] = "La cita ha sido cancelada exitosamente.";
} else {
    $_SESSION['error'] = "No se pudo cancelar la cita. Inténtelo más tarde.";
}

$updateStmt->close();
$conn->close();

header("Location: dashboard.php");
exit();