<?php
session_start();
require_once __DIR__ . '/../../../server/database/conection.php';

if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'doctors') {
    header("Location: ../login.php");
    exit();
}

$id_usuario = $_SESSION['id'];
$nombre = $_SESSION['nombre'];
$apellido = $_SESSION['apellido'];
$email = $_SESSION['email'];

$docStmt = $conn->prepare("SELECT specialty, phone FROM doctors WHERE id = ?");
$docStmt->bind_param("i", $id_usuario);
$docStmt->execute();
$docInfo = $docStmt->get_result()->fetch_assoc();
$docStmt->close();
$especialidad = $docInfo['specialty'] ?? 'Medicina General';
$telefono = $docInfo['phone'] ?? '';

$sql_citas = "SELECT a.appointment_id, a.appointment_date, a.appointment_time, 
              p.first_name AS patient_first_name, p.last_name AS patient_last_name, p.phone AS patient_phone,
              a.status 
              FROM appointments a
              JOIN patients p ON a.patient_id = p.id
              WHERE a.doctor_id = ?
              ORDER BY a.appointment_date DESC, a.appointment_time ASC";
$stmt_citas = $conn->prepare($sql_citas);
$stmt_citas->bind_param("i", $id_usuario);
$stmt_citas->execute();
$citas = $stmt_citas->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt_citas->close();

$sql_records = "SELECT m.record_id, m.record_date, m.diagnosis, m.treatment,
                p.first_name AS patient_first_name, p.last_name AS patient_last_name
                FROM medical_records m
                JOIN patients p ON m.patient_id = p.id
                WHERE m.doctor_id = ?
                ORDER BY m.record_date DESC";
$stmt_records = $conn->prepare($sql_records);
$stmt_records->bind_param("i", $id_usuario);
$stmt_records->execute();
$expedientes = $stmt_records->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt_records->close();

$pageTitle = "Portal Médico";
include __DIR__ . '/../common/header.php';
?>

<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-8">

    <div class="bg-white rounded-2xl border border-slate-200/80 p-6 sm:p-8 shadow-xs flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Dr. <?= htmlspecialchars($nombre . ' ' . $apellido) ?></h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1"><?= htmlspecialchars($especialidad) ?> &bull; <?= htmlspecialchars($email) ?></p>
        </div>
        <div class="text-xs text-slate-400">
            <?= date('d/m/Y') ?>
        </div>
    </div>

    <?php if (isset($_SESSION['error'])): ?>
        <div class="p-3.5 rounded-xl bg-rose-50 border border-rose-100 text-rose-700 text-xs font-medium">
            <?= htmlspecialchars($_SESSION['error']); ?>
        </div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <?php if (isset($_SESSION['success'])): ?>
        <div class="p-3.5 rounded-xl bg-emerald-50 border border-emerald-100 text-emerald-700 text-xs font-medium">
            <?= htmlspecialchars($_SESSION['success']); ?>
        </div>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>

    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="p-6 border-b border-slate-100 flex justify-between items-center">
            <h2 class="text-base font-semibold text-slate-900">Citas Asignadas</h2>
            <span class="text-xs text-slate-400"><?= count($citas) ?> en total</span>
        </div>

        <?php if (!empty($citas)): ?>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="text-xs font-medium text-slate-400 border-b border-slate-100">
                        <tr>
                            <th class="px-6 py-3">Fecha y Hora</th>
                            <th class="px-6 py-3">Paciente</th>
                            <th class="px-6 py-3">Teléfono</th>
                            <th class="px-6 py-3">Estado</th>
                            <th class="px-6 py-3 text-right">Acción</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700">
                        <?php foreach ($citas as $cita): ?>
                            <tr class="hover:bg-slate-50/50 transition">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="font-medium text-slate-900"><?= htmlspecialchars($cita['appointment_date']) ?></span>
                                    <span class="block text-xs text-slate-400"><?= substr($cita['appointment_time'], 0, 5) ?></span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap font-medium text-slate-900">
                                    <?= htmlspecialchars($cita['patient_first_name'] . ' ' . $cita['patient_last_name']) ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-slate-500">
                                    <?= htmlspecialchars($cita['patient_phone'] ?? '-') ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-xs font-medium">
                                    <?php if ($cita['status'] === 'scheduled'): ?>
                                        <span class="text-blue-600">Pendiente</span>
                                    <?php elseif ($cita['status'] === 'cancelled'): ?>
                                        <span class="text-slate-400">Cancelada</span>
                                    <?php else: ?>
                                        <span class="text-emerald-600">Atendida</span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-6 py-4 text-right whitespace-nowrap text-xs">
                                    <?php if ($cita['status'] === 'scheduled'): ?>
                                        <a 
                                            href="records.php?id=<?= $cita['appointment_id'] ?>" 
                                            class="inline-block px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition"
                                        >
                                            Atender
                                        </a>
                                    <?php else: ?>
                                        <span class="text-slate-300">-</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="p-8 text-center text-sm text-slate-400">
                No hay citas médicas asignadas.
            </div>
        <?php endif; ?>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-6 space-y-4">
        <h2 class="text-base font-semibold text-slate-900 border-b border-slate-100 pb-3">Consultas Recientes</h2>

        <?php if (!empty($expedientes)): ?>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                <?php foreach ($expedientes as $exp): ?>
                    <div class="p-4 bg-slate-50 rounded-xl border border-slate-100 space-y-1.5 text-xs sm:text-sm">
                        <div class="flex justify-between items-center text-xs text-slate-400">
                            <span class="font-medium text-slate-800"><?= htmlspecialchars($exp['patient_first_name'] . ' ' . $exp['patient_last_name']) ?></span>
                            <span><?= htmlspecialchars($exp['record_date']) ?></span>
                        </div>
                        <div class="text-slate-800">
                            <span class="font-medium text-slate-900">Diagnóstico:</span> <?= htmlspecialchars($exp['diagnosis']) ?>
                        </div>
                        <div class="text-slate-600">
                            <span class="font-medium text-slate-900">Tratamiento:</span> <?= htmlspecialchars($exp['treatment']) ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p class="text-xs sm:text-sm text-slate-400 py-4">No hay consultas registradas todavía.</p>
        <?php endif; ?>
    </div>

</div>

<?php include __DIR__ . '/../common/footer.php'; ?>