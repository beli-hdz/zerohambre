<?php
// Conexión a la base de datos
$conexion = mysqli_connect("127.0.0.1", "root", "", "hambrecerobd");

if (!$conexion) {
    die("Error de conexión: " . mysqli_connect_error());
}

// Consultamos todos los registros ordenados para que los voluntarios salgan primero
$sql = "SELECT id, nombre, correo, rol FROM usuarios ORDER BY rol DESC";
$resultado = mysqli_query($conexion, $sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Admin - Hambre Cero</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* Paleta de colores Dark Mode con acentos rojos */
        :root {
            --fondo-oscuro: #121212;
            --tarjeta-oscura: #1e1e1e;
            --rojo-admin: #e53e3e;
            --texto-claro: #f5f5f5;
        }

        body {
            background-color: var(--fondo-oscuro);
            color: var(--texto-claro);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 40px 20px;
        }

        .admin-container {
            max-width: 1000px;
            margin: 0 auto;
        }

        .admin-header {
            border-bottom: 2px solid var(--rojo-admin);
            padding-bottom: 20px;
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .admin-header h2 {
            margin: 0;
            font-weight: 700;
        }

        .admin-card {
            background-color: var(--tarjeta-oscura);
            border-radius: 12px;
            border-top: 4px solid var(--rojo-admin);
            padding: 25px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
        }

        /* Estilos de la tabla en modo oscuro */
        .table {
            color: var(--texto-claro);
            margin-top: 20px;
        }

        .table th {
            border-bottom: 2px solid var(--rojo-admin);
            color: var(--rojo-admin);
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 1px;
        }

        .table td {
            border-bottom: 1px solid #333;
            vertical-align: middle;
            padding: 15px 10px;
        }

        /* Etiquetas para diferenciar roles */
        .badge-voluntario {
            background-color: rgba(229, 62, 62, 0.15);
            color: #fc8181;
            border: 1px solid var(--rojo-admin);
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .badge-usuario {
            background-color: rgba(255, 255, 255, 0.05);
            color: #a0aec0;
            border: 1px solid #4a5568;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
        }

        /* Botón de contacto con borde rojo */
        .btn-contactar {
            background-color: transparent;
            color: var(--texto-claro);
            border: 1px solid var(--rojo-admin);
            padding: 6px 15px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 0.9rem;
            transition: all 0.3s ease;
            display: inline-block;
        }

        .btn-contactar:hover {
            background-color: var(--rojo-admin);
            color: white;
            transform: translateY(-2px);
        }
    </style>
</head>
<body>

<div class="admin-container">
    <div class="admin-header">
        <h2><i class="fas fa-shield-alt" style="color: var(--rojo-admin);"></i> Control de Registros</h2>
        <a href="index.html" class="btn btn-outline-light btn-sm"><i class="fas fa-arrow-left"></i> Volver a App Xochitl</a>
    </div>

    <div class="admin-card">
        <h5 class="mb-4 text-white">Base de Datos: hambrecerobd / Tabla: usuarios</h5>
        
        <div class="table-responsive">
            <table class="table table-borderless">
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Rol Asignado</th>
                        <th>Correo Electrónico</th>
                        <th>Acción Rápida</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Comprobamos si hay registros en la base de datos
                    if (mysqli_num_rows($resultado) > 0) {
                        // Recorremos cada usuario encontrado
                        while($fila = mysqli_fetch_assoc($resultado)) {
                            // Extraemos también el ID para poder eliminarlo
                            $id_usuario = $fila['id'];
                            $nombre = htmlspecialchars($fila['nombre']);
                            $correo = htmlspecialchars($fila['correo']);
                            $rol = htmlspecialchars($fila['rol']);
                            
                            echo "<tr>";
                            echo "<td><i class='fas fa-user-circle me-2 text-muted'></i> <strong>$nombre</strong></td>";
                            
                            // Mostramos el diseño de la etiqueta según el rol
                            if ($rol == 'voluntario') {
                                echo "<td><span class='badge-voluntario'><i class='fas fa-hand-holding-heart me-1'></i> Voluntario</span></td>";
                            } else {
                                echo "<td><span class='badge-usuario'><i class='fas fa-user me-1'></i> Usuario</span></td>";
                            }
                            
                            // Mostramos el correo en texto plano
                            echo "<td>$correo</td>";
                            
                            // --- AQUÍ ESTÁ LA NUEVA SECCIÓN DE ACCIONES ---
                            // Usamos d-flex y gap-2 para que los botones se acomoden bonito uno al lado del otro
                            echo "<td class='d-flex align-items-center gap-2'>";
                            
                            // 1. Botón de Eliminar (Para todos)
                            echo "<a href='eliminar_usuario.php?id=$id_usuario' class='btn btn-outline-danger btn-sm' onclick='return confirm(\"¿Seguro que deseas eliminar a $nombre?\")' title='Eliminar'>
                                    <i class='fas fa-trash-alt'></i>
                                  </a>";

                            // 2. Botón de Contactar
                            if ($rol == 'voluntario') {
                                // Botón grande para voluntarios
                                echo "<a href='mailto:$correo?subject=Contacto Voluntariado - Hambre Cero' class='btn-contactar'>
                                        <i class='fas fa-envelope me-1'></i> Contactar
                                      </a>";
                            } else {
                                // Botón pequeño (discreto) para usuarios normales
                                echo "<a href='mailto:$correo?subject=Soporte App Xochitl' class='btn btn-outline-secondary btn-sm' title='Contactar'>
                                        <i class='fas fa-envelope'></i>
                                      </a>";
                            }
                            
                            echo "</td>";
                            // --- FIN DE LA SECCIÓN DE ACCIONES ---

                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='4' class='text-center py-4 text-muted'>Aún no hay registros en la base de datos.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>

<?php 
mysqli_close($conexion); 
?>