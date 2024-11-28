<?php
require_once __DIR__ . '/../database/conection.php';

header('Content-Type: application/json');

$doctor_id = intval($_GET['doctor_id'] ?? 0);
if ($doctor_id <= 0) {
    http_response_code(400);
    echo json_encode(['error' => 'Doctor ID no válido']);
    exit();
}

$stmt = $conn->prepare("SELECT start_time, end_time, availability, shift FROM schedules WHERE doctor_id = ? AND availability = 'available'");
$stmt->bind_param("i", $doctor_id);
$stmt->execute();
$times = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();
$conn->close();

echo json_encode($times);
exit();
?>
