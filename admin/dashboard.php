<?php
session_start();
require_once($_SERVER['DOCUMENT_ROOT'] . '/tienda_zapatillas/php/config/funciones.php');
verificar_admin();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Administrador - Tienda de Zapatillas</title>
    <link rel="stylesheet" href="/tienda_zapatillas/css/estilos.css">
</head>
<body>
    <nav class="navbar admin-navbar">
        <div class="container">
            <div class="navbar-brand">
                <h1>Panel Administrador</h1>
            </div>
            <ul class="navbar-menu">
                <li><a href="/tienda_zapatillas/admin/dashboard.php" class="active">Dashboard</a></li>
                <li><a href="/tienda_zapatillas/admin/productos.php">Productos</a></li>
                <li><a href="/tienda_zapatillas/admin/usuarios.php">Usuarios</a></li>
                <li><a href="/tienda_zapatillas/admin/pedidos.php">Pedidos</a></li>
                <li><a href="/tienda_zapatillas/logout.php">Cerrar Sesión</a></li>
            </ul>
        </div>
    </nav>

    <div class="container">
        <div class="admin-dashboard">
            <h2>Bienvenido, <?php echo htmlspecialchars($_SESSION['nombre']); ?></h2>
            
            <div class="dashboard-cards">
                <div class="card">
                    <h3>Productos</h3>
                    <p>Gestionar catálogo</p>
                    <a href="/tienda_zapatillas/admin/productos.php" class="btn btn-primary">Ir a Productos</a>
                </div>
                
                <div class="card">
                    <h3>Usuarios</h3>
                    <p>Gestionar clientes</p>
                    <a href="/tienda_zapatillas/admin/usuarios.php" class="btn btn-primary">Ir a Usuarios</a>
                </div>
                
                <div class="card">
                    <h3>Pedidos</h3>
                    <p>Ver y gestionar pedidos</p>
                    <a href="/tienda_zapatillas/admin/pedidos.php" class="btn btn-primary">Ir a Pedidos</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
