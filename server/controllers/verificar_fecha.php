<?php
require_once __DIR__ . '/../database/conection.php';

header('Content-Type: application/json');

$date = trim($_POST['date'] ?? '');
if (empty($date)) {
    http_response_code(400);
    echo json_encode(['error' => 'Fecha inválida']);
    exit();
}

$stmt = $conn->query("SELECT DISTINCT specialty FROM doctors");
$specialties = $stmt ? $stmt->fetch_all(MYSQLI_ASSOC) : [];
$conn->close();

echo json_encode(['specialties' => $specialties]);
exit();
?>
