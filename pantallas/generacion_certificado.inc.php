<?php
$stmt = mysqli_prepare($conn, "SELECT * FROM tramite_certificado_notas WHERE nrotramite=? LIMIT 1");
mysqli_stmt_bind_param($stmt, "i", $nrotramite);
mysqli_stmt_execute($stmt);
$datos = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
$codigo = $datos['codigo_verificacion'] ?: generar_codigo('CERT');
?>
<h3>P5: Generación del certificado digital</h3>
<p>El sistema genera el certificado digital de notas y asigna un código de verificación.</p>
<div class="alert alert-info">
    Código sugerido de verificación: <strong><?php echo htmlspecialchars($codigo); ?></strong>
</div>
<label>Código de verificación / QR</label>
<input type="text" name="codigo_verificacion" value="<?php echo htmlspecialchars($codigo); ?>">
