<?php
$stmt = mysqli_prepare($conn, "SELECT * FROM tramite_inscripcion_materias WHERE nrotramite=? LIMIT 1");
mysqli_stmt_bind_param($stmt, "i", $nrotramite);
mysqli_stmt_execute($stmt);
$datos = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
?>
<h3>P1: Inicio de inscripción de materias</h3>
<p>El estudiante registra sus datos para iniciar la inscripción de materias de la gestión correspondiente.</p>
<div class="grid">
    <div>
        <label>Código universitario</label>
        <input type="text" name="codigo_universitario" value="<?php echo htmlspecialchars($datos['codigo_universitario'] ?? ''); ?>" required>
    </div>
    <div>
        <label>Carrera</label>
        <input type="text" name="carrera" value="<?php echo htmlspecialchars($datos['carrera'] ?? 'Ingeniería Industrial'); ?>" required>
    </div>
    <div>
        <label>Gestión académica</label>
        <input type="text" name="gestion" value="<?php echo htmlspecialchars($datos['gestion'] ?? '2026-I'); ?>" required>
    </div>
</div>
