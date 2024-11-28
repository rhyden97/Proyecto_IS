<?php
session_start();

require_once __DIR__ . '/../database/conection.php';

$emailIngresado = trim($_POST['email'] ?? '');
$passwordIngresada = $_POST['password'] ?? '';
$rolInput = trim($_POST['role'] ?? '');

$allowedRoles = [
    'patient'  => 'patients',
    'paciente' => 'patients',
    'patients' => 'patients',
    'doctor'   => 'doctors',
    'medico'   => 'doctors',
    'doctors'  => 'doctors',
    'admin'    => 'admins'
];

if (empty($emailIngresado) || empty($passwordIngresada) || empty($rolInput) || !isset($allowedRoles[$rolInput])) {
    $_SESSION['error'] = "Por favor, complete todos los campos y seleccione un rol válido.";
    header("Location: ../../client/views/login.php");
    exit();
}

$tabla = $allowedRoles[$rolInput];

try {
    if ($tabla === 'admins') {
        $sql = "SELECT admin_id AS id, first_name, last_name, email, password, 'admin' AS photo FROM admins WHERE email = ? LIMIT 1";
    } else {
        $sql = "SELECT id, first_name, last_name, email, password, photo FROM $tabla WHERE email = ? LIMIT 1";
    }

    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        throw new Exception("Error al preparar la consulta.");
    }

    $stmt->bind_param("s", $emailIngresado);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    $stmt->close();

    if ($user && password_verify($passwordIngresada, $user['password'])) {
        $_SESSION['id'] = $user['id'];
        $_SESSION['nombre'] = $user['first_name'];
        $_SESSION['apellido'] = $user['last_name'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['role'] = $tabla;
        $_SESSION['foto'] = $user['photo'] ?? '';

        switch ($tabla) {
            case 'admins':
                header("Location: ../../client/views/admin/dashboard.php");
                break;
            case 'doctors':
                header("Location: ../../client/views/doctor/dashboard.php");
                break;
            case 'patients':
                header("Location: ../../client/views/patient/dashboard.php");
                break;
            default:
                header("Location: ../../client/views/login.php");
                break;
        }
        exit();
    } else {
        $_SESSION['error'] = "Credenciales incorrectas o usuario no registrado.";
        header("Location: ../../client/views/login.php");
        exit();
    }
} catch (Exception $e) {
    $_SESSION['error'] = "Error al iniciar sesión. Inténtelo más tarde.";
    header("Location: ../../client/views/login.php");
    exit();
} finally {
    if (isset($conn) && $conn instanceof mysqli) {
        $conn->close();
    }
}
