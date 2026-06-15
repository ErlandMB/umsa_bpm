<?php
$stmt = mysqli_prepare($conn, "SELECT * FROM tramite_certificado_notas WHERE nrotramite=? LIMIT 1");
mysqli_stmt_bind_param($stmt, "i", $nrotramite);
mysqli_stmt_execute($stmt);
$datos = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
?>
<h3>P2: Validación de datos personales</h3>
<p>El sistema verifica que los datos del estudiante estén completos y correspondan al registro académico.</p>
<table class="table">
    <tr><th>Código universitario</th><td><?php echo htmlspecialchars($datos['codigo_universitario']); ?></td></tr>
    <tr><th>CI</th><td><?php echo htmlspecialchars($datos['ci']); ?></td></tr>
    <tr><th>Nombre completo</th><td><?php echo htmlspecialchars($datos['nombre_completo']); ?></td></tr>
    <tr><th>Carrera</th><td><?php echo htmlspecialchars($datos['carrera']); ?></td></tr>
</table>
<label><input type="checkbox" name="datos_correctos" checked> Datos personales correctos</label>
