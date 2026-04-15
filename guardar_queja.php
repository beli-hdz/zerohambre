<?php
$conexion = mysqli_connect("127.0.0.1", "root", "", "hambrecerobd");

// Máquina de alertas con SweetAlert
function mostrarAlerta($icono, $titulo, $texto) {
    echo "
    <!DOCTYPE html>
    <html>
    <head><script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script></head>
    <body style='font-family: sans-serif; background-color: #f7fafc;'>
        <script>
            Swal.fire({
                icon: '$icono',
                title: '$titulo',
                text: '$texto',
                confirmButtonColor: '#ffcc00'
            }).then(() => { window.location.href = 'index.html#seccion-problematica'; });
        </script>
    </body>
    </html>";
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Escapamos el texto para seguridad
    $situacion = mysqli_real_escape_string($conexion, $_POST['situacion']);

    // Insertamos la queja en la base de datos
    $sql = "INSERT INTO quejas (situacion) VALUES ('$situacion')";

    if (mysqli_query($conexion, $sql)) {
        mostrarAlerta('success', '¡Reporte Enviado!', 'Gracias por alzar la voz. Hemos registrado esta situación en nuestra base de datos.');
    } else {
        mostrarAlerta('error', 'Error', 'No pudimos guardar el reporte: ' . mysqli_error($conexion));
    }
}

mysqli_close($conexion);
?>