<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_FILENAME']));
$clientDir = str_replace('\\', '/', realpath(__DIR__ . '/../../'));
$rel = trim(str_replace($clientDir, '', $scriptDir), '/');
$levels = empty($rel) ? 0 : substr_count($rel, '/') + 1;
$asset_base = ($levels === 0) ? 'asset' : str_repeat('../', $levels) . 'asset';
$client_base = ($levels === 0) ? '.' : rtrim(str_repeat('../', $levels), '/');
?>
<!DOCTYPE html>
<html lang="es" class="h-full bg-slate-50 text-slate-900">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? htmlspecialchars($pageTitle) . " | " : "" ?>Clínica Virgen de las Nieves</title>
    <link rel="icon" type="image/png" href="<?= $asset_base ?>/img/favicon.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= $asset_base ?>/css/tailwind.css">
</head>
<body class="min-h-full flex flex-col font-['Inter',sans-serif] bg-slate-50 text-slate-800 antialiased selection:bg-blue-100 selection:text-blue-900">
    <header class="bg-white border-b border-slate-200/70 sticky top-0 z-40">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <a href="<?= $client_base ?>/index.php" class="flex items-center">
                    <img class="h-8 w-auto" src="<?= $asset_base ?>/img/logo.png" alt="Clínica Virgen de las Nieves">
                </a>

                <nav class="hidden sm:flex items-center space-x-6 text-sm font-medium text-slate-600">
                    <a href="<?= $client_base ?>/index.php#especialidades" class="hover:text-slate-900 transition">Especialidades</a>
                    <a href="<?= $client_base ?>/index.php#horarios" class="hover:text-slate-900 transition">Horarios</a>
                </nav>

                <div class="flex items-center gap-3">
                    <?php if (isset($_SESSION['id'])): ?>
                        <?php 
                            $dashboardLink = $client_base . "/views/login.php";
                            if ($_SESSION['role'] === 'patients') $dashboardLink = $client_base . "/views/patient/dashboard.php";
                            elseif ($_SESSION['role'] === 'doctors') $dashboardLink = $client_base . "/views/doctor/dashboard.php";
                            elseif ($_SESSION['role'] === 'admins') $dashboardLink = $client_base . "/views/admin/dashboard.php";
                        ?>
                        <a href="<?= $client_base ?>/../server/controllers/logout.php" class="text-sm font-medium text-red-500 hover:text-rose-600 transition">
                            Salir
                        </a>
                    <?php else: ?>
                        <a href="<?= $client_base ?>/views/login.php" class="text-sm font-medium text-slate-600 hover:text-slate-900 transition">
                            Ingresar
                        </a>
                        <a href="<?= $client_base ?>/views/signup.php" class="text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 px-4 py-2 rounded-xl transition">
                            Registrarse
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </header>
    <main class="flex-grow">
