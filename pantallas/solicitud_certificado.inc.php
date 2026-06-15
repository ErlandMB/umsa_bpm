<?php
$stmt = mysqli_prepare($conn, "SELECT * FROM tramite_certificado_notas WHERE nrotramite=? LIMIT 1");
mysqli_stmt_bind_param($stmt, "i", $nrotramite);
mysqli_stmt_execute($stmt);
$datos = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
?>
<h3>P1: Solicitud de certificado de notas</h3>
<p>El estudiante registra los datos necesarios para solicitar el certificado de notas. Este trámite no incluye pagos.</p>
<div class="grid">
    <div>
        <label>Código universitario</label>
        <input type="text" name="codigo_universitario" value="<?php echo htmlspecialchars($datos['codigo_universitario'] ?? ''); ?>" required>
    </div>
    <div>
        <label>Carnet de identidad</label>
        <input type="text" name="ci" value="<?php echo htmlspecialchars($datos['ci'] ?? ''); ?>" required>
    </div>
    <div>
        <label>Nombre completo</label>
        <input type="text" name="nombre_completo" value="<?php echo htmlspecialchars($datos['nombre_completo'] ?? ''); ?>" required>
    </div>
    <div>
        <label>Carrera</label>
        <input type="text" name="carrera" value="<?php echo htmlspecialchars($datos['carrera'] ?? 'Ingeniería Industrial'); ?>" required>
    </div>
</div>
