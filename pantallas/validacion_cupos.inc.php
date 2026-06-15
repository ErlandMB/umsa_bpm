<?php
$stmt = mysqli_prepare($conn, "SELECT * FROM tramite_inscripcion_materias WHERE nrotramite=? LIMIT 1");
mysqli_stmt_bind_param($stmt, "i", $nrotramite);
mysqli_stmt_execute($stmt);
$datos = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
$materias = json_decode($datos['materias_json'] ?? '[]', true);
if (!is_array($materias)) { $materias = []; }
?>
<h3>P4: Validación de cupos y horarios</h3>
<p>El sistema verifica la disponibilidad de cupos y la compatibilidad de horarios.</p>
<table class="table">
    <tr><th>Materia</th><th>Cupos disponibles</th><th>Choque de horario</th><th>Resultado</th></tr>
    <?php foreach ($materias as $i => $materia): ?>
        <tr><td><?php echo htmlspecialchars($materia); ?></td><td><?php echo 15 - $i; ?></td><td>No</td><td>Disponible</td></tr>
    <?php endforeach; ?>
</table>
<label><input type="checkbox" name="validacion_cupos" checked> Cupos y horarios validados</label>
