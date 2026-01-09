<?php 
session_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tienda de Zapatillas - Inicio</title>
    <link rel="stylesheet" href="/tienda_zapatillas/css/estilos.css">
</head>
<body>
    <div class="container">
        <div class="auth-container">
            <div class="auth-box">
                <div class="tabs">
                    <button class="tab-btn active" onclick="cambiar_tab('login')">Iniciar Sesión</button>
                    <button class="tab-btn" onclick="cambiar_tab('registro')">Registrarse</button>
                </div>

                <?php
                if (!empty($_SESSION['error'])): ?>
                    <div class="error-message"><?php echo htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?></div>
                <?php endif; ?>

                <?php 
                if (!empty($_SESSION['exito'])): ?>
                    <div class="success-message"><?php echo htmlspecialchars($_SESSION['exito']); unset($_SESSION['exito']); ?></div>
                <?php endif; ?>

                <!-- Formulario Login -->
                <form id="login-form" class="auth-form active" method="POST" action="/tienda_zapatillas/php/procesar_login.php">
                    <h2>Iniciar Sesión</h2>
                    
                    <div class="form-group">
                        <label for="login-email">Email:</label>
                        <input type="email" id="login-email" name="email" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="login-contrasena">Contraseña:</label>
                        <input type="password" id="login-contrasena" name="contrasena" required>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Iniciar Sesión</button>
                    
                    <div class="demo-login">
                        <p><strong>Demo Admin:</strong> admin@tienda.com / admin123</p>
                    </div>
                </form>

                <!-- Formulario Registro -->
                <form id="registro-form" class="auth-form" method="POST" action="/tienda_zapatillas/php/procesar_registro.php">
                    <h2>Registrarse</h2>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="registro-nombre">Nombre:</label>
                            <input type="text" id="registro-nombre" name="nombre" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="registro-apellidos">Apellidos:</label>
                            <input type="text" id="registro-apellidos" name="apellidos" required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="registro-email">Email:</label>
                        <input type="email" id="registro-email" name="email" required>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="registro-contrasena">Contraseña:</label>
                            <input type="password" id="registro-contrasena" name="contrasena" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="registro-contrasena-conf">Confirmar Contraseña:</label>
                            <input type="password" id="registro-contrasena-conf" name="contrasena_conf" required>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Registrarse</button>
                </form>
            </div>
        </div>
    </div>

    <script>
        function cambiar_tab(tab) {
            document.querySelectorAll('.auth-form').forEach(f => f.classList.remove('active'));
            document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
            
            if (tab === 'login') {
                document.getElementById('login-form').classList.add('active');
                document.querySelectorAll('.tab-btn')[0].classList.add('active');
            } else {
                document.getElementById('registro-form').classList.add('active');
                document.querySelectorAll('.tab-btn')[1].classList.add('active');
            }
        }
    </script>
</body>
</html>
