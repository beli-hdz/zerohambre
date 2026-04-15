<?php
// Nos conectamos a la base de datos
$conexion = mysqli_connect("127.0.0.1", "root", "", "hambrecerobd");

// 1. Escribe aquí la nueva contraseña que quieras (ej. admin123)
$nueva_password = "admin123"; 

// 2. La encriptamos por seguridad (asumiendo que tu login usa password_verify)
$password_encriptada = password_hash($nueva_password, PASSWORD_DEFAULT);

/* NOTA: Si en tu proyecto guardaste las contraseñas sin encriptar (texto normal), 
   borra la línea de arriba y quítale las dos diagonales a la línea de abajo: */
// $password_encriptada = $nueva_password;

// 3. Buscamos al usuario que tenga el rol de 'admin' y le actualizamos la contraseña
$sql = "UPDATE usuarios SET password = '$password_encriptada' WHERE rol = 'admin'";

if (mysqli_query($conexion, $sql)) {
    echo "<h2 style='color: #2c7a7b; font-family: sans-serif; text-align: center; margin-top: 50px;'>
            ¡Éxito! Tu contraseña de administrador ha sido cambiada a: <b>$nueva_password</b>
          </h2>";
    echo "<div style='text-align: center; margin-top: 20px;'>
            <a href='login.php' style='padding: 10px 20px; background: #ffcc00; text-decoration: none; color: black; border-radius: 5px; font-weight: bold;'>Ir al Login</a>
          </div>";
} else {
    echo "Hubo un error: " . mysqli_error($conexion);
}

mysqli_close($conexion);
?>