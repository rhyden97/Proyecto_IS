<?php
$pageTitle = "Registro de Nuevo Paciente";
include __DIR__ . '/common/header.php';
?>

<div class="py-14 px-4 sm:px-6 lg:px-8 flex flex-col justify-center items-center">
    <div class="max-w-2xl w-full space-y-6">
        <div class="text-center">
            <img class="h-14 w-auto mx-auto mb-2" src="<?= $asset_base ?>/img/logo.png" alt="Clínica Virgen de las Nieves">
        </div>

        <div class="bg-white rounded-2xl shadow-xs border border-slate-200/80 p-8 sm:p-10">
            <h1 class="text-xl font-bold text-slate-900 text-center mb-6">Registro de Nuevo Paciente</h1>

            <?php if (isset($_SESSION['error'])): ?>
                <div class="mb-5 p-3 rounded-xl bg-rose-50 border border-rose-100 text-rose-700 text-xs font-medium">
                    <?= htmlspecialchars($_SESSION['error']); ?>
                </div>
                <?php unset($_SESSION['error']); ?>
            <?php endif; ?>

            <form action="<?= $client_base ?>/../server/controllers/signup_process.php" method="POST" class="space-y-4">
                <input type="hidden" name="role" value="patients">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="name" class="block text-xs font-medium text-slate-600 mb-1.5">Nombre</label>
                        <input 
                            type="text" 
                            id="name" 
                            name="name" 
                            placeholder="Ingrese su nombre" 
                            required 
                            class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white transition"
                        >
                    </div>

                    <div>
                        <label for="last" class="block text-xs font-medium text-slate-600 mb-1.5">Apellido</label>
                        <input 
                            type="text" 
                            id="last" 
                            name="last" 
                            placeholder="Ingrese su apellido" 
                            required 
                            class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white transition"
                        >
                    </div>

                    <div>
                        <label for="birth_date" class="block text-xs font-medium text-slate-600 mb-1.5">Fecha de Nacimiento</label>
                        <input 
                            type="date" 
                            id="birth_date" 
                            name="birth_date" 
                            required 
                            class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white transition"
                        >
                    </div>

                    <div>
                        <label for="phone" class="block text-xs font-medium text-slate-600 mb-1.5">Número de Teléfono</label>
                        <input 
                            type="tel" 
                            id="phone" 
                            name="phone" 
                            placeholder="Ingrese su número" 
                            required 
                            class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white transition"
                        >
                    </div>

                    <div>
                        <label for="ci" class="block text-xs font-medium text-slate-600 mb-1.5">CI</label>
                        <input 
                            type="text" 
                            id="ci" 
                            name="ci" 
                            placeholder="Ingrese su CI" 
                            required 
                            class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white transition"
                        >
                    </div>

                    <div>
                        <label for="birth_place" class="block text-xs font-medium text-slate-600 mb-1.5">Lugar de Nacimiento</label>
                        <select 
                            id="birth_place" 
                            name="birth_place" 
                            required 
                            class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white transition"
                        >
                            <option value="">Seleccione una ciudad</option>
                            <option value="La Paz">La Paz</option>
                            <option value="Cochabamba">Cochabamba</option>
                            <option value="Santa Cruz">Santa Cruz</option>
                            <option value="Oruro">Oruro</option>
                            <option value="Potosí">Potosí</option>
                            <option value="Chuquisaca">Chuquisaca</option>
                            <option value="Tarija">Tarija</option>
                            <option value="Beni">Beni</option>
                            <option value="Pando">Pando</option>
                            <option value="Otro">Otro</option>
                        </select>
                    </div>

                    <div>
                        <label for="gender" class="block text-xs font-medium text-slate-600 mb-1.5">Género</label>
                        <select 
                            id="gender" 
                            name="gender" 
                            required 
                            class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white transition"
                        >
                            <option value="">Seleccione una opción</option>
                            <option value="Masculino">Masculino</option>
                            <option value="Femenino">Femenino</option>
                            <option value="Otro">Otro</option>
                        </select>
                    </div>

                    <div>
                        <label for="email" class="block text-xs font-medium text-slate-600 mb-1.5">Correo Electrónico</label>
                        <input 
                            type="email" 
                            id="email" 
                            name="email" 
                            placeholder="ejemplo@correo.com" 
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

                    <div>
                        <label for="confirm_password" class="block text-xs font-medium text-slate-600 mb-1.5">Confirmar Contraseña</label>
                        <input 
                            type="password" 
                            id="confirm_password" 
                            name="confirm_password" 
                            placeholder="••••••••" 
                            required 
                            class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white transition"
                        >
                    </div>
                </div>

                <div class="pt-3">
                    <button 
                        type="submit" 
                        name="buttonsignup" 
                        class="w-full py-2.5 px-4 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-xl text-sm transition"
                    >
                        Registrarse
                    </button>
                </div>

                <div class="text-center text-xs text-slate-400 pt-2">
                    ¿Ya tienes cuenta? 
                    <a href="login.php" class="text-blue-600 hover:text-blue-700 font-medium">Inicia Sesión</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include __DIR__ . '/common/footer.php'; ?>
