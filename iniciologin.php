<?php
session_start();
require_once 'config.php';

$usuario = trim($_POST['usuario'] ?? '');
$clave = trim($_POST['clave'] ?? '');

$stmt = mysqli_prepare($conn, "SELECT usuario, nombre, rol FROM usuarios WHERE usuario = ? AND clave = ? LIMIT 1");
mysqli_stmt_bind_param($stmt, "ss", $usuario, $clave);
mysqli_stmt_execute($stmt);
$resultado = mysqli_stmt_get_result($stmt);
$fila = mysqli_fetch_assoc($resultado);

if ($fila) {
    $_SESSION['usuario'] = $fila['usuario'];
    $_SESSION['nombre'] = $fila['nombre'];
    $_SESSION['rol'] = $fila['rol'];
    header('Location: bandejae.php');
    exit;
}

header('Location: inicio.php?error=1');
exit;
?>
