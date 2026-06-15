<?php
$stmt = mysqli_prepare($conn, "SELECT * FROM tramite_inscripcion_materias WHERE nrotramite=? LIMIT 1");
mysqli_stmt_bind_param($stmt, "i", $nrotramite);
mysqli_stmt_execute($stmt);
$datos = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
$materias = json_decode($datos['materias_json'] ?? '[]', true);
if (!is_array($materias)) { $materias = []; }
?>
<h3>P5: Confirmación de inscripción</h3>
<p>El estudiante revisa las materias seleccionadas antes de generar la constancia final.</p>
<table class="table">
    <tr><th>Dato</th><th>Valor</th></tr>
    <tr><td>Código universitario</td><td><?php echo htmlspecialchars($datos['codigo_universitario']); ?></td></tr>
    <tr><td>Carrera</td><td><?php echo htmlspecialchars($datos['carrera']); ?></td></tr>
    <tr><td>Gestión</td><td><?php echo htmlspecialchars($datos['gestion']); ?></td></tr>
    <tr><td>Prerrequisitos</td><td><?php echo $datos['validacion_prerrequisitos'] ? 'Validados' : 'No validados'; ?></td></tr>
    <tr><td>Cupos</td><td><?php echo $datos['validacion_cupos'] ? 'Validados' : 'No validados'; ?></td></tr>
</table>
<h4>Materias seleccionadas</h4>
<ul>
    <?php foreach ($materias as $materia): ?>
        <li><?php echo htmlspecialchars($materia); ?></li>
    <?php endforeach; ?>
</ul>
