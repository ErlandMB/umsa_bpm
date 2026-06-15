<?php
function proteger_sesion() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    if (!isset($_SESSION['usuario'])) {
        header('Location: inicio.php');
        exit;
    }
}

function limpiar($valor) {
    return trim($valor ?? '');
}

function obtener_usuario_por_rol($conn, $rol) {
    $stmt = mysqli_prepare($conn, "SELECT usuario FROM usuarios WHERE rol = ? ORDER BY id ASC LIMIT 1");
    mysqli_stmt_bind_param($stmt, "s", $rol);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    $fila = mysqli_fetch_assoc($res);
    return $fila ? $fila['usuario'] : 'sistema';
}

function obtener_solicitante($conn, $flujo, $nrotramite, $usuario_actual) {
    if ($flujo === 'F1') {
        $stmt = mysqli_prepare($conn, "SELECT usuario_solicitante FROM tramite_certificado_notas WHERE nrotramite = ? LIMIT 1");
    } else {
        $stmt = mysqli_prepare($conn, "SELECT usuario_solicitante FROM tramite_inscripcion_materias WHERE nrotramite = ? LIMIT 1");
    }
    mysqli_stmt_bind_param($stmt, "i", $nrotramite);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    $fila = mysqli_fetch_assoc($res);
    return $fila ? $fila['usuario_solicitante'] : $usuario_actual;
}

function usuario_destino_por_rol($conn, $rol, $flujo, $nrotramite, $usuario_actual) {
    if ($rol === 'estudiante') {
        return obtener_solicitante($conn, $flujo, $nrotramite, $usuario_actual);
    }
    return obtener_usuario_por_rol($conn, $rol);
}

function obtener_flujo_proceso($conn, $flujo, $proceso) {
    $stmt = mysqli_prepare($conn, "SELECT * FROM flujoproceso WHERE flujo = ? AND proceso = ? LIMIT 1");
    mysqli_stmt_bind_param($stmt, "ss", $flujo, $proceso);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    return mysqli_fetch_assoc($res);
}

function generar_codigo($prefijo) {
    return $prefijo . '-' . date('Ymd') . '-' . strtoupper(substr(md5(uniqid('', true)), 0, 6));
}
?>
