<?php
// Conectamos a la base de datos
$conexion = mysqli_connect("127.0.0.1", "root", "", "hambrecerobd");

// Verificamos si recibimos una ID por la URL
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // SQL para borrar al usuario con esa ID específica
    $sql = "DELETE FROM usuarios WHERE id = $id";
    
    // Ejecutamos la orden
    mysqli_query($conexion, $sql);
}

// Cerramos conexión y regresamos al panel de control automáticamente
mysqli_close($conexion);
header("Location: admin_dashboard.php");
exit();
?>