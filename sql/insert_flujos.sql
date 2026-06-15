-- Inserciones principales de flujos BPM.
-- Ejecutar después de tener creadas las tablas usuarios, flujoproceso y seguimiento.

USE umsa_bpm;

INSERT INTO usuarios (usuario, clave, nombre, rol) VALUES
('yadira', '12345', 'Yadira Callisaya Quispe', 'estudiante'),
('kardex', '12345', 'Responsable de Kardex', 'kardex'),
('sistema', '12345', 'Sistema Académico', 'sistema');

INSERT INTO flujoproceso (flujo, proceso, procesosiguiente, tipo, rol, pantalla, nombre_proceso) VALUES
('F1', 'P1', 'P2', 'I', 'estudiante', 'solicitud_certificado', 'Solicitud de certificado de notas'),
('F1', 'P2', 'P3', 'P', 'sistema', 'validacion_datos', 'Validación de datos personales'),
('F1', 'P3', 'P4', 'P', 'sistema', 'consulta_historial', 'Consulta de historial académico'),
('F1', 'P4', 'P5', 'P', 'kardex', 'revision_kardex', 'Revisión de Kardex'),
('F1', 'P5', 'P6', 'P', 'sistema', 'generacion_certificado', 'Generación del certificado digital'),
('F1', 'P6', NULL, 'F', 'estudiante', 'descarga_certificado', 'Descarga del certificado'),
('F1', 'P7', NULL, 'F', 'estudiante', 'notificacion_rechazo', 'Notificación de rechazo del certificado'),
('F2', 'P1', 'P2', 'I', 'estudiante', 'inicio_inscripcion', 'Inicio de inscripción de materias'),
('F2', 'P2', 'P3', 'P', 'estudiante', 'seleccion_materias', 'Selección de materias'),
('F2', 'P3', 'P4', 'P', 'sistema', 'validacion_prerrequisitos', 'Validación de prerrequisitos'),
('F2', 'P4', 'P5', 'P', 'sistema', 'validacion_cupos', 'Validación de cupos y horarios'),
('F2', 'P5', 'P6', 'P', 'estudiante', 'confirmacion_inscripcion', 'Confirmación de inscripción'),
('F2', 'P6', NULL, 'F', 'estudiante', 'constancia_inscripcion', 'Constancia digital de inscripción');
