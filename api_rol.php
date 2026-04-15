<?php
session_start();
// Respondemos en formato JSON
header('Content-Type: application/json');

$rol = isset($_SESSION['usuario_rol']) ? $_SESSION['usuario_rol'] : 'invitado';

// Imprimimos la respuesta
echo json_encode(['rol' => $rol]);
?>