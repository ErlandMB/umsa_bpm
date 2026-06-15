<?php
$stmt = mysqli_prepare($conn, "SELECT * FROM tramite_inscripcion_materias WHERE nrotramite=? LIMIT 1");
mysqli_stmt_bind_param($stmt, "i", $nrotramite);
mysqli_stmt_execute($stmt);
$datos = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
$materias = json_decode($datos['materias_json'] ?? '[]', true);
if (!is_array($materias)) { $materias = []; }
$codigo = $datos['constancia_codigo'] ?: generar_codigo('INS');
?>
<h3>P6: Constancia digital de inscripción</h3>
<p>El sistema muestra la constancia digital de inscripción. Al presionar “Siguiente”, el flujo F2 finalizará.</p>
<label>Código de constancia</label>
<input type="text" name="constancia_codigo" value="<?php echo htmlspecialchars($codigo); ?>">
<div class="card">
    <h3>Constancia de inscripción</h3>
    <p><strong>Código universitario:</strong> <?php echo htmlspecialchars($datos['codigo_universitario']); ?></p>
    <p><strong>Carrera:</strong> <?php echo htmlspecialchars($datos['carrera']); ?></p>
    <p><strong>Gestión:</strong> <?php echo htmlspecialchars($datos['gestion']); ?></p>
    <p><strong>Código de constancia:</strong> <?php echo htmlspecialchars($codigo); ?></p>
    <ul>
        <?php foreach ($materias as $materia): ?>
            <li><?php echo htmlspecialchars($materia); ?></li>
        <?php endforeach; ?>
    </ul>
</div>
