<?php
require_once 'config.php';
require_once 'funciones.php';
proteger_sesion();

$nrotramite = (int)($_GET['nrotramite'] ?? 0);
$flujo = $_GET['flujo'] ?? '';
$proceso = $_GET['proceso'] ?? '';
$usuario = $_SESSION['usuario'];

if (!$nrotramite || !$flujo || !$proceso) {
    header('Location: bandejae.php');
    exit;
}

$sql = "SELECT s.*, fp.pantalla, fp.rol, fp.nombre_proceso, fp.procesosiguiente
        FROM seguimiento s
        INNER JOIN flujoproceso fp ON fp.flujo = s.flujo AND fp.proceso = s.proceso
        WHERE s.nrotramite = ? AND s.flujo = ? AND s.proceso = ? AND s.fechafin IS NULL
        LIMIT 1";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "iss", $nrotramite, $flujo, $proceso);
mysqli_stmt_execute($stmt);
$resultado = mysqli_stmt_get_result($stmt);
$fila = mysqli_fetch_assoc($resultado);

if (!$fila) {
    die('No existe un proceso pendiente para este trámite.');
}

if ($fila['usuario'] !== $usuario) {
    die('Este proceso está asignado al usuario: ' . htmlspecialchars($fila['usuario']) . '. Debe ingresar con ese usuario para atenderlo.');
}

$pantalla = $fila['pantalla'];
$archivo_pantalla = __DIR__ . '/pantallas/' . $pantalla . '.inc.php';

include 'plantilla_header.php';
?>

<div class="card">
    <h2><?php echo htmlspecialchars($fila['nombre_proceso']); ?></h2>
    <p>
        <span class="badge badge-blue">Flujo: <?php echo htmlspecialchars($flujo); ?></span>
        <span class="badge badge-green">Proceso: <?php echo htmlspecialchars($proceso); ?></span>
        <span class="badge badge-orange">Pantalla: <?php echo htmlspecialchars($pantalla); ?></span>
        <span class="badge">Rol: <?php echo htmlspecialchars($fila['rol']); ?></span>
    </p>
    <p class="small">Número de trámite: <?php echo htmlspecialchars($nrotramite); ?></p>
</div>

<div class="card">
    <form method="POST" action="motor.php">
        <?php
        if (file_exists($archivo_pantalla)) {
            include $archivo_pantalla;
        } else {
            echo '<div class="alert alert-warning">No existe el archivo de pantalla: ' . htmlspecialchars($pantalla) . '.inc.php</div>';
        }
        ?>

        <input type="hidden" name="nrotramite" value="<?php echo htmlspecialchars($nrotramite); ?>">
        <input type="hidden" name="flujo" value="<?php echo htmlspecialchars($flujo); ?>">
        <input type="hidden" name="proceso" value="<?php echo htmlspecialchars($proceso); ?>">
        <input type="hidden" name="pantalla" value="<?php echo htmlspecialchars($pantalla); ?>">
        <hr>
        <button type="submit" class="btn btn-primary" name="accion" value="siguiente">Siguiente</button>
        <button type="submit" class="btn btn-secondary" name="accion" value="anterior">Anterior</button>
        <a class="btn btn-light" href="bandejae.php">Volver a bandeja</a>
    </form>
</div>

<?php include 'plantilla_footer.php'; ?>
