<?php
session_start();
require_once($_SERVER['DOCUMENT_ROOT'] . '/tienda_zapatillas/php/config/funciones.php');
require_once($_SERVER['DOCUMENT_ROOT'] . '/tienda_zapatillas/php/config/conexion.php');

verificar_autenticacion();

$id_usuario = $_SESSION['id_usuario'];

$query = "SELECT c.*, p.nombre FROM carrito c 
          JOIN productos p ON c.id_producto = p.id_producto 
          WHERE c.id_usuario = ?";
$stmt = $conexion->prepare($query);
$stmt->bind_param('i', $id_usuario);
$stmt->execute();
$items = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

$total = 0;
foreach ($items as $item) {
    $total += $item['cantidad'] * $item['precio_unitario'];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carrito de Compras</title>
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
                <li><a href="/tienda_zapatillas/cliente/carrito.php" class="active">Carrito</a></li>
                <li><a href="/tienda_zapatillas/cliente/pedidos.php">Mis Pedidos</a></li>
                <li><a href="/tienda_zapatillas/logout.php">Cerrar Sesión</a></li>
            </ul>
        </div>
    </nav>

    <div class="container">
        <h2>Carrito de Compras</h2>

        <?php if (empty($items)): ?>
        <p>Tu carrito está vacío</p>
        <?php else: ?>
        <table class="tabla-carrito" style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="border-bottom: 2px solid #ddd;">
                    <th style="padding: 10px; text-align: left;">Producto</th>
                    <th style="padding: 10px;">Precio</th>
                    <th style="padding: 10px;">Cantidad</th>
                    <th style="padding: 10px;">Subtotal</th>
                    <th style="padding: 10px;">Acción</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $item): ?>
                <tr style="border-bottom: 1px solid #eee;">
                    <td style="padding: 10px;"><?php echo $item['nombre']; ?></td>
                    <td style="padding: 10px; text-align: center;">$<?php echo number_format($item['precio_unitario'], 2); ?></td>
                    <td style="padding: 10px; text-align: center;"><?php echo $item['cantidad']; ?></td>
                    <td style="padding: 10px; text-align: center;">$<?php echo number_format($item['cantidad'] * $item['precio_unitario'], 2); ?></td>
                    <td style="padding: 10px; text-align: center;">
                        <form method="POST" action="/tienda_zapatillas/php/eliminar_carrito.php" style="display: inline;">
                            <input type="hidden" name="id_carrito" value="<?php echo $item['id_carrito']; ?>">
                            <button type="submit" class="btn btn-danger">Eliminar</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div style="margin-top: 20px; text-align: right;">
            <h3>Total: $<?php echo number_format($total, 2); ?></h3>
            <form method="POST" action="/tienda_zapatillas/php/confirmar_compra.php" style="display: inline;">
                <button type="submit" class="btn btn-primary">Confirmar Compra</button>
            </form>
            <a href="/tienda_zapatillas/cliente/tienda.php" class="btn btn-secondary">Seguir Comprando</a>
        </div>
        <?php endif; ?>
    </div>
</body>
</html>
