<?php
session_start();
require_once __DIR__ . '/../database/conection.php';

if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'admins') {
    header("Location: ../../client/views/login_admin.php");
    exit();
}

$id = intval($_GET['id'] ?? 0);
if ($id <= 0) {
    header("Location: ../../client/views/admin/dashboard.php");
    exit();
}

$stmtDoc = $conn->prepare("DELETE FROM doctors WHERE id = ?");
$stmtDoc->bind_param("i", $id);
$stmtDoc->execute();

if ($stmtDoc->affected_rows === 0) {
    $stmtPat = $conn->prepare("DELETE FROM patients WHERE id = ?");
    $stmtPat->bind_param("i", $id);
    $stmtPat->execute();
    $stmtPat->close();
}
$stmtDoc->close();
$conn->close();

header("Location: ../../client/views/admin/dashboard.php");
exit();
?>
