<?php
session_start();
require_once($_SERVER['DOCUMENT_ROOT'] . '/tienda_zapatillas/php/config/conexion.php');
require_once($_SERVER['DOCUMENT_ROOT'] . '/tienda_zapatillas/php/config/funciones.php');

verificar_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die('No autorizado');
}

$accion = $_POST['accion'] ?? '';

if ($accion === 'crear_producto') {
    $nombre = $_POST['nombre'] ?? '';
    $marca = $_POST['marca'] ?? '';
    $precio = $_POST['precio'] ?? 0;
    $stock = $_POST['stock'] ?? 0;
    $talla = $_POST['talla'] ?? '';
    $color = $_POST['color'] ?? '';
    
    $query = "INSERT INTO productos (nombre, marca, precio, talla, color, stock, estado) 
              VALUES (?, ?, ?, ?, ?, ?, 'disponible')";
    $stmt = $conexion->prepare($query);
    $stmt->bind_param('ssdssi', $nombre, $marca, $precio, $talla, $color, $stock);
    $stmt->execute();
    
    header('Location: /tienda_zapatillas/admin/productos.php');
    exit();
}

if ($accion === 'eliminar_producto') {
    $id_producto = $_POST['id_producto'] ?? 0;
    
    $query = "DELETE FROM productos WHERE id_producto = ?";
    $stmt = $conexion->prepare($query);
    $stmt->bind_param('i', $id_producto);
    $stmt->execute();
    
    header('Location: /tienda_zapatillas/admin/productos.php');
    exit();
}

if ($accion === 'cambiar_estado_usuario') {
    $id_usuario = $_POST['id_usuario'] ?? 0;
    $estado = $_POST['estado'] ?? 'activo';
    
    $query = "UPDATE usuarios SET estado = ? WHERE id_usuario = ?";
    $stmt = $conexion->prepare($query);
    $stmt->bind_param('si', $estado, $id_usuario);
    $stmt->execute();
    
    header('Location: /tienda_zapatillas/admin/usuarios.php');
    exit();
}

if ($accion === 'cambiar_estado_pedido') {
    $id_pedido = $_POST['id_pedido'] ?? 0;
    $estado = $_POST['estado'] ?? 'pendiente';
    
    $query = "UPDATE pedidos SET estado = ? WHERE id_pedido = ?";
    $stmt = $conexion->prepare($query);
    $stmt->bind_param('si', $estado, $id_pedido);
    $stmt->execute();
    
    header('Location: /tienda_zapatillas/admin/pedidos.php');
    exit();
}

header('Location: /tienda_zapatillas/admin/dashboard.php');
exit();
?>
