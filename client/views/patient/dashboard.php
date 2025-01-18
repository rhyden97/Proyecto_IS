<?php
session_start();
require_once __DIR__ . '/../../../server/database/conection.php';

if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'patients') {
    header("Location: ../login.php");
    exit();
}

$id_usuario = $_SESSION['id'];
$nombre = $_SESSION['nombre'];
$apellido = $_SESSION['apellido'];
$email = $_SESSION['email'];

$sql_citas = "SELECT a.appointment_id, a.appointment_date, a.appointment_time, 
              d.first_name AS doctor_first_name, d.last_name AS doctor_last_name, 
              d.specialty, a.status 
              FROM appointments a
              JOIN doctors d ON a.doctor_id = d.id
              WHERE a.patient_id = ?
              ORDER BY a.appointment_date DESC, a.appointment_time DESC";
$stmt_citas = $conn->prepare($sql_citas);
$stmt_citas->bind_param("i", $id_usuario);
$stmt_citas->execute();
$citas_previas = $stmt_citas->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt_citas->close();

$sql_records = "SELECT m.record_date, m.diagnosis, m.treatment, m.studies,
                d.first_name AS doctor_first_name, d.last_name AS doctor_last_name, d.specialty
                FROM medical_records m
                JOIN doctors d ON m.doctor_id = d.id
                WHERE m.patient_id = ?
                ORDER BY m.record_date DESC";
$stmt_records = $conn->prepare($sql_records);
$stmt_records->bind_param("i", $id_usuario);
$stmt_records->execute();
$expedientes = $stmt_records->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt_records->close();

$query_docs = "SELECT id, first_name, last_name, specialty FROM doctors ORDER BY specialty, first_name";
$result_docs = $conn->query($query_docs);
$doctores = $result_docs ? $result_docs->fetch_all(MYSQLI_ASSOC) : [];

$pageTitle = "Portal del Paciente";
include __DIR__ . '/../common/header.php';
?>

<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-8">

    <div class="bg-white rounded-xl border border-slate-200/80 p-6 sm:p-8 shadow-xs flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900"><?= htmlspecialchars($nombre . ' ' . $apellido) ?></h1>
            <p class="text-xs sm:text-sm text-slate-400 mt-1"><?= htmlspecialchars($email) ?></p>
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

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <div class="lg:col-span-2 space-y-8">
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
                <div class="p-6 border-b border-slate-100 flex justify-between items-center">
                    <h2 class="text-base font-semibold text-slate-900">Mis Citas</h2>
                    <span class="text-xs text-slate-400"><?= count($citas_previas) ?> registradas</span>
                </div>

                <?php if (!empty($citas_previas)): ?>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead class="text-xs font-medium text-slate-400 border-b border-slate-100">
                                <tr>
                                    <th class="px-6 py-3">Fecha</th>
                                    <th class="px-6 py-3">Médico</th>
                                    <th class="px-6 py-3">Especialidad</th>
                                    <th class="px-6 py-3">Estado</th>
                                    <th class="px-6 py-3 text-right">Acción</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-slate-700">
                                <?php foreach ($citas_previas as $cita): ?>
                                    <tr class="hover:bg-slate-50/50 transition">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="font-medium text-slate-900"><?= htmlspecialchars($cita['appointment_date']) ?></span>
                                            <span class="block text-xs text-slate-400"><?= substr($cita['appointment_time'], 0, 5) ?></span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            Dr. <?= htmlspecialchars($cita['doctor_first_name'] . ' ' . $cita['doctor_last_name']) ?>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-slate-500">
                                            <?= htmlspecialchars($cita['specialty']) ?>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-xs font-medium">
                                            <?php if ($cita['status'] === 'scheduled'): ?>
                                                <span class="text-blue-600">Programada</span>
                                            <?php elseif ($cita['status'] === 'cancelled'): ?>
                                                <span class="text-slate-400">Cancelada</span>
                                            <?php else: ?>
                                                <span class="text-emerald-600">Completada</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="px-6 py-4 text-right whitespace-nowrap text-xs">
                                            <?php if ($cita['status'] === 'scheduled'): ?>
                                                <a 
                                                    href="cancelar_cita.php?id=<?= $cita['appointment_id'] ?>" 
                                                    onclick="return confirm('¿Cancelar esta cita médica?')"
                                                    class="text-rose-600 hover:text-rose-800 font-medium"
                                                >
                                                    Cancelar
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
                        No hay citas programadas.
                    </div>
                <?php endif; ?>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-6 space-y-4">
                <h2 class="text-base font-semibold text-slate-900 border-b border-slate-100 pb-3">Historial Clínico</h2>

                <?php if (!empty($expedientes)): ?>
                    <div class="space-y-3">
                        <?php foreach ($expedientes as $exp): ?>
                            <div class="p-4 bg-slate-50 rounded-xl border border-slate-100 space-y-1.5 text-xs sm:text-sm">
                                <div class="flex justify-between items-center text-xs text-slate-400">
                                    <span class="font-medium text-slate-700">Dr. <?= htmlspecialchars($exp['doctor_first_name'] . ' ' . $exp['doctor_last_name']) ?> &bull; <?= htmlspecialchars($exp['specialty']) ?></span>
                                    <span><?= htmlspecialchars($exp['record_date']) ?></span>
                                </div>
                                <div class="text-slate-800">
                                    <span class="font-medium text-slate-900">Diagnóstico:</span> <?= htmlspecialchars($exp['diagnosis'] ?? 'Sin diagnóstico') ?>
                                </div>
                                <div class="text-slate-600">
                                    <span class="font-medium text-slate-900">Tratamiento:</span> <?= htmlspecialchars($exp['treatment'] ?? 'Sin tratamiento') ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p class="text-xs sm:text-sm text-slate-400 py-4">No hay registros clínicos disponibles.</p>
                <?php endif; ?>
            </div>
        </div>

        <div id="agendar" class="space-y-6">
            <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-xs space-y-4 sticky top-24">
                <h2 class="text-base font-semibold text-slate-900">Agendar Cita</h2>

                <form method="POST" action="../../../server/controllers/schedule_appointment.php" class="space-y-3.5">
                    <div>
                        <label for="appointment_date" class="block text-xs font-medium text-slate-600 mb-1">Fecha</label>
                        <input 
                            type="date" 
                            id="appointment_date" 
                            name="appointment_date" 
                            min="<?= date('Y-m-d') ?>" 
                            max="<?= date('Y-m-d', strtotime('+30 days')) ?>"
                            required 
                            class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white"
                        >
                    </div>

                    <div>
                        <label for="specialty" class="block text-xs font-medium text-slate-600 mb-1">Especialidad</label>
                        <select 
                            id="specialty" 
                            name="specialty" 
                            required 
                            class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white"
                        >
                            <option value="">Selecciona especialidad</option>
                            <option value="Medicina General">Medicina General</option>
                            <option value="Pediatría">Pediatría</option>
                            <option value="Cardiología">Cardiología</option>
                            <option value="Dermatología">Dermatología</option>
                            <option value="Ginecología">Ginecología</option>
                            <option value="Oftalmología">Oftalmología</option>
                        </select>
                    </div>

                    <div>
                        <label for="doctor" class="block text-xs font-medium text-slate-600 mb-1">Médico</label>
                        <select 
                            id="doctor" 
                            name="doctor" 
                            required 
                            class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white"
                        >
                            <option value="">Selecciona médico</option>
                            <?php foreach ($doctores as $doc): ?>
                                <option value="<?= $doc['id'] ?>" data-specialty="<?= htmlspecialchars($doc['specialty']) ?>">
                                    Dr. <?= htmlspecialchars($doc['first_name'] . ' ' . $doc['last_name']) ?> (<?= htmlspecialchars($doc['specialty']) ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div>
                        <label for="time" class="block text-xs font-medium text-slate-600 mb-1">Hora</label>
                        <select 
                            id="time" 
                            name="time" 
                            required 
                            class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white"
                        >
                            <option value="">Selecciona hora</option>
                            <?php
                            $start = strtotime('08:00');
                            $end = strtotime('18:00');
                            for ($t = $start; $t <= $end; $t += 30 * 60):
                            ?>
                                <option value="<?= date('H:i:s', $t) ?>"><?= date('H:i', $t) ?></option>
                            <?php endfor; ?>
                        </select>
                    </div>

                    <button 
                        type="submit" 
                        class="w-full py-2.5 px-4 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-xl text-sm transition"
                    >
                        Confirmar
                    </button>
                </form>
            </div>
        </div>

    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const specialtySelect = document.getElementById("specialty");
    const doctorSelect = document.getElementById("doctor");
    const allOptions = Array.from(doctorSelect.querySelectorAll("option[data-specialty]"));

    specialtySelect.addEventListener("change", function() {
        const selected = this.value;
        doctorSelect.innerHTML = '<option value="">Selecciona médico</option>';
        allOptions.forEach(opt => {
            if (!selected || opt.getAttribute("data-specialty") === selected) {
                doctorSelect.appendChild(opt.cloneNode(true));
            }
        });
    });
});
</script>

<?php include __DIR__ . '/../common/footer.php'; ?>