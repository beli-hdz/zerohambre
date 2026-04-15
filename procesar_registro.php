<?php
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
    $nombre = mysqli_real_escape_string($conexion, trim($_POST['nombre']));
    $correo = mysqli_real_escape_string($conexion, trim($_POST['correo']));
    $rol = mysqli_real_escape_string($conexion, $_POST['rol']);
    $password_plana = trim($_POST['password']);

    // 1. VALIDACIÓN DE CONTRASEÑA (Longitud)
    if (strlen($password_plana) < 8) {
        mostrarAlerta('warning', '¡Contraseña muy corta!', 'Por seguridad, tu contraseña debe tener al menos 8 caracteres.', 'window.history.back();');
    }

    // 2. VALIDACIÓN ALFANUMÉRICA
    if (!preg_match('/[A-Za-z]/', $password_plana) || !preg_match('/[0-9]/', $password_plana)) {
        mostrarAlerta('warning', 'Contraseña Insegura', 'La contraseña debe contener al menos una letra y un número.', 'window.history.back();');
    }

    // 3. VERIFICACIÓN DE CORREO DUPLICADO
    $sql_verificar = "SELECT id FROM usuarios WHERE correo = '$correo'";
    $resultado_verificar = mysqli_query($conexion, $sql_verificar);

    if (mysqli_num_rows($resultado_verificar) > 0) {
        mostrarAlerta('error', 'Correo Duplicado', 'Este correo ya está registrado. Por favor, intenta iniciar sesión.', 'window.history.back();');
    }

    // 4. SI TODO ESTÁ BIEN, ENCRIPTAMOS Y GUARDAMOS
    $password_hash = password_hash($password_plana, PASSWORD_DEFAULT);
    $sql = "INSERT INTO usuarios (nombre, correo, password, rol) VALUES ('$nombre', '$correo', '$password_hash', '$rol')";

    if (mysqli_query($conexion, $sql)) {
        // Alerta de éxito que te manda al Login
        mostrarAlerta('success', '¡Bienvenido!', 'Tu registro fue exitoso. Ya eres parte de Hambre Cero.', 'window.location.href="login.php";');
    } else {
        mostrarAlerta('error', 'Error del servidor', 'Hubo un problema: ' . mysqli_error($conexion), 'window.history.back();');
    }
}
mysqli_close($conexion);
?>