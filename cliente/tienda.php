<?php
session_start();
require_once($_SERVER['DOCUMENT_ROOT'] . '/tienda_zapatillas/php/config/funciones.php');
require_once($_SERVER['DOCUMENT_ROOT'] . '/tienda_zapatillas/php/config/conexion.php');

verificar_autenticacion();

$query = "SELECT * FROM productos WHERE estado = 'disponible'";
$resultado = $conexion->query($query);
$productos = $resultado->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tienda de Zapatillas</title>
    <link rel="stylesheet" href="/tienda_zapatillas/css/estilos.css">
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <div class="navbar-brand">
                <h1>Tienda de Zapatillas</h1>
            </div>
            <ul class="navbar-menu">
                <li><a href="/tienda_zapatillas/cliente/tienda.php" class="active">Tienda</a></li>
                <li><a href="/tienda_zapatillas/cliente/carrito.php">Carrito</a></li>
                <li><a href="/tienda_zapatillas/cliente/pedidos.php">Mis Pedidos</a></li>
                <li><a href="/tienda_zapatillas/logout.php">Cerrar Sesión</a></li>
            </ul>
        </div>
    </nav>

    <div class="container">
        <div class="tienda-header">
            <h2>Catálogo de Zapatillas</h2>
        </div>

        <div class="productos-grid">
            <?php foreach ($productos as $producto): ?>
            <div class="producto-card">
                <div class="producto-info">
                    <h3><?php echo $producto['nombre']; ?></h3>
                    <p class="marca"><?php echo $producto['marca']; ?></p>
                    <p>Talla: <?php echo $producto['talla']; ?> | Color: <?php echo $producto['color']; ?></p>
                    <span class="precio">$<?php echo number_format($producto['precio'], 2); ?></span>
                    <form method="POST" action="/tienda_zapatillas/php/procesar_compras.php" style="margin-top: 10px;">
                        <input type="hidden" name="id_producto" value="<?php echo $producto['id_producto']; ?>">
                        <input type="number" name="cantidad" value="1" min="1" max="<?php echo $producto['stock']; ?>" style="width: 50px;">
                        <button type="submit" name="accion" value="agregar_carrito" class="btn btn-primary">Agregar</button>
                    </form>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</body>
</html>
