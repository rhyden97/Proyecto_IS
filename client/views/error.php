<?php
$pageTitle = "Página No Encontrada";
include __DIR__ . "/common/header.php";
?>

<div class="py-20 px-4 sm:px-6 lg:px-8 text-center max-w-md mx-auto space-y-6">
    <div class="bg-white p-8 rounded-2xl border border-slate-200/90 shadow-xs space-y-4">
        <span class="text-4xl font-extrabold text-blue-600">404</span>
        <h1 class="text-xl font-bold text-slate-900">Página No Encontrada</h1>
        <p class="text-xs sm:text-sm text-slate-500">
            La ruta solicitada no existe o ha sido movida.
        </p>
        <div class="pt-2">
            <a href="<?= $client_base ?>/index.php" class="inline-block px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg text-sm shadow-xs transition">
                Volver al Inicio
            </a>
        </div>
    </div>
</div>

<?php include __DIR__ . "/common/footer.php"; ?>