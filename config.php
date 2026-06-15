<?php
// Configuración de conexión para XAMPP/WAMP/Laragon.
// Si tu MySQL tiene contraseña, cambia el valor de $DB_PASS.
$DB_HOST = "localhost";
$DB_USER = "root";
$DB_PASS = "";
$DB_NAME = "umsa_bpm";

$conn = mysqli_connect($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);

if (!$conn) {
    die("Error de conexión a MySQL: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8mb4");

define('APP_NAME', 'BPM - Trámites Universitarios UMSA');
?>
