-- Actualización para agregar la opción de rechazo por Kardex en el flujo F1.
-- Usar este archivo si ya tienes importada la base de datos anterior.

USE umsa_bpm;

ALTER TABLE tramite_certificado_notas
    ADD COLUMN estado_certificado VARCHAR(30) NOT NULL DEFAULT 'en_proceso' AFTER codigo_verificacion,
    ADD COLUMN fecha_rechazo DATETIME NULL AFTER estado_certificado;

INSERT INTO flujoproceso (flujo, proceso, procesosiguiente, tipo, rol, pantalla, nombre_proceso)
VALUES ('F1', 'P7', NULL, 'F', 'estudiante', 'notificacion_rechazo', 'Notificación de rechazo del certificado')
ON DUPLICATE KEY UPDATE
    procesosiguiente = VALUES(procesosiguiente),
    tipo = VALUES(tipo),
    rol = VALUES(rol),
    pantalla = VALUES(pantalla),
    nombre_proceso = VALUES(nombre_proceso);
