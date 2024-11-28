<?php
session_start();
require_once __DIR__ . '/../database/conection.php';

if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'doctors') {
    header("Location: ../../client/views/login.php");
    exit();
}

if (!isset($_POST['buttonrecord'])) {
    header("Location: ../../client/views/doctor/dashboard.php");
    exit();
}

$patient_id = intval($_POST['id'] ?? 0);
$doctor_id = intval($_SESSION['id']);
$fecha = date('Y-m-d');
$diagnostico = trim($_POST['diagnostico'] ?? '');
$tratamiento = trim($_POST['tratamiento'] ?? '');
$studies = trim($_POST['observaciones'] ?? '');
$appointment_id = intval($_POST['appointment_id'] ?? 0);

if (empty($diagnostico)) {
    $_SESSION['error'] = "Debe ingresar al menos un diagnóstico.";
    header("Location: ../../client/views/doctor/records.php?id=" . $appointment_id);
    exit();
}

$stmt = $conn->prepare("INSERT INTO medical_records (patient_id, doctor_id, record_date, diagnosis, treatment, studies) VALUES (?, ?, ?, ?, ?, ?)");
$stmt->bind_param("iissss", $patient_id, $doctor_id, $fecha, $diagnostico, $tratamiento, $studies);

if ($stmt->execute()) {
    if ($appointment_id > 0) {
        $updateApp = $conn->prepare("UPDATE appointments SET status = 'completed' WHERE appointment_id = ?");
        $updateApp->bind_param("i", $appointment_id);
        $updateApp->execute();
        $updateApp->close();
    }
    $_SESSION['success'] = "Reporte médico guardado exitosamente y cita marcada como completada.";
} else {
    $_SESSION['error'] = "Error al guardar el reporte: " . $stmt->error;
}

$stmt->close();
$conn->close();

header("Location: ../../client/views/doctor/dashboard.php");
exit();
