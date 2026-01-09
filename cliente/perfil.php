<?php
session_start();
require_once($_SERVER['DOCUMENT_ROOT'] . '/tienda_zapatillas/php/config/funciones.php');
require_once($_SERVER['DOCUMENT_ROOT'] . '/tienda_zapatillas/php/config/conexion.php');

verificar_autenticacion();

$id_usuario = $_SESSION['id_usuario'];
$query = "SELECT * FROM usuarios WHERE id_usuario = ?";
$stmt = $conexion->prepare($query);
$stmt->bind_param('i', $id_usuario);
$stmt->execute();
$usuario = $stmt->get_result()->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Perfil</title>
    <link rel="stylesheet" href="/tienda_zapatillas/css/estilos.css">
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <div class="navbar-brand">
                <h1>Tienda de Zapatillas</h1>
            </div>
            <ul class="navbar-menu">
                <li><a href="/tienda_zapatillas/cliente/tienda.php">Tienda</a></li>
                <li><a href="/tienda_zapatillas/cliente/carrito.php">Carrito</a></li>
                <li><a href="/tienda_zapatillas/cliente/pedidos.php">Mis Pedidos</a></li>
                <li><a href="/tienda_zapatillas/logout.php">Cerrar Sesión</a></li>
            </ul>
        </div>
    </nav>

    <div class="container">
        <h2>Mi Perfil</h2>

        <div style="max-width: 500px; background: #f5f5f5; padding: 20px; border-radius: 5px;">
            <p><strong>Nombre:</strong> <?php echo $usuario['nombre'] . ' ' . $usuario['apellidos']; ?></p>
            <p><strong>Email:</strong> <?php echo $usuario['email']; ?></p>
            <p><strong>Teléfono:</strong> <?php echo $usuario['telefono'] ?? 'No registrado'; ?></p>
            <p><strong>Tipo de Usuario:</strong> <?php echo ucfirst($usuario['tipo_usuario']); ?></p>
            <p><strong>Registrado:</strong> <?php echo date('d/m/Y', strtotime($usuario['fecha_registro'])); ?></p>
        </div>

        <br>
        <a href="/tienda_zapatillas/cliente/tienda.php" class="btn btn-secondary">Volver a Tienda</a>
    </div>
</body>
</html>

