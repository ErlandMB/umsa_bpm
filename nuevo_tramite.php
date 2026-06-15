<?php
require_once 'config.php';
require_once 'funciones.php';
proteger_sesion();

if ($_SESSION['rol'] !== 'estudiante') {
    header('Location: bandejae.php');
    exit;
}

$flujo = $_GET['flujo'] ?? 'F1';
$usuario = $_SESSION['usuario'];

// Generar número correlativo sencillo.
$res = mysqli_query($conn, "SELECT IFNULL(MAX(nrotramite), 1000) + 1 AS nuevo FROM seguimiento");
$row = mysqli_fetch_assoc($res);
$nrotramite = (int)$row['nuevo'];

$proceso_inicial = 'P1';
$fp = obtener_flujo_proceso($conn, $flujo, $proceso_inicial);
if (!$fp) {
    die('No existe configuración para el flujo seleccionado.');
}

mysqli_begin_transaction($conn);
try {
    $stmt = mysqli_prepare($conn, "INSERT INTO seguimiento (nrotramite, flujo, proceso, usuario, fechaini, fechafin, estado, observacion) VALUES (?, ?, ?, ?, NOW(), NULL, 'pendiente', '')");
    mysqli_stmt_bind_param($stmt, "isss", $nrotramite, $flujo, $proceso_inicial, $usuario);
    mysqli_stmt_execute($stmt);

    if ($flujo === 'F1') {
        $stmt2 = mysqli_prepare($conn, "INSERT INTO tramite_certificado_notas (nrotramite, usuario_solicitante, codigo_universitario, ci, nombre_completo, carrera, fecha_creacion) VALUES (?, ?, '', '', ?, '', NOW())");
        $nombre = $_SESSION['nombre'];
        mysqli_stmt_bind_param($stmt2, "iss", $nrotramite, $usuario, $nombre);
        mysqli_stmt_execute($stmt2);
    } else {
        $stmt2 = mysqli_prepare($conn, "INSERT INTO tramite_inscripcion_materias (nrotramite, usuario_solicitante, codigo_universitario, carrera, gestion, materias_json, fecha_creacion) VALUES (?, ?, '', '', '2026-I', '[]', NOW())");
        mysqli_stmt_bind_param($stmt2, "is", $nrotramite, $usuario);
        mysqli_stmt_execute($stmt2);
    }

    mysqli_commit($conn);
    header('Location: bandejae.php?msg=creado');
    exit;
} catch (Throwable $e) {
    mysqli_rollback($conn);
    die('Error al crear trámite: ' . $e->getMessage());
}
?>
