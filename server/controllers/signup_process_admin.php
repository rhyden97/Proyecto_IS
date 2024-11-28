<?php
session_start();
require_once __DIR__ . '/../database/conection.php';

if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'admins') {
    header("Location: ../../client/views/login_admin.php");
    exit();
}

$name = trim($_POST['name'] ?? '');
$last = trim($_POST['last'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$specialty = trim($_POST['specialty'] ?? 'Medicina General');
$password = $_POST['password'] ?? '';

if (empty($name) || empty($last) || empty($email) || empty($password)) {
    $_SESSION['error'] = "Todos los campos son obligatorios.";
    header("Location: ../../client/views/admin/signup.php");
    exit();
}

$checkStmt = $conn->prepare("SELECT email FROM doctors WHERE email = ? UNION SELECT email FROM patients WHERE email = ?");
$checkStmt->bind_param("ss", $email, $email);
$checkStmt->execute();
if ($checkStmt->get_result()->num_rows > 0) {
    $checkStmt->close();
    $_SESSION['error'] = "El correo ya está registrado en el sistema.";
    header("Location: ../../client/views/admin/signup.php");
    exit();
}
$checkStmt->close();

$passwordHash = password_hash($password, PASSWORD_DEFAULT);
$stmt = $conn->prepare("INSERT INTO doctors (first_name, last_name, email, phone, specialty, password) VALUES (?, ?, ?, ?, ?, ?)");
$stmt->bind_param("ssssss", $name, $last, $email, $phone, $specialty, $passwordHash);

if ($stmt->execute()) {
    $doctorId = $stmt->insert_id;
    $stmt->close();

    $schedStmt = $conn->prepare("INSERT INTO schedules (doctor_id, start_time, end_time, availability, shift) VALUES (?, '08:00:00', '12:00:00', 'available', 'morning')");
    $schedStmt->bind_param("i", $doctorId);
    $schedStmt->execute();
    $schedStmt->close();

    $_SESSION['success'] = "Médico registrado exitosamente con horario predeterminado.";
} else {
    $_SESSION['error'] = "Error al registrar el médico: " . $stmt->error;
    $stmt->close();
}

$conn->close();
header("Location: ../../client/views/admin/dashboard.php");
exit();
