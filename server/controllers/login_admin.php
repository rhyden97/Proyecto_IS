<?php
session_start();
require_once __DIR__ . '/../database/conection.php';

$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if (empty($email) || empty($password)) {
    $_SESSION['error'] = "Ingrese usuario y contraseña.";
    header("Location: ../../client/views/login_admin.php");
    exit();
}

$stmt = $conn->prepare("SELECT admin_id, first_name, last_name, email, password FROM admins WHERE email = ? LIMIT 1");
$stmt->bind_param("s", $email);
$stmt->execute();
$admin = $stmt->get_result()->fetch_assoc();
$stmt->close();
$conn->close();

if ($admin && password_verify($password, $admin['password'])) {
    $_SESSION['id'] = $admin['admin_id'];
    $_SESSION['nombre'] = $admin['first_name'];
    $_SESSION['apellido'] = $admin['last_name'];
    $_SESSION['email'] = $admin['email'];
    $_SESSION['role'] = 'admins';
    header("Location: ../../client/views/admin/dashboard.php");
    exit();
}

$_SESSION['error'] = "Credenciales de administrador inválidas.";
header("Location: ../../client/views/login_admin.php");
exit();
?>
