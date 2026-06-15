<?php
$stmt = mysqli_prepare($conn, "SELECT * FROM tramite_certificado_notas WHERE nrotramite=? LIMIT 1");
mysqli_stmt_bind_param($stmt, "i", $nrotramite);
mysqli_stmt_execute($stmt);
$datos = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
?>
<h3>P7: Notificación de rechazo del certificado</h3>
<p>El estudiante visualiza la respuesta emitida por Kardex sobre la solicitud del certificado de notas.</p>
<div class="alert alert-danger">
    <strong>Trámite rechazado:</strong> Kardex rechazó la obtención del certificado de notas.
</div>
<table class="table">
    <tr><th>Nro. trámite</th><td><?php echo htmlspecialchars($nrotramite); ?></td></tr>
    <tr><th>Estudiante</th><td><?php echo htmlspecialchars($datos['nombre_completo']); ?></td></tr>
    <tr><th>Código universitario</th><td><?php echo htmlspecialchars($datos['codigo_universitario']); ?></td></tr>
    <tr><th>Carrera</th><td><?php echo htmlspecialchars($datos['carrera']); ?></td></tr>
    <tr><th>Estado</th><td><?php echo htmlspecialchars($datos['estado_certificado'] ?? 'rechazado'); ?></td></tr>
    <tr><th>Fecha de rechazo</th><td><?php echo htmlspecialchars($datos['fecha_rechazo'] ?? ''); ?></td></tr>
</table>
<label>Motivo u observación de Kardex</label>
<textarea readonly><?php echo htmlspecialchars($datos['observacion_kardex'] ?? 'Sin observación registrada.'); ?></textarea>
<div class="alert alert-info">Al presionar “Siguiente”, la notificación será cerrada y el flujo finalizará.</div>
