<?php
$stmt = mysqli_prepare($conn, "SELECT * FROM tramite_certificado_notas WHERE nrotramite=? LIMIT 1");
mysqli_stmt_bind_param($stmt, "i", $nrotramite);
mysqli_stmt_execute($stmt);
$datos = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
?>
<h3>P3: Consulta del historial académico</h3>
<p>El sistema consulta las materias cursadas y las notas registradas para el estudiante.</p>
<table class="table">
    <tr><th>Materia</th><th>Nota</th><th>Estado</th></tr>
    <tr><td>Administración de Operaciones</td><td>78</td><td>Aprobado</td></tr>
    <tr><td>Investigación Operativa</td><td>82</td><td>Aprobado</td></tr>
    <tr><td>Gestión de Calidad</td><td>86</td><td>Aprobado</td></tr>
    <tr><td>Sistemas de Información</td><td>90</td><td>Aprobado</td></tr>
</table>
<label><input type="checkbox" name="historial_validado" checked> Historial académico encontrado y validado</label>
