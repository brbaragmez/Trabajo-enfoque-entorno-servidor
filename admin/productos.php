<?php
session_start();
require_once($_SERVER['DOCUMENT_ROOT'] . '/tienda_zapatillas/php/config/funciones.php');
require_once($_SERVER['DOCUMENT_ROOT'] . '/tienda_zapatillas/php/config/conexion.php');

verificar_admin();

$query = "SELECT * FROM productos ORDER BY id_producto DESC";
$resultado = $conexion->query($query);
$productos = $resultado->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestionar Productos</title>
    <link rel="stylesheet" href="/tienda_zapatillas/css/estilos.css">
</head>
<body>
    <nav class="navbar admin-navbar">
        <div class="container">
            <div class="navbar-brand">
                <h1>Panel Administrador</h1>
            </div>
            <ul class="navbar-menu">
                <li><a href="/tienda_zapatillas/admin/dashboard.php">Dashboard</a></li>
                <li><a href="/tienda_zapatillas/admin/productos.php" class="active">Productos</a></li>
                <li><a href="/tienda_zapatillas/admin/usuarios.php">Usuarios</a></li>
                <li><a href="/tienda_zapatillas/admin/pedidos.php">Pedidos</a></li>
                <li><a href="/tienda_zapatillas/logout.php">Cerrar Sesión</a></li>
            </ul>
        </div>
    </nav>

    <div class="container">
        <h2>Gestionar Productos</h2>
        
        <form method="POST" action="/tienda_zapatillas/php/procesar_admin.php" style="margin-bottom: 20px;">
            <input type="hidden" name="accion" value="crear_producto">
            <div style="display: grid; grid-template-columns: 1fr 1fr 1fr 1fr; gap: 10px;">
                <input type="text" name="nombre" placeholder="Nombre" required>
                <input type="text" name="marca" placeholder="Marca" required>
                <input type="number" name="precio" placeholder="Precio" step="0.01" required>
                <input type="number" name="stock" placeholder="Stock" required>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 10px; margin-top: 10px;">
                <input type="text" name="talla" placeholder="Talla" required>
                <input type="text" name="color" placeholder="Color" required>
                <button type="submit" class="btn btn-primary">Crear Producto</button>
            </div>
        </form>

        <table class="tabla-admin" style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="border-bottom: 2px solid #ddd;">
                    <th style="padding: 10px; text-align: left;">Nombre</th>
                    <th style="padding: 10px;">Marca</th>
                    <th style="padding: 10px;">Precio</th>
                    <th style="padding: 10px;">Stock</th>
                    <th style="padding: 10px;">Estado</th>
                    <th style="padding: 10px;">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($productos as $producto): ?>
                <tr style="border-bottom: 1px solid #eee;">
                    <td style="padding: 10px;"><?php echo $producto['nombre']; ?></td>
                    <td style="padding: 10px;"><?php echo $producto['marca']; ?></td>
                    <td style="padding: 10px;">$<?php echo number_format($producto['precio'], 2); ?></td>
                    <td style="padding: 10px;"><?php echo $producto['stock']; ?></td>
                    <td style="padding: 10px;"><?php echo $producto['estado']; ?></td>
                    <td style="padding: 10px;">
                        <form method="POST" action="/tienda_zapatillas/php/procesar_admin.php" style="display: inline;">
                            <input type="hidden" name="accion" value="eliminar_producto">
                            <input type="hidden" name="id_producto" value="<?php echo $producto['id_producto']; ?>">
                            <button type="submit" class="btn btn-danger" onclick="return confirm('¿Eliminar?')">Eliminar</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
