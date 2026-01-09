<?php
session_start();
require_once($_SERVER['DOCUMENT_ROOT'] . '/tienda_zapatillas/php/config/conexion.php');
require_once($_SERVER['DOCUMENT_ROOT'] . '/tienda_zapatillas/php/config/funciones.php');

verificar_autenticacion();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_usuario = $_SESSION['id_usuario'];
    
    $query = "SELECT * FROM carrito WHERE id_usuario = ?";
    $stmt = $conexion->prepare($query);
    $stmt->bind_param('i', $id_usuario);
    $stmt->execute();
    $items = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    
    if (empty($items)) {
        $_SESSION['error'] = 'El carrito está vacío';
        header('Location: /tienda_zapatillas/cliente/carrito.php');
        exit();
    }
    
    $total = 0;
    foreach ($items as $item) {
        $total += $item['cantidad'] * $item['precio_unitario'];
    }
    
    $estado = 'pendiente';
    $query = "INSERT INTO pedidos (id_usuario, total, estado) VALUES (?, ?, ?)";
    $stmt = $conexion->prepare($query);
    $stmt->bind_param('ids', $id_usuario, $total, $estado);
    $stmt->execute();
    $id_pedido = $conexion->insert_id;
    
    foreach ($items as $item) {
        $subtotal = $item['cantidad'] * $item['precio_unitario'];
        $query = "INSERT INTO detalle_pedidos (id_pedido, id_producto, cantidad, precio_unitario, subtotal) 
                  VALUES (?, ?, ?, ?, ?)";
        $stmt = $conexion->prepare($query);
        $stmt->bind_param('iiidi', $id_pedido, $item['id_producto'], $item['cantidad'], $item['precio_unitario'], $subtotal);
        $stmt->execute();
    }
    
    $query = "DELETE FROM carrito WHERE id_usuario = ?";
    $stmt = $conexion->prepare($query);
    $stmt->bind_param('i', $id_usuario);
    $stmt->execute();
    
    $_SESSION['exito'] = 'Compra confirmada!';
}

header('Location: /tienda_zapatillas/cliente/pedidos.php');
exit();
?>
