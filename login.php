<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hambre Cero - Iniciar Sesión</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="auth-body">
    <div class="auth-card">
        <div class="auth-header">
            <i class="fas fa-hand-holding-heart logo-icon"></i>
            <span class="mision-badge">ODS 2: Hambre Cero</span>
            <h2>Bienvenido</h2>
            <p>Ingresa para gestionar la ayuda</p>
        </div>

        <form action="validar_login.php" method="POST">
            <div class="form-group mb-3">
                <label class="form-label"><i class="fas fa-envelope"></i> Correo Electrónico</label>
                <input type="email" name="correo" class="form-control" placeholder="ejemplo@hambrecero.org" required>
            </div>

            <div class="form-group mb-4">
                <label class="form-label"><i class="fas fa-lock"></i> Contraseña</label>
                <input type="password" name="password" class="form-control" placeholder="••••••••" required>
            </div>

            <button type="submit" class="btn-hambre">
                INICIAR SESIÓN
            </button>
            
            <div class="auth-footer mt-4">
                <p style="color: #718096; margin-bottom: 10px; font-size: 0.9rem;">¿Aún no eres parte del equipo?</p>
                <a href="registro_vista.php" class="btn-voluntario">
                    <i class="fas fa-users"></i> DESEO SER UN VOLUNTARIO
                </a>
            </div>
        </form>
    </div>
</body>
</html>