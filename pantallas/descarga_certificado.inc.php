<?php
$stmt = mysqli_prepare($conn, "SELECT * FROM tramite_certificado_notas WHERE nrotramite=? LIMIT 1");
mysqli_stmt_bind_param($stmt, "i", $nrotramite);
mysqli_stmt_execute($stmt);
$datos = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
?>
<h3>P6: Descarga del certificado</h3>
<p>El estudiante visualiza el resultado final del trámite y puede descargar el certificado digital.</p>
<div class="card">
    <h3>Certificado de notas - Vista previa</h3>
    <p><strong>Estudiante:</strong> <?php echo htmlspecialchars($datos['nombre_completo']); ?></p>
    <p><strong>Código universitario:</strong> <?php echo htmlspecialchars($datos['codigo_universitario']); ?></p>
    <p><strong>Carrera:</strong> <?php echo htmlspecialchars($datos['carrera']); ?></p>
    <p><strong>Código de verificación:</strong> <?php echo htmlspecialchars($datos['codigo_verificacion']); ?></p>
    <table class="table">
        <tr><th>Materia</th><th>Nota</th><th>Estado</th></tr>
        <tr><td>Administración de Operaciones</td><td>78</td><td>Aprobado</td></tr>
        <tr><td>Investigación Operativa</td><td>82</td><td>Aprobado</td></tr>
        <tr><td>Gestión de Calidad</td><td>86</td><td>Aprobado</td></tr>
        <tr><td>Sistemas de Información</td><td>90</td><td>Aprobado</td></tr>
    </table>
</div>
<div class="alert alert-success">Al presionar “Siguiente”, el flujo F1 finalizará.</div>
