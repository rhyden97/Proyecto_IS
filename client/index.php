<?php
$pageTitle = "Inicio";
require_once __DIR__ . '/../server/database/conection.php';
include __DIR__ . '/views/common/header.php';

$doctorsQuery = "SELECT id, first_name, last_name, specialty, phone FROM doctors ORDER BY id ASC LIMIT 3";
$doctorsResult = $conn->query($doctorsQuery);
$featuredDoctors = $doctorsResult ? $doctorsResult->fetch_all(MYSQLI_ASSOC) : [];
$doctorPhotos = ['author1.jpg', 'author2.jpg', 'author3.jpg'];
?>

<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16 space-y-20">

    <section class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
        <div class="lg:col-span-7 space-y-6">
            <h1 class="text-3xl sm:text-5xl font-extrabold text-slate-900 tracking-tight leading-tight">
                Atención médica especializada, citas sin esperas.
            </h1>
            <p class="text-base sm:text-lg text-slate-600 leading-relaxed max-w-xl">
                En Clínica Virgen de las Nieves facilitamos el acceso a consultas médicas, seguimiento clínico y atención continua en un entorno simple y accesible para el paciente.
            </p>
            <div class="flex flex-col sm:flex-row gap-3 pt-2">
                <a href="views/signup.php" class="px-6 py-3 text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 rounded-xl transition text-center shadow-xs">
                    Crear Cuenta de Paciente
                </a>
                <a href="views/login.php" class="px-6 py-3 text-sm font-medium text-slate-700 bg-white hover:bg-slate-50 border border-slate-200 rounded-xl transition text-center">
                    Ingresar a mi Portal
                </a>
            </div>
        </div>

        <div class="lg:col-span-5">
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-6 sm:p-7 space-y-4">
                <div class="border-b border-slate-100 pb-3">
                    <h2 class="text-base font-bold text-slate-900">Reserva de Turno</h2>
                    <p class="text-xs text-slate-500">Selecciona especialidad y fecha para consultar disponibilidad</p>
                </div>

                <form action="views/signup.php" method="GET" class="space-y-3.5">
                    <div>
                        <label for="hero-spec" class="block text-xs font-medium text-slate-600 mb-1">Especialidad</label>
                        <select id="hero-spec" name="specialty" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white">
                            <option value="Medicina General">Medicina General</option>
                            <option value="Pediatría">Pediatría</option>
                            <option value="Cardiología">Cardiología</option>
                            <option value="Dermatología">Dermatología</option>
                            <option value="Ginecología">Ginecología</option>
                            <option value="Oftalmología">Oftalmología</option>
                        </select>
                    </div>

                    <div>
                        <label for="hero-date" class="block text-xs font-medium text-slate-600 mb-1">Fecha Preferida</label>
                        <input 
                            type="date" 
                            id="hero-date" 
                            name="date" 
                            min="<?= date('Y-m-d') ?>" 
                            value="<?= date('Y-m-d') ?>" 
                            class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white"
                        >
                    </div>

                    <div class="pt-1">
                        <button type="submit" class="w-full py-2.5 px-4 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-xl text-sm transition">
                            Continuar Reserva &rarr;
                        </button>
                    </div>

                    <p class="text-center text-xs text-slate-400">
                        ¿Ya estás registrado? <a href="views/login.php" class="text-blue-600 hover:underline">Inicia sesión</a>
                    </p>
                </form>
            </div>
        </div>
    </section>

    <?php if (!empty($featuredDoctors)): ?>
    <section class="space-y-6">
        <div class="flex justify-between items-end border-b border-slate-200/80 pb-4">
            <div>
                <h2 class="text-xl font-bold text-slate-900">Especialistas Médicos</h2>
                <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Profesionales a cargo de tus consultas y seguimiento</p>
            </div>
            <a href="views/login.php" class="text-xs sm:text-sm font-medium text-blue-600 hover:text-blue-800">
                Ver todos los turnos &rarr;
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <?php foreach ($featuredDoctors as $idx => $doc): ?>
                <?php $photo = $doctorPhotos[$idx % count($doctorPhotos)]; ?>
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-5 flex flex-col justify-between space-y-4">
                    <div class="flex items-center gap-4">
                        <img 
                            src="asset/img/<?= $photo ?>" 
                            alt="Dr. <?= htmlspecialchars($doc['first_name'] . ' ' . $doc['last_name']) ?>"
                            class="w-16 h-16 rounded-xl object-cover bg-slate-100"
                        >
                        <div>
                            <h3 class="text-sm font-bold text-slate-900">Dr. <?= htmlspecialchars($doc['first_name'] . ' ' . $doc['last_name']) ?></h3>
                            <p class="text-xs text-blue-600 font-medium"><?= htmlspecialchars($doc['specialty']) ?></p>
                            <p class="text-xs text-slate-400 mt-1"><?= htmlspecialchars($doc['phone']) ?></p>
                        </div>
                    </div>

                    <a href="views/login.php" class="w-full text-center py-2 px-3 bg-slate-50 hover:bg-slate-100 border border-slate-200 rounded-xl text-xs font-medium text-slate-700 transition">
                        Agendar Consulta
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </section>
    <?php endif; ?>

    <section id="especialidades" class="space-y-6">
        <div class="border-b border-slate-200/80 pb-4">
            <h2 class="text-xl font-bold text-slate-900">Áreas de Atención</h2>
            <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Servicios clínicos disponibles para consulta ambulatoria</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs space-y-2">
                <h3 class="text-sm font-bold text-slate-900">Medicina General</h3>
                <p class="text-xs text-slate-500 leading-relaxed">
                    Evaluación médica inicial, chequeos preventivos y control de patologías comunes.
                </p>
            </div>

            <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs space-y-2">
                <h3 class="text-sm font-bold text-slate-900">Pediatría</h3>
                <p class="text-xs text-slate-500 leading-relaxed">
                    Cuidado integral de la salud, crecimiento y desarrollo de recién nacidos, niños y adolescentes.
                </p>
            </div>

            <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs space-y-2">
                <h3 class="text-sm font-bold text-slate-900">Cardiología</h3>
                <p class="text-xs text-slate-500 leading-relaxed">
                    Diagnóstico cardiovascular, control de presión arterial y evaluación del ritmo cardíaco.
                </p>
            </div>

            <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs space-y-2">
                <h3 class="text-sm font-bold text-slate-900">Dermatología</h3>
                <p class="text-xs text-slate-500 leading-relaxed">
                    Atención de afecciones cutáneas, alergias dermatológicas y cuidado clínico de la piel.
                </p>
            </div>

            <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs space-y-2">
                <h3 class="text-sm font-bold text-slate-900">Ginecología</h3>
                <p class="text-xs text-slate-500 leading-relaxed">
                    Salud integral de la mujer, control preventivo, exámenes periódicos y orientación clínica.
                </p>
            </div>

            <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs space-y-2">
                <h3 class="text-sm font-bold text-slate-900">Oftalmología</h3>
                <p class="text-xs text-slate-500 leading-relaxed">
                    Evaluación de la salud visual, detección temprana de alteraciones y cuidado ocular.
                </p>
            </div>
        </div>
    </section>

    <section id="horarios" class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-6 sm:p-8 space-y-6">
        <div>
            <h2 class="text-xl font-bold text-slate-900">Horarios y Ubicación</h2>
            <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Atención continua para pacientes y emergencias</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 pt-1 text-sm divide-y sm:divide-y-0 sm:divide-x divide-slate-100">
            <div class="space-y-1">
                <span class="block text-xs font-medium text-slate-400">Consultas Externas</span>
                <span class="block font-semibold text-slate-900">Lunes a Viernes</span>
                <span class="block text-xs text-slate-500">08:00 - 20:00</span>
            </div>
            <div class="pt-4 sm:pt-0 sm:pl-6 space-y-1">
                <span class="block text-xs font-medium text-slate-400">Fin de Semana</span>
                <span class="block font-semibold text-slate-900">Sábados</span>
                <span class="block text-xs text-slate-500">09:00 - 18:30</span>
            </div>
            <div class="pt-4 sm:pt-0 sm:pl-6 space-y-1">
                <span class="block text-xs font-medium text-slate-400">Emergencias</span>
                <span class="block font-semibold text-slate-900">Atención 24 Horas</span>
                <span class="block text-xs text-slate-500">Todos los días del año</span>
            </div>
        </div>

        <div class="border-t border-slate-100 pt-4 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-2 text-xs text-slate-500">
            <span>Ubicación: Av. Principal camino a Viacha, Nro. 1</span>
            <span>Central Telefónica: +591 2 2840000</span>
        </div>
    </section>

</div>

<?php include __DIR__ . '/views/common/footer.php'; ?>