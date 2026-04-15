<?php
session_start();
// Conexión a la base de datos
$conexion = mysqli_connect("127.0.0.1", "root", "", "hambrecerobd");

// --- LA MÁQUINA DE ALERTAS BONITAS (SweetAlert2) ---
function mostrarAlerta($icono, $titulo, $texto, $accionNavegador) {
    echo "
    <!DOCTYPE html>
    <html lang='es'>
    <head>
        <meta charset='UTF-8'>
        <meta name='viewport' content='width=device-width, initial-scale=1.0'>
        <title>Aviso - Hambre Cero</title>
        <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
        <style>body { background-color: #f7fafc; font-family: 'Segoe UI', sans-serif; }</style>
    </head>
    <body>
        <script>
            Swal.fire({
                icon: '$icono',
                title: '$titulo',
                text: '$texto',
                confirmButtonColor: '#ffcc00', /* El amarillo de tu app */
                iconColor: '$icono' === 'success' ? '#2c7a7b' : '#e53e3e',
                background: '#ffffff',
                color: '#2d3748',
                backdrop: `rgba(0,0,0,0.6)`
            }).then(() => {
                $accionNavegador
            });
        </script>
    </body>
    </html>
    ";
    exit();
}
// ---------------------------------------------------

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Limpiamos los datos de entrada por seguridad
    $correo = mysqli_real_escape_string($conexion, trim($_POST['correo']));
    $password = trim($_POST['password']);

    // Buscamos al usuario
    $sql = "SELECT id, nombre, password, rol FROM usuarios WHERE correo = '$correo'";
    $resultado = mysqli_query($conexion, $sql);

    if ($fila = mysqli_fetch_assoc($resultado)) {
        // Verificamos la contraseña encriptada
        if (password_verify($password, $fila['password'])) {
            
            // Si todo está bien, creamos la sesión
            $_SESSION['usuario_id'] = $fila['id'];
            $_SESSION['usuario_nombre'] = $fila['nombre'];
            $_SESSION['usuario_rol'] = $fila['rol'];

            // Redirección inteligente según el rol
            if ($fila['rol'] == 'admin' || $correo == 'root@hambrecero.org') {
                header("Location: admin_dashboard.php");
            } else {
                header("Location: index.html");
            }
            exit();

        } else {
            // AQUÍ SALTA LA ALERTA BONITA DE CONTRASEÑA INCORRECTA
            mostrarAlerta('error', 'Acceso denegado', 'La contraseña que ingresaste es incorrecta.', 'window.history.back();');
        }
    } else {
        // AQUÍ SALTA LA ALERTA BONITA DE CORREO INEXISTENTE
        mostrarAlerta('warning', 'Usuario no encontrado', 'El correo ingresado no está registrado en Hambre Cero.', 'window.history.back();');
    }
}
mysqli_close($conexion);
?>