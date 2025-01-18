<?php
session_start();
require_once __DIR__ . '/../../../server/database/conection.php';

if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'doctors') {
    header("Location: ../login.php");
    exit();
}

$appointment_id = intval($_GET['id'] ?? 0);
$doctor_id = intval($_SESSION['id']);

$sql = "SELECT 
            p.id AS patient_id, 
            p.first_name AS first_name, 
            p.last_name AS last_name, 
            p.gender AS gender, 
            p.phone AS phone,
            p.birth_date AS birth_date,
            a.appointment_date,
            a.appointment_time
        FROM appointments a
        JOIN patients p ON a.patient_id = p.id
        WHERE a.appointment_id = ? AND a.doctor_id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $appointment_id, $doctor_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    $_SESSION['error'] = "Cita médica no encontrada.";
    header("Location: dashboard.php");
    exit();
}

$patient = $result->fetch_assoc();
$stmt->close();

$pageTitle = "Registrar Consulta";
include __DIR__ . '/../common/header.php';
?>

<div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="bg-white rounded-2xl border border-slate-200/80 p-8 shadow-xs space-y-6">
        
        <div class="border-b border-slate-100 pb-4 flex justify-between items-center">
            <h1 class="text-xl font-bold text-slate-900">Consulta Médica</h1>
            <a href="dashboard.php" class="text-xs text-slate-400 hover:text-slate-700">&larr; Volver</a>
        </div>

        <div class="p-4 bg-slate-50 rounded-xl border border-slate-100 grid grid-cols-2 sm:grid-cols-4 gap-4 text-xs text-slate-600">
            <div>
                <span class="block text-slate-400 text-xs">Paciente</span>
                <span class="font-medium text-slate-900"><?= htmlspecialchars($patient['first_name'] . ' ' . $patient['last_name']) ?></span>
            </div>
            <div>
                <span class="block text-slate-400 text-xs">Teléfono</span>
                <span class="font-medium text-slate-900"><?= htmlspecialchars($patient['phone']) ?></span>
            </div>
            <div>
                <span class="block text-slate-400 text-xs">Género</span>
                <span class="font-medium text-slate-900"><?= htmlspecialchars($patient['gender']) ?></span>
            </div>
            <div>
                <span class="block text-slate-400 text-xs">Fecha Cita</span>
                <span class="font-medium text-slate-900"><?= htmlspecialchars($patient['appointment_date']) ?></span>
            </div>
        </div>

        <form action="../../../server/controllers/save_records.php" method="POST" class="space-y-4">
            <input type="hidden" name="id" value="<?= $patient['patient_id'] ?>">
            <input type="hidden" name="appointment_id" value="<?= $appointment_id ?>">

            <div>
                <label for="diagnostico" class="block text-xs font-medium text-slate-600 mb-1.5">Diagnóstico</label>
                <textarea 
                    id="diagnostico" 
                    name="diagnostico" 
                    rows="3" 
                    required 
                    placeholder="Descripción del diagnóstico y evaluación médica..."
                    class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white"
                ></textarea>
            </div>

            <div>
                <label for="tratamiento" class="block text-xs font-medium text-slate-600 mb-1.5">Tratamiento e Indicaciones</label>
                <textarea 
                    id="tratamiento" 
                    name="tratamiento" 
                    rows="3" 
                    placeholder="Medicamentos, dosis y recomendaciones..."
                    class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white"
                ></textarea>
            </div>

            <div>
                <label for="observaciones" class="block text-xs font-medium text-slate-600 mb-1.5">Estudios Solicitados</label>
                <textarea 
                    id="observaciones" 
                    name="observaciones" 
                    rows="2" 
                    placeholder="Laboratorios o estudios complementarios (opcional)..."
                    class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white"
                ></textarea>
            </div>

            <div class="flex items-center justify-end gap-3 pt-2">
                <a href="dashboard.php" class="px-4 py-2 text-slate-500 hover:text-slate-800 text-sm">Cancelar</a>
                <button 
                    type="submit" 
                    name="buttonrecord" 
                    class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-xl text-sm transition"
                >
                    Guardar Consulta
                </button>
            </div>
        </form>

    </div>
</div>

<?php include __DIR__ . '/../common/footer.php'; ?>