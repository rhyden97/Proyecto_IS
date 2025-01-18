<?php
session_start();
require_once __DIR__ . '/../../../server/database/conection.php';

if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'admins') {
    header("Location: ../login_admin.php");
    exit();
}

$pageTitle = "Nuevo Médico";
include __DIR__ . '/../common/header.php';
?>

<div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="bg-white rounded-2xl border border-slate-200/80 p-8 shadow-xs space-y-6">
        <div class="border-b border-slate-100 pb-4 flex justify-between items-center">
            <h1 class="text-xl font-bold text-slate-900">Registrar Médico</h1>
            <a href="dashboard.php" class="text-xs text-slate-400 hover:text-slate-700">&larr; Volver</a>
        </div>

        <form action="../../../server/controllers/signup_process_admin.php" method="POST" class="space-y-4">
            <input type="hidden" name="role" value="doctors">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="name" class="block text-xs font-medium text-slate-600 mb-1.5">Nombre</label>
                    <input type="text" id="name" name="name" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white">
                </div>
                <div>
                    <label for="last" class="block text-xs font-medium text-slate-600 mb-1.5">Apellido</label>
                    <input type="text" id="last" name="last" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white">
                </div>
                <div>
                    <label for="specialty" class="block text-xs font-medium text-slate-600 mb-1.5">Especialidad</label>
                    <select id="specialty" name="specialty" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white">
                        <option value="Medicina General">Medicina General</option>
                        <option value="Pediatría">Pediatría</option>
                        <option value="Cardiología">Cardiología</option>
                        <option value="Dermatología">Dermatología</option>
                        <option value="Ginecología">Ginecología</option>
                        <option value="Oftalmología">Oftalmología</option>
                    </select>
                </div>
                <div>
                    <label for="phone" class="block text-xs font-medium text-slate-600 mb-1.5">Teléfono</label>
                    <input type="tel" id="phone" name="phone" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white">
                </div>
                <div>
                    <label for="email" class="block text-xs font-medium text-slate-600 mb-1.5">Correo Electrónico</label>
                    <input type="email" id="email" name="email" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white">
                </div>
                <div>
                    <label for="password" class="block text-xs font-medium text-slate-600 mb-1.5">Contraseña</label>
                    <input type="password" id="password" name="password" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white">
                </div>
            </div>

            <div class="pt-2 flex justify-end gap-3">
                <a href="dashboard.php" class="px-4 py-2 text-slate-500 hover:text-slate-800 text-sm">Cancelar</a>
                <button type="submit" name="buttonsignupadmin" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-xl text-sm transition">
                    Guardar
                </button>
            </div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../common/footer.php'; ?>
