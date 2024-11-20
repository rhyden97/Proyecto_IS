CREATE DATABASE IF NOT EXISTS clinica CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE clinica;

DROP TABLE IF EXISTS appointments;
DROP TABLE IF EXISTS medical_records;
DROP TABLE IF EXISTS notifications;
DROP TABLE IF EXISTS schedules;
DROP TABLE IF EXISTS patients;
DROP TABLE IF EXISTS doctors;
DROP TABLE IF EXISTS admins;

CREATE TABLE patients (
  id INT PRIMARY KEY AUTO_INCREMENT,
  first_name VARCHAR(100) NOT NULL,
  last_name VARCHAR(100) NOT NULL,
  birth_date DATE NULL,
  phone VARCHAR(20) NOT NULL,
  ci VARCHAR(30) NULL,
  birth_place VARCHAR(100) NULL,
  gender ENUM('Masculino', 'Femenino', 'Otro') NOT NULL DEFAULT 'Masculino',
  email VARCHAR(150) UNIQUE NOT NULL,
  password VARCHAR(255) NOT NULL,
  photo VARCHAR(255) DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX (id)
) ENGINE=InnoDB;

CREATE TABLE doctors (
  id INT PRIMARY KEY AUTO_INCREMENT,
  first_name VARCHAR(100) NOT NULL,
  last_name VARCHAR(100) NOT NULL,
  email VARCHAR(150) UNIQUE NOT NULL,
  phone VARCHAR(20) NOT NULL,
  password VARCHAR(255) NOT NULL,
  photo VARCHAR(255) DEFAULT NULL,
  specialty ENUM('Medicina General', 'Pediatría', 'Cardiología', 'Dermatología', 'Ginecología', 'Oftalmología') NOT NULL DEFAULT 'Medicina General',
  gender ENUM('Masculino', 'Femenino', 'Otro') NOT NULL DEFAULT 'Masculino',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX (id)
) ENGINE=InnoDB;

CREATE TABLE admins (
  admin_id INT PRIMARY KEY AUTO_INCREMENT,
  first_name VARCHAR(100) NOT NULL,
  last_name VARCHAR(100) NOT NULL,
  email VARCHAR(150) UNIQUE NOT NULL,
  password VARCHAR(255) NOT NULL,
  role ENUM('superadmin', 'manager') DEFAULT 'manager',
  is_active BOOLEAN DEFAULT TRUE,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE schedules (
  schedule_id INT PRIMARY KEY AUTO_INCREMENT,
  doctor_id INT NOT NULL,
  start_time TIME NOT NULL,
  end_time TIME NOT NULL,
  availability ENUM('available', 'unavailable') DEFAULT 'available',
  shift ENUM('morning', 'afternoon', 'night') NOT NULL,
  FOREIGN KEY (doctor_id) REFERENCES doctors(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE appointments (
  appointment_id INT PRIMARY KEY AUTO_INCREMENT,
  patient_id INT NOT NULL,
  doctor_id INT NOT NULL,
  appointment_date DATE NOT NULL,
  appointment_time TIME NOT NULL,
  status ENUM('scheduled', 'cancelled', 'completed') DEFAULT 'scheduled',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE CASCADE ON UPDATE CASCADE,
  FOREIGN KEY (doctor_id) REFERENCES doctors(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE medical_records (
  record_id INT PRIMARY KEY AUTO_INCREMENT,
  patient_id INT NOT NULL,
  doctor_id INT NOT NULL,
  record_date DATE NOT NULL,
  diagnosis TEXT,
  treatment TEXT,
  studies TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE CASCADE ON UPDATE CASCADE,
  FOREIGN KEY (doctor_id) REFERENCES doctors(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

INSERT INTO admins (first_name, last_name, email, password, role) VALUES
('Admin', 'Principal', 'admin@clinica.com', '$2y$10$txCzu7Zk605ybPuYnLJxL.tmVMCcerBN5ICX7S2NIAp4//UPoFEla', 'superadmin');

INSERT INTO doctors (first_name, last_name, email, phone, password, specialty, gender) VALUES
('Carlos', 'Pérez', 'dr.perez@clinica.com', '+591 71234567', '$2y$10$txCzu7Zk605ybPuYnLJxL.tmVMCcerBN5ICX7S2NIAp4//UPoFEla', 'Medicina General', 'Masculino'),
('Elena', 'Gómez', 'dra.gomez@clinica.com', '+591 72345678', '$2y$10$txCzu7Zk605ybPuYnLJxL.tmVMCcerBN5ICX7S2NIAp4//UPoFEla', 'Pediatría', 'Femenino'),
('Roberto', 'Morales', 'dr.morales@clinica.com', '+591 73456789', '$2y$10$txCzu7Zk605ybPuYnLJxL.tmVMCcerBN5ICX7S2NIAp4//UPoFEla', 'Cardiología', 'Masculino');

INSERT INTO schedules (doctor_id, start_time, end_time, availability, shift) VALUES
(1, '08:00:00', '12:00:00', 'available', 'morning'),
(1, '14:00:00', '18:00:00', 'available', 'afternoon'),
(2, '09:00:00', '13:00:00', 'available', 'morning'),
(2, '15:00:00', '19:00:00', 'available', 'afternoon'),
(3, '08:30:00', '12:30:00', 'available', 'morning');

INSERT INTO patients (first_name, last_name, birth_date, phone, ci, birth_place, gender, email, password) VALUES
('Juan', 'Mamani', '1995-06-15', '+591 78901234', '8492012 LP', 'La Paz', 'Masculino', 'paciente@demo.com', '$2y$10$txCzu7Zk605ybPuYnLJxL.tmVMCcerBN5ICX7S2NIAp4//UPoFEla');

INSERT INTO appointments (patient_id, doctor_id, appointment_date, appointment_time, status) VALUES
(1, 1, CURDATE() + INTERVAL 2 DAY, '10:00:00', 'scheduled');

INSERT INTO medical_records (patient_id, doctor_id, record_date, diagnosis, treatment, studies) VALUES
(1, 1, CURDATE() - INTERVAL 15 DAY, 'Faringitis aguda leve', 'Amoxicilina 500mg cada 8 horas por 7 días, abundantes líquidos.', 'Sin estudios complementarios requeridos.');
