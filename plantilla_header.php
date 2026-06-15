<?php if (session_status() === PHP_SESSION_NONE) { session_start(); } ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title><?php echo APP_NAME; ?></title>
    <link rel="stylesheet" href="assets/estilos.css">
</head>
<body>
<div class="header">
    <h1><?php echo APP_NAME; ?></h1>
    <div class="usuario">
        <?php echo htmlspecialchars($_SESSION['nombre'] ?? ''); ?>
        <span class="badge badge-blue">Rol: <?php echo htmlspecialchars($_SESSION['rol'] ?? ''); ?></span>
        <a class="btn btn-light" href="logout.php">Salir</a>
    </div>
</div>
<div class="container">
