<?php
require_once 'config.php';
require_once 'funciones.php';
proteger_sesion();
include 'plantilla_header.php';

$usuario = $_SESSION['usuario'];
$rol = $_SESSION['rol'];
$mensaje = $_GET['msg'] ?? '';

$sql = "SELECT s.id, s.nrotramite, s.flujo, s.proceso, s.fechaini, fp.nombre_proceso, fp.pantalla, fp.rol
        FROM seguimiento s
        INNER JOIN flujoproceso fp ON fp.flujo = s.flujo AND fp.proceso = s.proceso
        WHERE s.fechafin IS NULL AND s.usuario = ?
        ORDER BY s.fechaini DESC";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "s", $usuario);
mysqli_stmt_execute($stmt);
$resultado = mysqli_stmt_get_result($stmt);
?>

<div class="card">
    <h2>Bandeja de procesos pendientes</h2>
    <p>En esta pantalla se muestran los trámites asignados al usuario conectado, según el rol definido en la tabla <strong>flujoproceso</strong>.</p>
    <?php if ($mensaje === 'creado'): ?>
        <div class="alert alert-success">El trámite fue creado correctamente.</div>
    <?php elseif ($mensaje === 'avanzado'): ?>
        <div class="alert alert-success">El proceso avanzó a la siguiente etapa.</div>
    <?php elseif ($mensaje === 'finalizado'): ?>
        <div class="alert alert-success">El trámite finalizó correctamente.</div>
    <?php elseif ($mensaje === 'anterior'): ?>
        <div class="alert alert-info">El proceso regresó a la etapa anterior.</div>
    <?php elseif ($mensaje === 'rechazado'): ?>
        <div class="alert alert-warning">El certificado fue rechazado por Kardex y se notificó al estudiante.</div>
    <?php endif; ?>

    <?php if ($rol === 'estudiante'): ?>
        <a class="btn btn-primary" href="nuevo_tramite.php?flujo=F1">Nuevo trámite: Certificado de notas</a>
        <a class="btn btn-success" href="nuevo_tramite.php?flujo=F2">Nuevo trámite: Inscripción de materias</a>
    <?php endif; ?>
</div>

<div class="card">
    <h3>Procesos asignados</h3>
    <table class="table">
        <tr>
            <th>Nro. trámite</th>
            <th>Flujo</th>
            <th>Proceso</th>
            <th>Pantalla</th>
            <th>Rol</th>
            <th>Fecha inicio</th>
            <th>Acción</th>
        </tr>
        <?php if (mysqli_num_rows($resultado) === 0): ?>
            <tr><td colspan="7">No existen procesos pendientes para este usuario.</td></tr>
        <?php endif; ?>
        <?php while ($fila = mysqli_fetch_assoc($resultado)): ?>
            <tr>
                <td><?php echo htmlspecialchars($fila['nrotramite']); ?></td>
                <td><span class="badge badge-blue"><?php echo htmlspecialchars($fila['flujo']); ?></span></td>
                <td><?php echo htmlspecialchars($fila['proceso'] . ' - ' . $fila['nombre_proceso']); ?></td>
                <td><?php echo htmlspecialchars($fila['pantalla']); ?></td>
                <td><?php echo htmlspecialchars($fila['rol']); ?></td>
                <td><?php echo htmlspecialchars($fila['fechaini']); ?></td>
                <td>
                    <a class="btn btn-primary" href="index.php?nrotramite=<?php echo urlencode($fila['nrotramite']); ?>&flujo=<?php echo urlencode($fila['flujo']); ?>&proceso=<?php echo urlencode($fila['proceso']); ?>">Ir al flujo</a>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>
</div>

<!-- <div class="card">
    <h3>Mapa principal de flujos</h3>
    <p><strong>F1:</strong> Certificado de notas sin pago: P1 → P2 → P3 → P4 → P5 → P6 → FIN / Rechazo en P4 → P7 → FIN</p>
    <p><strong>F2:</strong> Inscripción de materias: P1 → P2 → P3 → P4 → P5 → P6 → FIN</p>
</div> -->

<?php include 'plantilla_footer.php'; ?>
