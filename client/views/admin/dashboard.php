<?php
session_start();
require_once __DIR__ . '/../../../server/database/conection.php';

if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'admins') {
    header("Location: ../login_admin.php");
    exit();
}

$patientsRes = $conn->query("SELECT id, first_name, last_name, email, phone, ci, created_at FROM patients ORDER BY id DESC");
$patients = $patientsRes ? $patientsRes->fetch_all(MYSQLI_ASSOC) : [];

$doctorsRes = $conn->query("SELECT id, first_name, last_name, email, phone, specialty FROM doctors ORDER BY id DESC");
$doctors = $doctorsRes ? $doctorsRes->fetch_all(MYSQLI_ASSOC) : [];

$citasCountRes = $conn->query("SELECT COUNT(*) AS total FROM appointments");
$totalCitas = $citasCountRes ? $citasCountRes->fetch_assoc()['total'] : 0;

$pageTitle = "Panel Administrador";
include __DIR__ . '/../common/header.php';
?>

<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-8">

    <div class="bg-white rounded-2xl border border-slate-200/80 p-6 sm:p-8 shadow-xs flex flex-col sm:flex-row justify-between items-start sm:items-center gap-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Panel de Administración</h1>
            <p class="text-xs sm:text-sm text-slate-400 mt-1"><?= htmlspecialchars($_SESSION['email']) ?></p>
        </div>

        <div class="flex items-center gap-6 text-sm divide-x divide-slate-100">
            <div class="pr-6">
                <span class="block text-xs text-slate-400">Pacientes</span>
                <span class="text-xl font-bold text-slate-900"><?= count($patients) ?></span>
            </div>
            <div class="px-6">
                <span class="block text-xs text-slate-400">Médicos</span>
                <span class="text-xl font-bold text-slate-900"><?= count($doctors) ?></span>
            </div>
            <div class="pl-6">
                <span class="block text-xs text-slate-400">Citas</span>
                <span class="text-xl font-bold text-slate-900"><?= $totalCitas ?></span>
            </div>
        </div>

        <a href="signup.php" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-xl transition">
            + Nuevo Médico
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="p-6 border-b border-slate-100 flex justify-between items-center">
            <h2 class="text-base font-semibold text-slate-900">Médicos</h2>
            <span class="text-xs text-slate-400"><?= count($doctors) ?> activos</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="text-xs font-medium text-slate-400 border-b border-slate-100">
                    <tr>
                        <th class="px-6 py-3">Nombre</th>
                        <th class="px-6 py-3">Especialidad</th>
                        <th class="px-6 py-3">Email</th>
                        <th class="px-6 py-3">Teléfono</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    <?php foreach ($doctors as $doc): ?>
                        <tr class="hover:bg-slate-50/50 transition">
                            <td class="px-6 py-4 font-medium text-slate-900 whitespace-nowrap">
                                Dr. <?= htmlspecialchars($doc['first_name'] . ' ' . $doc['last_name']) ?>
                            </td>
                            <td class="px-6 py-4 text-slate-600 whitespace-nowrap"><?= htmlspecialchars($doc['specialty']) ?></td>
                            <td class="px-6 py-4 text-slate-500 whitespace-nowrap"><?= htmlspecialchars($doc['email']) ?></td>
                            <td class="px-6 py-4 text-slate-500 whitespace-nowrap"><?= htmlspecialchars($doc['phone']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="p-6 border-b border-slate-100 flex justify-between items-center">
            <h2 class="text-base font-semibold text-slate-900">Pacientes</h2>
            <span class="text-xs text-slate-400"><?= count($patients) ?> registrados</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="text-xs font-medium text-slate-400 border-b border-slate-100">
                    <tr>
                        <th class="px-6 py-3">Nombre</th>
                        <th class="px-6 py-3">CI</th>
                        <th class="px-6 py-3">Email</th>
                        <th class="px-6 py-3">Teléfono</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    <?php foreach ($patients as $p): ?>
                        <tr class="hover:bg-slate-50/50 transition">
                            <td class="px-6 py-4 font-medium text-slate-900 whitespace-nowrap">
                                <?= htmlspecialchars($p['first_name'] . ' ' . $p['last_name']) ?>
                            </td>
                            <td class="px-6 py-4 text-slate-500 whitespace-nowrap"><?= htmlspecialchars($p['ci'] ?? '-') ?></td>
                            <td class="px-6 py-4 text-slate-500 whitespace-nowrap"><?= htmlspecialchars($p['email']) ?></td>
                            <td class="px-6 py-4 text-slate-500 whitespace-nowrap"><?= htmlspecialchars($p['phone']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<?php include __DIR__ . '/../common/footer.php'; ?>
