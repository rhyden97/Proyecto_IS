# Sistema Web de Gestión de Citas y Expedientes Médicos (Proyecto_IS)

Sistema web monolítico para la administración de consultas médicas, citas de pacientes y expedientes clínicos para la Clínica Virgen de las Nieves. Desarrollado en PHP nativo y MySQL, con una interfaz moderna y minimalista basada en tarjetas.

---

## Características Principales

- **Portal de Pacientes:**
  - Registro de nuevo paciente con formulario estructurado en dos columnas (datos personales, documento de identidad, lugar y fecha de nacimiento, contacto).
  - Agendamiento de citas médicas en tiempo real con filtrado dinámico de médicos por especialidad y selección de turnos horarios.
  - Panel de control con seguimiento de citas activas, historial de estados (programada, atendida, cancelada) y cancelación de turnos.
  - Consulta digital del historial clínico con diagnósticos y tratamientos prescritos.

- **Portal de Médicos:**
  - Agenda diaria de consultas asignadas con datos de contacto del paciente y fecha/hora del turno.
  - Módulo de atención médica para emisión de expedientes clínicos, registro de diagnósticos y asignación de tratamientos.
  - Visualización e impresión de reportes y fichas médicas oficiales.

- **Portal de Administración:**
  - Tablero central con indicadores clave de gestión (conteo de pacientes registrados, médicos activos y citas en sistema).
  - Directorio general de usuarios y registro de nuevo personal médico con credenciales y especialidad.

---

## Tecnologías Utilizadas

- **Backend:** PHP 8+ (Programación orientada a objetos y procedural, sesiones nativas seguras, sentencias preparadas con MySQLi, hashing de contraseñas con Bcrypt).
- **Base de Datos:** MySQL / MariaDB (Esquema relacional normalizado con integridad referencial, claves foráneas y cascadas).
- **Frontend:** HTML5 semántico, CSS3 estilizado con utilidades modernas compiladas en un archivo estático local, JavaScript vanilla sin dependencias externas.
- **Servidor Web:** Apache (compatible con entornos XAMPP, WAMP, LAMP y contenedores).

---

## Estructura del Proyecto

```text
Proyecto_IS/
├── client/
│   ├── asset/
│   │   ├── css/
│   │   │   ├── input.css
│   │   │   └── tailwind.css
│   │   └── img/
│   ├── views/
│   │   ├── admin/
│   │   ├── common/
│   │   ├── doctor/
│   │   ├── patient/
│   │   ├── error.php
│   │   ├── login.php
│   │   ├── login_admin.php
│   │   └── signup.php
│   └── index.php
├── server/
│   ├── controllers/
│   ├── database/
│   │   ├── code.sql
│   │   └── conection.php
│   └── index.php
├── index.php
└── README.md
```

---

## Configuración de la Base de Datos

El sistema centraliza la conexión a la base de datos mediante una clase singleton en el archivo:
`server/database/conection.php`

### Parámetros Configurables

Dentro de la clase `Database` en `server/database/conection.php` se encuentran las variables de entorno para la conexión:

```php
private $servername = "localhost";
private $username = "root";
private $password = "";
private $dbname = "clinica";
private $port = 3306;
```

- **Servidor y Puerto:** Por defecto apunta a `localhost` y puerto `3306` (puerto estándar de MySQL en XAMPP y MariaDB).
- **Juego de caracteres:** Se fuerza `utf8mb4` para soporte completo de tildes, caracteres especiales y nombres en español.
- **Manejo de Errores:** En caso de que el servicio MySQL esté inactivo o las credenciales no coincidan, el sistema captura la excepción y reporta el mensaje técnico específico sin interrumpir abruptamente el servidor web.

---

## Instalación y Puesta en Marcha

1. **Ubicar el proyecto en el servidor web:**
   Copie o clone la carpeta del proyecto dentro del directorio raíz de documentos de Apache:
   - En Windows (XAMPP): `C:\xampp\htdocs\Sistema_Web_Clinica`
   - En Linux (LAMP / XAMPP): `/opt/lampp/htdocs/Proyecto_IS` o `/var/www/html/Sistema_Web_Clinica`

2. **Importar la Base de Datos:**
   - Inicie los módulos de Apache y MySQL en el panel de control de su servidor local.
   - Acceda a phpMyAdmin (`http://localhost/phpmyadmin`) o a la consola de MySQL.
   - Ejecute o importe el archivo SQL ubicado en:
     `server/database/code.sql`
   - Este script genera la estructura de tablas, relaciones foráneas e inserta los registros iniciales de prueba.

3. **Verificar Parámetros de Conexión:**
   - Si su instalación de MySQL utiliza una contraseña para el usuario `root` distinta de la vacía, o un usuario personalizado, actualice los valores en `server/database/conection.php`.

4. **Acceso a la Aplicación:**
   - Ingrese desde su navegador web a la dirección:
     `http://localhost/Proyecto_IS`
   - El enrutador principal redirigirá automáticamente a la página de bienvenida y reserva de turnos en `client/index.php`.

---

## Cuentas de Acceso para Pruebas

La base de datos incluye cuentas pre-cargadas para evaluar los diferentes módulos del sistema. Todas utilizan la misma clave de prueba: `password123`

| Rol | Correo Electrónico | Contraseña | Módulo Asignado |
| :--- | :--- | :--- | :--- |
| **Administrador** | `admin@clinica.com` | `password123` | Portal de Administración |
| **Médico (Medicina General)** | `dr.perez@clinica.com` | `password123` | Portal Médico |
| **Médico (Pediatría)** | `dra.gomez@clinica.com` | `password123` | Portal Médico |
| **Médico (Cardiología)** | `dr.morales@clinica.com` | `password123` | Portal Médico |
| **Paciente** | `paciente@demo.com` | `password123` | Portal del Paciente |
