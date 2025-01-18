<?php
$pageTitle = "Portal de Administración";
include __DIR__ . '/common/header.php';
?>

<div class="py-14 px-4 sm:px-6 lg:px-8 flex flex-col justify-center items-center">
    <div class="max-w-md w-full space-y-6">
        <div class="text-center">
            <img class="h-14 w-auto mx-auto mb-2" src="<?= $asset_base ?>/img/logo.png" alt="Clínica Virgen de las Nieves">
        </div>

        <div class="bg-white rounded-2xl shadow-xs border border-slate-200/80 p-8 sm:p-10">
            <h1 class="text-xl font-bold text-slate-900 text-center mb-6">Acceso Administrativo</h1>

            <?php if (isset($_SESSION['error'])): ?>
                <div class="mb-5 p-3 rounded-xl bg-rose-50 border border-rose-100 text-rose-700 text-xs font-medium">
                    <?= htmlspecialchars($_SESSION['error']); ?>
                </div>
                <?php unset($_SESSION['error']); ?>
            <?php endif; ?>

            <form action="<?= $client_base ?>/../server/controllers/login_process.php" method="POST" class="space-y-4">
                <input type="hidden" name="role" value="admin">

                <div>
                    <label for="email" class="block text-xs font-medium text-slate-600 mb-1.5">Correo</label>
                    <input 
                        type="email" 
                        id="email" 
                        name="email" 
                        placeholder="admin@clinica.com" 
                        required 
                        class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white transition"
                    >
                </div>

                <div>
                    <label for="password" class="block text-xs font-medium text-slate-600 mb-1.5">Contraseña</label>
                    <input 
                        type="password" 
                        id="password" 
                        name="password" 
                        placeholder="••••••••" 
                        required 
                        class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white transition"
                    >
                </div>

                <div class="pt-2">
                    <button 
                        type="submit" 
                        name="buttonlogin" 
                        class="w-full py-2.5 px-4 bg-slate-900 hover:bg-slate-800 text-white font-medium rounded-xl text-sm transition"
                    >
                        Ingresar
                    </button>
                </div>

                <div class="text-center text-xs text-slate-400 pt-3">
                    <a href="login.php" class="text-blue-600 hover:text-blue-700 font-medium">&larr; Volver a Iniciar Sesión</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include __DIR__ . '/common/footer.php'; ?>
