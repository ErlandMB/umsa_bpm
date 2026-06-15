-- Base de datos para el sistema BPM de Trámites Universitarios UMSA
-- Importar este archivo en phpMyAdmin o ejecutar en MySQL.

CREATE DATABASE IF NOT EXISTS umsa_bpm
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE umsa_bpm;

DROP TABLE IF EXISTS seguimiento;
DROP TABLE IF EXISTS tramite_certificado_notas;
DROP TABLE IF EXISTS tramite_inscripcion_materias;
DROP TABLE IF EXISTS flujoproceso;
DROP TABLE IF EXISTS usuarios;

CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario VARCHAR(50) NOT NULL UNIQUE,
    clave VARCHAR(100) NOT NULL,
    nombre VARCHAR(150) NOT NULL,
    rol VARCHAR(50) NOT NULL
);

CREATE TABLE flujoproceso (
    flujo VARCHAR(10) NOT NULL,
    proceso VARCHAR(10) NOT NULL,
    procesosiguiente VARCHAR(10) NULL,
    tipo VARCHAR(5) NOT NULL,
    rol VARCHAR(50) NOT NULL,
    pantalla VARCHAR(100) NOT NULL,
    nombre_proceso VARCHAR(150) NOT NULL,
    PRIMARY KEY (flujo, proceso)
);

CREATE TABLE seguimiento (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nrotramite INT NOT NULL,
    flujo VARCHAR(10) NOT NULL,
    proceso VARCHAR(10) NOT NULL,
    usuario VARCHAR(50) NOT NULL,
    fechaini DATETIME NOT NULL,
    fechafin DATETIME NULL,
    estado VARCHAR(30) NOT NULL DEFAULT 'pendiente',
    observacion TEXT NULL,
    INDEX idx_seguimiento_usuario (usuario),
    INDEX idx_seguimiento_tramite (nrotramite),
    CONSTRAINT fk_seg_flujoproceso FOREIGN KEY (flujo, proceso)
        REFERENCES flujoproceso(flujo, proceso)
);

CREATE TABLE tramite_certificado_notas (
    nrotramite INT PRIMARY KEY,
    usuario_solicitante VARCHAR(50) NOT NULL,
    codigo_universitario VARCHAR(30) NULL,
    ci VARCHAR(30) NULL,
    nombre_completo VARCHAR(180) NULL,
    carrera VARCHAR(150) NULL,
    datos_correctos TINYINT(1) DEFAULT 0,
    historial_validado TINYINT(1) DEFAULT 0,
    observacion_kardex TEXT NULL,
    codigo_verificacion VARCHAR(50) NULL,
    estado_certificado VARCHAR(30) NOT NULL DEFAULT 'en_proceso',
    fecha_rechazo DATETIME NULL,
    fecha_creacion DATETIME NOT NULL
);

CREATE TABLE tramite_inscripcion_materias (
    nrotramite INT PRIMARY KEY,
    usuario_solicitante VARCHAR(50) NOT NULL,
    codigo_universitario VARCHAR(30) NULL,
    carrera VARCHAR(150) NULL,
    gestion VARCHAR(30) NULL,
    materias_json TEXT NULL,
    validacion_prerrequisitos TINYINT(1) DEFAULT 0,
    validacion_cupos TINYINT(1) DEFAULT 0,
    constancia_codigo VARCHAR(50) NULL,
    fecha_creacion DATETIME NOT NULL
);

-- Usuarios de prueba. La clave es 12345 para facilitar la práctica.
INSERT INTO usuarios (usuario, clave, nombre, rol) VALUES
('yadira', '12345', 'Yadira Callisaya Quispe', 'estudiante'),
('kardex', '12345', 'Responsable de Kardex', 'kardex'),
('sistema', '12345', 'Sistema Académico', 'sistema');

-- Flujo F1: Emisión de certificado de notas sin pago.
INSERT INTO flujoproceso (flujo, proceso, procesosiguiente, tipo, rol, pantalla, nombre_proceso) VALUES
('F1', 'P1', 'P2', 'I', 'estudiante', 'solicitud_certificado', 'Solicitud de certificado de notas'),
('F1', 'P2', 'P3', 'P', 'sistema', 'validacion_datos', 'Validación de datos personales'),
('F1', 'P3', 'P4', 'P', 'sistema', 'consulta_historial', 'Consulta de historial académico'),
('F1', 'P4', 'P5', 'P', 'kardex', 'revision_kardex', 'Revisión de Kardex'),
('F1', 'P5', 'P6', 'P', 'sistema', 'generacion_certificado', 'Generación del certificado digital'),
('F1', 'P6', NULL, 'F', 'estudiante', 'descarga_certificado', 'Descarga del certificado'),
('F1', 'P7', NULL, 'F', 'estudiante', 'notificacion_rechazo', 'Notificación de rechazo del certificado');

-- Flujo F2: Inscripción de materias.
INSERT INTO flujoproceso (flujo, proceso, procesosiguiente, tipo, rol, pantalla, nombre_proceso) VALUES
('F2', 'P1', 'P2', 'I', 'estudiante', 'inicio_inscripcion', 'Inicio de inscripción de materias'),
('F2', 'P2', 'P3', 'P', 'estudiante', 'seleccion_materias', 'Selección de materias'),
('F2', 'P3', 'P4', 'P', 'sistema', 'validacion_prerrequisitos', 'Validación de prerrequisitos'),
('F2', 'P4', 'P5', 'P', 'sistema', 'validacion_cupos', 'Validación de cupos y horarios'),
('F2', 'P5', 'P6', 'P', 'estudiante', 'confirmacion_inscripcion', 'Confirmación de inscripción'),
('F2', 'P6', NULL, 'F', 'estudiante', 'constancia_inscripcion', 'Constancia digital de inscripción');

-- Trámite de ejemplo para F1 en bandeja del estudiante.
INSERT INTO tramite_certificado_notas
(nrotramite, usuario_solicitante, codigo_universitario, ci, nombre_completo, carrera, datos_correctos, historial_validado, observacion_kardex, codigo_verificacion, estado_certificado, fecha_rechazo, fecha_creacion)
VALUES
(1001, 'yadira', '20260001', '12345678', 'Yadira Callisaya Quispe', 'Ingeniería Industrial', 0, 0, NULL, NULL, 'en_proceso', NULL, NOW());

INSERT INTO seguimiento
(nrotramite, flujo, proceso, usuario, fechaini, fechafin, estado, observacion)
VALUES
(1001, 'F1', 'P1', 'yadira', NOW(), NULL, 'pendiente', 'Trámite de ejemplo inicial');
