<?php
session_start();

if (isset($_SESSION['usuario'])) {
    header('Location: bandejae.php');
    exit;
}

$error = $_GET['error'] ?? '';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ingreso - BPM UMSA</title>
    <link rel="stylesheet" href="assets/estilos.css">

    <style>
        .botones-superiores {
            display: flex;
            gap: 10px;
            justify-content: center;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }

        .modal-fondo {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.85);
            z-index: 9999;
            justify-content: center;
            align-items: center;
        }

        .modal-contenido {
            width: 90%;
            height: 90%;
            background: black;
            border-radius: 12px;
            position: relative;
            padding: 15px;
        }

        .modal-contenido iframe {
            width: 100%;
            height: 100%;
            border: none;
            border-radius: 10px;
        }

        .btn-cerrar {
            position: absolute;
            right: -10px;
            top: -15px;
            z-index: 10000;
            padding: 0px 0px;
            cursor: pointer;
            background: red;
            color: white;
            border: none;
            font-size: 18px;
            font-weight: bold;
            border-radius: 50%;
        }
    </style>
</head>

<body>

    <div class="container">
        <div class="card login-card">

            <div class="botones-superiores">

                <!-- BOTÓN PARA AVATAR 3D -->
                <button class="btn btn-primary" onclick="abrirAvatar3D()">
                    Ver Avatar 3D
                </button>

                <!-- BOTÓN PARA VIDEO / MODELO 3D -->
                <button class="btn btn-primary" onclick="abrirModelo3D()">
                    Ver modelo 3D
                </button>

            </div>

            <h2>Trámites Universitarios UMSA</h2>
            <p class="small">Ingrese su usuario y contraseña</p>

            <?php if ($error): ?>
                <div class="alert alert-warning">
                    Usuario o contraseña incorrectos.
                </div>
            <?php endif; ?>

            <form action="iniciologin.php" method="POST">
                <label>Usuario</label>
                <input type="text" name="usuario" required placeholder="Ejemplo: yadira">

                <label>Contraseña</label>
                <input type="password" name="clave" required placeholder="12345">

                <br><br>

                <button class="btn btn-primary" type="submit">
                    Ingresar
                </button>
            </form>

            <hr>

            <p><strong>Usuarios de prueba:</strong></p>

            <table class="table">
                <tr>
                    <th>Usuario</th>
                    <th>Clave</th>
                    <th>Rol</th>
                </tr>
                <tr>
                    <td>yadira</td>
                    <td>12345</td>
                    <td>estudiante</td>
                </tr>
                <tr>
                    <td>kardex</td>
                    <td>12345</td>
                    <td>kardex</td>
                </tr>
                <tr>
                    <td>sistema</td>
                    <td>12345</td>
                    <td>sistema</td>
                </tr>
            </table>

        </div>
    </div>

    <!-- MODAL DEL AVATAR 3D SKETCHFAB -->
    <div id="modalAvatar3D" class="modal-fondo">
        <div class="modal-contenido">
            <button class="btn-cerrar" onclick="cerrarAvatar3D()">X</button>

            <iframe
                title="Fotogrametría Avatar"
                src="https://sketchfab.com/models/15659a33dc1e4a26891e0020526788a8/embed"
                allowfullscreen>
            </iframe>
        </div>
    </div>

    <!-- MODAL DEL VIDEO DE YOUTUBE -->
    <div id="modalModelo3D" class="modal-fondo">
        <div class="modal-contenido">
            <button class="btn-cerrar" onclick="cerrarModelo3D()">X</button>

            <iframe
                id="videoModelo3D"
                title="Modelo 3D en video"
                src=""
                allow="autoplay; encrypted-media"
                allowfullscreen>
            </iframe>
        </div>
    </div>

    <script>
        function abrirAvatar3D() {
            document.getElementById('modalAvatar3D').style.display = 'flex';
        }

        function cerrarAvatar3D() {
            document.getElementById('modalAvatar3D').style.display = 'none';
        }

        function abrirModelo3D() {
            document.getElementById('modalModelo3D').style.display = 'flex';

            document.getElementById('videoModelo3D').src =
                'https://www.youtube.com/embed/1SjBUKYi0yI?autoplay=1';
        }

        function cerrarModelo3D() {
            document.getElementById('modalModelo3D').style.display = 'none';

            // Esto detiene el video cuando se cierra la ventana
            document.getElementById('videoModelo3D').src = '';
        }
    </script>

</body>
</html>