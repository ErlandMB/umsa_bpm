<?php
$stmt = mysqli_prepare($conn, "SELECT * FROM tramite_inscripcion_materias WHERE nrotramite=? LIMIT 1");
mysqli_stmt_bind_param($stmt, "i", $nrotramite);
mysqli_stmt_execute($stmt);
$datos = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
$seleccionadas = json_decode($datos['materias_json'] ?? '[]', true);
if (!is_array($seleccionadas)) { $seleccionadas = []; }
$materias = [
    'IND-301 Administración de Operaciones',
    'IND-315 Investigación Operativa',
    'IND-330 Sistemas de Información',
    'IND-350 Gestión de Calidad',
    'IND-370 Automatización Industrial'
];
?>
<h3>P2: Selección de materias</h3>
<p>El estudiante selecciona las asignaturas y paralelos disponibles para la gestión académica.</p>
<table class="table">
    <tr><th>Seleccionar</th><th>Materia</th><th>Paralelo</th><th>Horario</th></tr>
    <?php foreach ($materias as $i => $materia): ?>
        <tr>
            <td><input type="checkbox" name="materias[]" value="<?php echo htmlspecialchars($materia); ?>" <?php echo in_array($materia, $seleccionadas) ? 'checked' : ''; ?>></td>
            <td><?php echo htmlspecialchars($materia); ?></td>
            <td><?php echo chr(65 + $i); ?></td>
            <td><?php echo (8 + $i) . ':00 - ' . (10 + $i) . ':00'; ?></td>
        </tr>
    <?php endforeach; ?>
</table>
