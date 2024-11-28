<?php
session_start();

require_once __DIR__ . '/../database/conection.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['buttonsignup'])) {
    header("Location: ../../client/views/signup.php");
    exit();
}

$name = trim($_POST['name'] ?? '');
$last = trim($_POST['last'] ?? '');
$birth_date = trim($_POST['birth_date'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$ci = trim($_POST['ci'] ?? '');
$birth_place = trim($_POST['birth_place'] ?? '');
$gender = trim($_POST['gender'] ?? 'Masculino');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$confirm_password = $_POST['confirm_password'] ?? '';

if (empty($name) || empty($last) || empty($email) || empty($password) || empty($phone)) {
    $_SESSION['error'] = "Por favor, complete todos los campos obligatorios marcados con *.";
    header("Location: ../../client/views/signup.php");
    exit();
}

if ($password !== $confirm_password) {
    $_SESSION['error'] = "Las contraseñas no coinciden. Verifíquelas e intente nuevamente.";
    header("Location: ../../client/views/signup.php");
    exit();
}

if (strlen($password) < 6) {
    $_SESSION['error'] = "La contraseña debe tener al menos 6 caracteres.";
    header("Location: ../../client/views/signup.php");
    exit();
}

try {
    $checkSql = "SELECT email FROM patients WHERE email = ? UNION SELECT email FROM doctors WHERE email = ? UNION SELECT email FROM admins WHERE email = ?";
    $checkStmt = $conn->prepare($checkSql);
    $checkStmt->bind_param("sss", $email, $email, $email);
    $checkStmt->execute();
    $checkRes = $checkStmt->get_result();

    if ($checkRes->num_rows > 0) {
        $checkStmt->close();
        $_SESSION['error'] = "El correo electrónico ya se encuentra registrado. Utilice otro o inicie sesión.";
        header("Location: ../../client/views/signup.php");
        exit();
    }
    $checkStmt->close();

    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

    $insertSql = "INSERT INTO patients (first_name, last_name, birth_date, phone, ci, birth_place, gender, email, password) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($insertSql);
    if (!$stmt) {
        throw new Exception("Error al preparar el registro: " . $conn->error);
    }

    $stmt->bind_param("sssssssss", $name, $last, $birth_date, $phone, $ci, $birth_place, $gender, $email, $passwordHash);
    
    if (!$stmt->execute()) {
        throw new Exception("Error al guardar el paciente: " . $stmt->error);
    }
    $stmt->close();

    $_SESSION['success'] = "¡Cuenta creada exitosamente! Ahora puedes iniciar sesión con tu correo y contraseña.";
    header("Location: ../../client/views/login.php");
    exit();

} catch (Exception $e) {
    $_SESSION['error'] = "Ocurrió un error al procesar el registro. Inténtelo más tarde.";
    header("Location: ../../client/views/signup.php");
    exit();
} finally {
    if (isset($conn) && $conn instanceof mysqli) {
        $conn->close();
    }
}
