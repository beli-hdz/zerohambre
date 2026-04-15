<?php
// Encendemos la sesión solo para poder destruirla
session_start();

// Vaciamos todas las variables de sesión
session_unset();

// Destruimos la sesión por completo
session_destroy();

// Redirigimos al usuario de vuelta a la página principal
header("Location: index.html");
exit();
?>