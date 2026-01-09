<?php
session_start();
require_once($_SERVER['DOCUMENT_ROOT'] . '/tienda_zapatillas/php/config/funciones.php');
require_once($_SERVER['DOCUMENT_ROOT'] . '/tienda_zapatillas/php/config/conexion.php');

verificar_autenticacion();

$id_usuario = $_SESSION['id_usuario'];
$query = "SELECT * FROM pedidos WHERE id_usuario = ? ORDER BY fecha_pedido DESC";
$stmt = $conexion->prepare($query);
$stmt->bind_param('i', $id_usuario);
$stmt->execute();
$pedidos = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis Pedidos</title>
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
                <li><a href="/tienda_zapatillas/cliente/pedidos.php" class="active">Mis Pedidos</a></li>
                <li><a href="/tienda_zapatillas/logout.php">Cerrar Sesión</a></li>
            </ul>
        </div>
    </nav>

    <div class="container">
        <h2>Mis Pedidos</h2>

        <?php if (empty($pedidos)): ?>
            <p>No tienes pedidos aún</p>
        <?php else: ?>
            <table class="tabla-pedidos" style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="border-bottom: 2px solid #ddd;">
                        <th style="padding: 10px; text-align: left;">ID Pedido</th>
                        <th style="padding: 10px;">Fecha</th>
                        <th style="padding: 10px;">Total</th>
                        <th style="padding: 10px;">Estado</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($pedidos as $pedido): ?>
                    <tr style="border-bottom: 1px solid #eee;">
                        <td style="padding: 10px;">#<?php echo $pedido['id_pedido']; ?></td>
                        <td style="padding: 10px;"><?php echo date('d/m/Y', strtotime($pedido['fecha_pedido'])); ?></td>
                        <td style="padding: 10px;">$<?php echo number_format($pedido['total'], 2); ?></td>
                        <td style="padding: 10px;"><?php echo ucfirst($pedido['estado']); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>

        <br>
        <a href="/tienda_zapatillas/cliente/tienda.php" class="btn btn-secondary">Volver a Tienda</a>
    </div>
</body>
</html>
