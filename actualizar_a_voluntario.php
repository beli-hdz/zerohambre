<?php
session_start();
$conexion = mysqli_connect("127.0.0.1", "root", "", "hambrecerobd");

// Verificamos que el usuario esté logueado
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit();
}

$id_usuario = $_SESSION['usuario_id'];

// MÁQUINA DE ALERTAS (Reutilizamos tu diseño anterior)
function mostrarAlerta($icono, $titulo, $texto, $redireccion) {
    echo "
    <!DOCTYPE html>
    <html>
    <head>
        <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
    </head>
    <body style='font-family: sans-serif;'>
        <script>
            Swal.fire({
                icon: '$icono',
                title: '$titulo',
                text: '$texto',
                confirmButtonColor: '#ffcc00'
            }).then(() => { window.location.href = '$redireccion'; });
        </script>
    </body>
    </html>";
    exit();
}

// EJECUTAMOS EL "UPDATE" (La esencia de la 5ta función)
$sql = "UPDATE usuarios SET rol = 'voluntario' WHERE id = '$id_usuario'";

if (mysqli_query($conexion, $sql)) {
    // Actualizamos también la sesión para que el cambio se note de inmediato
    $_SESSION['usuario_rol'] = 'voluntario';
    
    mostrarAlerta('success', '¡Felicidades!', 'Ahora eres un Voluntario oficial de Hambre Cero.', 'index.html');
} else {
    mostrarAlerta('error', 'Error', 'No pudimos procesar tu solicitud: ' . mysqli_error($conexion), 'index.html');
}

mysqli_close($conexion);
?>