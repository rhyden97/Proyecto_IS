<?php
session_start();
require_once __DIR__ . '/../../../server/database/conection.php';

if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'doctors') {
    header("Location: ../login.php");
    exit();
}

$record_id = intval($_GET['id'] ?? 0);
$doctor_id = intval($_SESSION['id']);

$sql = "SELECT 
            m.record_id,
            m.record_date,
            m.diagnosis,
            m.treatment,
            m.studies,
            p.first_name AS patient_first_name,
            p.last_name AS patient_last_name,
            p.phone AS patient_phone,
            p.gender AS patient_gender,
            d.first_name AS doctor_first_name,
            d.last_name AS doctor_last_name,
            d.specialty
        FROM medical_records m
        JOIN patients p ON m.patient_id = p.id
        JOIN doctors d ON m.doctor_id = d.id
        WHERE m.record_id = ? AND m.doctor_id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $record_id, $doctor_id);
$stmt->execute();
$record = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$record) {
    $_SESSION['error'] = "Expediente médico no encontrado.";
    header("Location: dashboard.php");
    exit();
}

$pageTitle = "Expediente Clínico";
include __DIR__ . '/../common/header.php';
?>

<div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="bg-white rounded-2xl border border-slate-200/80 p-8 shadow-xs space-y-6">
        
        <div class="border-b border-slate-100 pb-4 flex justify-between items-center">
            <div>
                <h1 class="text-xl font-bold text-slate-900">Expediente Clínico #<?= $record['record_id'] ?></h1>
                <p class="text-xs text-slate-400 mt-0.5">Emitido el <?= htmlspecialchars($record['record_date']) ?></p>
            </div>
            <a href="dashboard.php" class="text-xs text-slate-400 hover:text-slate-700">&larr; Volver</a>
        </div>

        <div class="p-4 bg-slate-50 rounded-xl border border-slate-100 grid grid-cols-2 sm:grid-cols-3 gap-4 text-xs text-slate-600">
            <div>
                <span class="block text-slate-400 text-xs">Paciente</span>
                <span class="font-medium text-slate-900"><?= htmlspecialchars($record['patient_first_name'] . ' ' . $record['patient_last_name']) ?></span>
            </div>
            <div>
                <span class="block text-slate-400 text-xs">Teléfono</span>
                <span class="font-medium text-slate-900"><?= htmlspecialchars($record['patient_phone']) ?></span>
            </div>
            <div>
                <span class="block text-slate-400 text-xs">Médico</span>
                <span class="font-medium text-slate-900">Dr. <?= htmlspecialchars($record['doctor_first_name'] . ' ' . $record['doctor_last_name']) ?></span>
            </div>
        </div>

        <div class="space-y-4 text-sm">
            <div class="p-4 bg-white border border-slate-100 rounded-xl space-y-1">
                <span class="block text-xs font-medium text-slate-400">Diagnóstico</span>
                <p class="text-slate-800 leading-relaxed"><?= nl2br(htmlspecialchars($record['diagnosis'])) ?></p>
            </div>

            <div class="p-4 bg-white border border-slate-100 rounded-xl space-y-1">
                <span class="block text-xs font-medium text-slate-400">Tratamiento e Indicaciones</span>
                <p class="text-slate-800 leading-relaxed"><?= nl2br(htmlspecialchars($record['treatment'] ?? 'Sin prescripción')) ?></p>
            </div>

            <?php if (!empty($record['studies'])): ?>
                <div class="p-4 bg-white border border-slate-100 rounded-xl space-y-1">
                    <span class="block text-xs font-medium text-slate-400">Estudios y Observaciones</span>
                    <p class="text-slate-800 leading-relaxed"><?= nl2br(htmlspecialchars($record['studies'])) ?></p>
                </div>
            <?php endif; ?>
        </div>

        <div class="pt-2 border-t border-slate-100 flex justify-end">
            <button onclick="window.print()" class="px-4 py-2 bg-slate-50 hover:bg-slate-100 border border-slate-200 text-slate-700 text-xs font-medium rounded-xl transition">
                Imprimir
            </button>
        </div>

    </div>
</div>

<?php include __DIR__ . '/../common/footer.php'; ?>