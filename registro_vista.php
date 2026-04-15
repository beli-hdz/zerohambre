<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hambre Cero - Crear Cuenta</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="auth-body">
    <div class="auth-card">
        <div class="auth-header">
            <i class="fas fa-user-plus logo-icon"></i>
            <span class="mision-badge">Únete al cambio</span>
            <h2>Crear Cuenta</h2>
            <p>Sé parte del equipo de Hambre Cero.</p>
        </div>
        
        <form action="procesar_registro.php" method="POST">
            <!-- 1. Campo de Nombre -->
            <div class="form-group mb-3">
                <label class="form-label"><i class="fas fa-user"></i> Nombre Completo</label>
                <input type="text" name="nombre" class="form-control" placeholder="Tu nombre" required>
            </div>

            <!-- 2. Campo de Correo Electrónico -->
            <div class="form-group mb-3">
                <label class="form-label"><i class="fas fa-envelope"></i> Correo Electrónico</label>
                <input type="email" name="correo" class="form-control" placeholder="tu@correo.com" required>
            </div>

            <!-- 3. Selector de Rol -->
            <div class="form-group mb-3">
                <label class="form-label"><i class="fas fa-hands-helping"></i> ¿Cómo deseas participar?</label>
                <select name="rol" class="form-control" required>
                    <option value="voluntario">Deseo ser Voluntario (Ayudar)</option>
                    <option value="usuario">Deseo ser Usuario (Recibir apoyo / Info)</option>
                </select>
            </div>

            <!-- 4. Campo de Contraseña con validación de 8 caracteres -->
            <div class="form-group mb-4">
                <label class="form-label"><i class="fas fa-lock"></i> Contraseña</label>
                <div class="input-group">
                    <input type="password" id="passwordInput" name="password" class="form-control" 
                        placeholder="Mínimo 8 caracteres (Letras y números)" 
                        required 
                        minlength="8"
                        pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}"
                        title="La contraseña debe tener al menos 8 caracteres, incluyendo una mayúscula, una minúscula y un número">
                    
                    <button class="btn btn-outline-secondary" type="button" id="btnOjito" style="border-color: #edf2f7; background-color: #f8fafc;">
                        <i class="fas fa-eye" id="iconoOjito"></i>
                    </button>
                </div>
            </div>

            <button type="submit" class="btn-hambre">
                REGISTRARSE
            </button>
            
            <!-- Pie de formulario para volver al Login -->
            <div class="auth-footer mt-4">
                <p style="color: #718096; margin-bottom: 10px; font-size: 0.9rem;">¿Ya eres parte del equipo?</p>
                <a href="login.php" style="text-decoration: none; font-weight: bold; color: var(--texto-oscuro); border-bottom: 2px solid var(--amarillo-principal);">
                    Inicia sesión aquí
                </a>
            </div>
        </form>
    </div>
    <script>
        const btnOjito = document.getElementById('btnOjito');
        const passwordInput = document.getElementById('passwordInput');
        const iconoOjito = document.getElementById('iconoOjito');

        btnOjito.addEventListener('click', function() {
            // Verificamos si el input está como 'password' o como 'text'
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text'; // Mostramos la contraseña
                iconoOjito.classList.remove('fa-eye');
                iconoOjito.classList.add('fa-eye-slash'); // Cambiamos al ojito tachado
            } else {
                passwordInput.type = 'password'; // Ocultamos la contraseña
                iconoOjito.classList.remove('fa-eye-slash');
                iconoOjito.classList.add('fa-eye'); // Regresamos al ojito normal
            }
        });
    </script>
</body>
</html>