<?php
$stmt = mysqli_prepare($conn, "SELECT * FROM tramite_certificado_notas WHERE nrotramite=? LIMIT 1");
mysqli_stmt_bind_param($stmt, "i", $nrotramite);
mysqli_stmt_execute($stmt);
$datos = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
?>
<h3>P4: Revisión de Kardex</h3>
<p>Kardex revisa la consistencia de la información académica antes de autorizar la generación del certificado.</p>
<table class="table">
    <tr><th>Estudiante</th><td><?php echo htmlspecialchars($datos['nombre_completo']); ?></td></tr>
    <tr><th>Carrera</th><td><?php echo htmlspecialchars($datos['carrera']); ?></td></tr>
    <tr><th>Datos correctos</th><td><?php echo ($datos['datos_correctos'] ? 'Sí' : 'No'); ?></td></tr>
    <tr><th>Historial validado</th><td><?php echo ($datos['historial_validado'] ? 'Sí' : 'No'); ?></td></tr>
</table>
<label>Observación de Kardex</label>
<textarea name="observacion_kardex" placeholder="Sin observaciones"><?php echo htmlspecialchars($datos['observacion_kardex'] ?? 'Sin observaciones. Información académica aprobada.'); ?></textarea>

<button type="submit" class="btn btn-danger" name="accion" value="rechazar" onclick="return confirm('¿Está seguro de rechazar la obtención del certificado? Se notificará al estudiante.');">Rechazar certificado y notificar al estudiante</button>
