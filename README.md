# BPM - Trámites Universitarios UMSA

Sistema de práctica en PHP + MySQL para modelar trámites universitarios mediante flujo BPM con la lógica:

- **flujo**: identifica el trámite completo. Ejemplo: F1, F2.
- **proceso**: identifica cada etapa. Ejemplo: P1, P2, P3.
- **procesosiguiente**: indica a qué etapa avanza el trámite.
- **pantalla**: archivo `.inc.php` que se carga en el formulario.
- **rol**: usuario o área que atiende la etapa.

## Flujos incluidos

### F1 - Certificado de notas sin pago
P1 Solicitud de certificado → P2 Validación de datos → P3 Consulta historial → P4 Revisión Kardex → P5 Generación certificado → P6 Descarga certificado → FIN

### F2 - Inscripción de materias
P1 Inicio inscripción → P2 Selección materias → P3 Validación prerrequisitos → P4 Validación cupos → P5 Confirmación inscripción → P6 Constancia inscripción → FIN

## Instalación en XAMPP

1. Copiar la carpeta `umsa_bpm` dentro de `htdocs`.
2. Abrir phpMyAdmin.
3. Importar el archivo `sql/database.sql`.
4. En el navegador abrir:

```text
http://localhost/umsa_bpm/inicio.php
```

## Usuarios de prueba

| Usuario | Clave | Rol |
|---|---|---|
| yadira | 12345 | estudiante |
| kardex | 12345 | kardex |
| sistema | 12345 | sistema |

## Uso

1. Ingresar como `yadira`.
2. Crear o abrir un trámite pendiente.
3. Presionar **Siguiente** para avanzar.
4. Cuando el trámite pase a una etapa con otro rol, cerrar sesión e ingresar con el usuario correspondiente:
   - `sistema` para validaciones automáticas.
   - `kardex` para revisión académica.
   - `yadira` para etapas del estudiante.

## Archivo SQL

El archivo `sql/database.sql` crea toda la base de datos, tablas, usuarios, flujos e inserta un trámite inicial de ejemplo.

## Actualización: rechazo de certificado por Kardex

Se agregó una opción en el proceso **F1 - P4 Revisión de Kardex** para que el usuario con rol **kardex** pueda rechazar la obtención del certificado de notas.

Funcionamiento:

1. El estudiante solicita el certificado.
2. El trámite avanza normalmente hasta **P4: Revisión de Kardex**.
3. Kardex puede presionar **Rechazar certificado y notificar al estudiante**.
4. El sistema guarda la observación de Kardex, cambia el estado del certificado a **rechazado** y crea una notificación para el estudiante en **F1 - P7**.
5. El estudiante ingresa a su bandeja y visualiza el motivo del rechazo.

Si ya tenías la base de datos importada, ejecuta el archivo:

`sql/actualizacion_rechazo_kardex.sql`

Si importarás la base desde cero, usa directamente:

`sql/database.sql`
