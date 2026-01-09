<?php
session_start();
require_once($_SERVER['DOCUMENT_ROOT'] . '/tienda_zapatillas/php/config/funciones.php');
require_once($_SERVER['DOCUMENT_ROOT'] . '/tienda_zapatillas/php/config/conexion.php');

verificar_admin();

$query = "SELECT p.*, u.nombre, u.apellidos 
          FROM pedidos p 
          JOIN usuarios u ON p.id_usuario = u.id_usuario 
          ORDER BY p.fecha_pedido DESC";
$resultado = $conexion->query($query);
$pedidos = $resultado->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestionar Pedidos</title>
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
                <li><a href="/tienda_zapatillas/admin/productos.php">Productos</a></li>
                <li><a href="/tienda_zapatillas/admin/usuarios.php">Usuarios</a></li>
                <li><a href="/tienda_zapatillas/admin/pedidos.php" class="active">Pedidos</a></li>
                <li><a href="/tienda_zapatillas/logout.php">Cerrar Sesión</a></li>
            </ul>
        </div>
    </nav>

    <div class="container">
        <h2>Gestionar Pedidos</h2>

        <table class="tabla-admin" style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="border-bottom: 2px solid #ddd;">
                    <th style="padding: 10px; text-align: left;">ID Pedido</th>
                    <th style="padding: 10px;">Cliente</th>
                    <th style="padding: 10px;">Fecha</th>
                    <th style="padding: 10px;">Total</th>
                    <th style="padding: 10px;">Estado</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($pedidos as $pedido): ?>
                <tr style="border-bottom: 1px solid #eee;">
                    <td style="padding: 10px;">#<?php echo $pedido['id_pedido']; ?></td>
                    <td style="padding: 10px;"><?php echo $pedido['nombre'] . ' ' . $pedido['apellidos']; ?></td>
                    <td style="padding: 10px;"><?php echo date('d/m/Y', strtotime($pedido['fecha_pedido'])); ?></td>
                    <td style="padding: 10px;">$<?php echo number_format($pedido['total'], 2); ?></td>
                    <td style="padding: 10px;">
                        <form method="POST" action="/tienda_zapatillas/php/procesar_admin.php" style="display: inline;">
                            <input type="hidden" name="accion" value="cambiar_estado_pedido">
                            <input type="hidden" name="id_pedido" value="<?php echo $pedido['id_pedido']; ?>">
                            <select name="estado" onchange="this.form.submit()">
                                <option value="pendiente" <?php if ($pedido['estado'] === 'pendiente') echo 'selected'; ?>>Pendiente</option>
                                <option value="confirmado" <?php if ($pedido['estado'] === 'confirmado') echo 'selected'; ?>>Confirmado</option>
                                <option value="enviado" <?php if ($pedido['estado'] === 'enviado') echo 'selected'; ?>>Enviado</option>
                                <option value="entregado" <?php if ($pedido['estado'] === 'entregado') echo 'selected'; ?>>Entregado</option>
                            </select>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
