<?php
require_once 'config.php';
require_once 'funciones.php';
proteger_sesion();

$nrotramite = (int)($_POST['nrotramite'] ?? 0);
$flujo = $_POST['flujo'] ?? '';
$proceso = $_POST['proceso'] ?? '';
$pantalla = $_POST['pantalla'] ?? '';
$accion = $_POST['accion'] ?? 'siguiente';
$usuario_actual = $_SESSION['usuario'];

function guardar_datos_pantalla($conn, $nrotramite, $flujo, $pantalla) {
    if ($flujo === 'F1') {
        if ($pantalla === 'solicitud_certificado') {
            $codigo = limpiar($_POST['codigo_universitario'] ?? '');
            $ci = limpiar($_POST['ci'] ?? '');
            $nombre = limpiar($_POST['nombre_completo'] ?? '');
            $carrera = limpiar($_POST['carrera'] ?? '');
            $stmt = mysqli_prepare($conn, "UPDATE tramite_certificado_notas SET codigo_universitario=?, ci=?, nombre_completo=?, carrera=? WHERE nrotramite=?");
            mysqli_stmt_bind_param($stmt, "ssssi", $codigo, $ci, $nombre, $carrera, $nrotramite);
            mysqli_stmt_execute($stmt);
        }
        if ($pantalla === 'validacion_datos') {
            $datos_correctos = isset($_POST['datos_correctos']) ? 1 : 0;
            $stmt = mysqli_prepare($conn, "UPDATE tramite_certificado_notas SET datos_correctos=? WHERE nrotramite=?");
            mysqli_stmt_bind_param($stmt, "ii", $datos_correctos, $nrotramite);
            mysqli_stmt_execute($stmt);
        }
        if ($pantalla === 'consulta_historial') {
            $historial = isset($_POST['historial_validado']) ? 1 : 0;
            $stmt = mysqli_prepare($conn, "UPDATE tramite_certificado_notas SET historial_validado=? WHERE nrotramite=?");
            mysqli_stmt_bind_param($stmt, "ii", $historial, $nrotramite);
            mysqli_stmt_execute($stmt);
        }
        if ($pantalla === 'revision_kardex') {
            $obs = limpiar($_POST['observacion_kardex'] ?? '');
            $stmt = mysqli_prepare($conn, "UPDATE tramite_certificado_notas SET observacion_kardex=? WHERE nrotramite=?");
            mysqli_stmt_bind_param($stmt, "si", $obs, $nrotramite);
            mysqli_stmt_execute($stmt);
        }
        if ($pantalla === 'generacion_certificado') {
            $codigo = limpiar($_POST['codigo_verificacion'] ?? '');
            if ($codigo === '') { $codigo = generar_codigo('CERT'); }
            $stmt = mysqli_prepare($conn, "UPDATE tramite_certificado_notas SET codigo_verificacion=? WHERE nrotramite=?");
            mysqli_stmt_bind_param($stmt, "si", $codigo, $nrotramite);
            mysqli_stmt_execute($stmt);
        }
    }

    if ($flujo === 'F2') {
        if ($pantalla === 'inicio_inscripcion') {
            $codigo = limpiar($_POST['codigo_universitario'] ?? '');
            $carrera = limpiar($_POST['carrera'] ?? '');
            $gestion = limpiar($_POST['gestion'] ?? '');
            $stmt = mysqli_prepare($conn, "UPDATE tramite_inscripcion_materias SET codigo_universitario=?, carrera=?, gestion=? WHERE nrotramite=?");
            mysqli_stmt_bind_param($stmt, "sssi", $codigo, $carrera, $gestion, $nrotramite);
            mysqli_stmt_execute($stmt);
        }
        if ($pantalla === 'seleccion_materias') {
            $materias = $_POST['materias'] ?? [];
            if (!is_array($materias)) { $materias = []; }
            $json = json_encode(array_values($materias), JSON_UNESCAPED_UNICODE);
            $stmt = mysqli_prepare($conn, "UPDATE tramite_inscripcion_materias SET materias_json=? WHERE nrotramite=?");
            mysqli_stmt_bind_param($stmt, "si", $json, $nrotramite);
            mysqli_stmt_execute($stmt);
        }
        if ($pantalla === 'validacion_prerrequisitos') {
            $valor = isset($_POST['validacion_prerrequisitos']) ? 1 : 0;
            $stmt = mysqli_prepare($conn, "UPDATE tramite_inscripcion_materias SET validacion_prerrequisitos=? WHERE nrotramite=?");
            mysqli_stmt_bind_param($stmt, "ii", $valor, $nrotramite);
            mysqli_stmt_execute($stmt);
        }
        if ($pantalla === 'validacion_cupos') {
            $valor = isset($_POST['validacion_cupos']) ? 1 : 0;
            $stmt = mysqli_prepare($conn, "UPDATE tramite_inscripcion_materias SET validacion_cupos=? WHERE nrotramite=?");
            mysqli_stmt_bind_param($stmt, "ii", $valor, $nrotramite);
            mysqli_stmt_execute($stmt);
        }
        if ($pantalla === 'constancia_inscripcion') {
            $codigo = limpiar($_POST['constancia_codigo'] ?? '');
            if ($codigo === '') { $codigo = generar_codigo('INS'); }
            $stmt = mysqli_prepare($conn, "UPDATE tramite_inscripcion_materias SET constancia_codigo=? WHERE nrotramite=?");
            mysqli_stmt_bind_param($stmt, "si", $codigo, $nrotramite);
            mysqli_stmt_execute($stmt);
        }
    }
}

mysqli_begin_transaction($conn);
try {
    // Determinar el proceso destino antes de cerrar el proceso actual.
    // La acción "rechazar" solo aplica al flujo F1 en P4: Kardex rechaza la emisión
    // y se genera una notificación pendiente para el estudiante.
    if ($accion === 'rechazar' && $flujo === 'F1' && $proceso === 'P4') {
        $procesoDestino = 'P7';
    } elseif ($accion === 'anterior') {
        $stmtPrev = mysqli_prepare($conn, "SELECT proceso, rol FROM flujoproceso WHERE flujo = ? AND procesosiguiente = ? LIMIT 1");
        mysqli_stmt_bind_param($stmtPrev, "ss", $flujo, $proceso);
        mysqli_stmt_execute($stmtPrev);
        $resPrev = mysqli_stmt_get_result($stmtPrev);
        $prev = mysqli_fetch_assoc($resPrev);
        if (!$prev) {
            mysqli_commit($conn);
            header('Location: bandejae.php?msg=anterior');
            exit;
        }
        $procesoDestino = $prev['proceso'];
    } else {
        $fpActual = obtener_flujo_proceso($conn, $flujo, $proceso);
        $procesoDestino = $fpActual['procesosiguiente'] ?? null;
    }

    guardar_datos_pantalla($conn, $nrotramite, $flujo, $pantalla);

    if ($accion === 'rechazar' && $flujo === 'F1' && $proceso === 'P4') {
        $obsRechazo = limpiar($_POST['observacion_kardex'] ?? 'Certificado rechazado por Kardex.');
        if ($obsRechazo === '') {
            $obsRechazo = 'Certificado rechazado por Kardex.';
        }
        $stmtRechazo = mysqli_prepare($conn, "UPDATE tramite_certificado_notas SET estado_certificado='rechazado', observacion_kardex=?, fecha_rechazo=NOW() WHERE nrotramite=?");
        mysqli_stmt_bind_param($stmtRechazo, "si", $obsRechazo, $nrotramite);
        mysqli_stmt_execute($stmtRechazo);
    }

    // Cerrar proceso actual.
    $stmt = mysqli_prepare($conn, "UPDATE seguimiento SET fechafin = NOW(), estado = 'completado' WHERE nrotramite = ? AND flujo = ? AND proceso = ? AND usuario = ? AND fechafin IS NULL");
    mysqli_stmt_bind_param($stmt, "isss", $nrotramite, $flujo, $proceso, $usuario_actual);
    mysqli_stmt_execute($stmt);

    if ($procesoDestino === null || $procesoDestino === '') {
        mysqli_commit($conn);
        header('Location: bandejae.php?msg=finalizado');
        exit;
    }

    $fpDestino = obtener_flujo_proceso($conn, $flujo, $procesoDestino);
    $usuarioDestino = usuario_destino_por_rol($conn, $fpDestino['rol'], $flujo, $nrotramite, $usuario_actual);

    $stmtIns = mysqli_prepare($conn, "INSERT INTO seguimiento (nrotramite, flujo, proceso, usuario, fechaini, fechafin, estado, observacion) VALUES (?, ?, ?, ?, NOW(), NULL, 'pendiente', '')");
    mysqli_stmt_bind_param($stmtIns, "isss", $nrotramite, $flujo, $procesoDestino, $usuarioDestino);
    mysqli_stmt_execute($stmtIns);

    mysqli_commit($conn);
    if ($accion === 'rechazar') {
        header('Location: bandejae.php?msg=rechazado');
    } else {
        header('Location: bandejae.php?msg=' . ($accion === 'anterior' ? 'anterior' : 'avanzado'));
    }
    exit;
} catch (Throwable $e) {
    mysqli_rollback($conn);
    die('Error en motor BPM: ' . $e->getMessage());
}
?>
