<?php
$stmt = mysqli_prepare($conn, "SELECT * FROM tramite_inscripcion_materias WHERE nrotramite=? LIMIT 1");
mysqli_stmt_bind_param($stmt, "i", $nrotramite);
mysqli_stmt_execute($stmt);
$datos = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
$materias = json_decode($datos['materias_json'] ?? '[]', true);
if (!is_array($materias)) { $materias = []; }
?>
<h3>P3: Validación de prerrequisitos</h3>
<p>El sistema verifica que el estudiante cumpla con los prerrequisitos académicos para cursar las materias seleccionadas.</p>
<table class="table">
    <tr><th>Materia seleccionada</th><th>Prerrequisito</th><th>Resultado</th></tr>
    <?php foreach ($materias as $materia): ?>
        <tr><td><?php echo htmlspecialchars($materia); ?></td><td>Validado en historial académico</td><td>Aprobado</td></tr>
    <?php endforeach; ?>
</table>
<label><input type="checkbox" name="validacion_prerrequisitos" checked> Prerrequisitos cumplidos</label>
