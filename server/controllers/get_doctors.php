<?php
require_once __DIR__ . '/../database/conection.php';

header('Content-Type: application/json');

$specialty = trim($_GET['specialty'] ?? '');
if (empty($specialty)) {
    http_response_code(400);
    echo json_encode(['error' => 'Especialidad no válida']);
    exit();
}

$stmt = $conn->prepare("SELECT id, first_name, last_name, specialty FROM doctors WHERE specialty = ?");
$stmt->bind_param("s", $specialty);
$stmt->execute();
$doctors = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();
$conn->close();

echo json_encode($doctors);
exit();
?>
