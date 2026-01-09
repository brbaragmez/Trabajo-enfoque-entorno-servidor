<?php
session_start();
require_once($_SERVER['DOCUMENT_ROOT'] . '/tienda_zapatillas/php/config/conexion.php');
require_once($_SERVER['DOCUMENT_ROOT'] . '/tienda_zapatillas/php/config/funciones.php');

verificar_autenticacion();

$id_usuario = $_SESSION['id_usuario'];
$accion = $_POST['accion'] ?? '';

if ($accion === 'agregar_carrito') {
    $id_producto = $_POST['id_producto'] ?? 0;
    $cantidad = $_POST['cantidad'] ?? 1;
    
    // Verificar que el producto existe
    $query = "SELECT id_producto FROM productos WHERE id_producto = ?";
    $stmt = $conexion->prepare($query);
    $stmt->bind_param('i', $id_producto);
    $stmt->execute();
    
    if ($stmt->get_result()->num_rows > 0) {
        // Agregar al carrito
        $query = "INSERT INTO carrito (id_usuario, id_producto, cantidad, precio_unitario) 
                  SELECT ?, ?, ?, precio FROM productos WHERE id_producto = ?";
        $stmt = $conexion->prepare($query);
        $stmt->bind_param('iiii', $id_usuario, $id_producto, $cantidad, $id_producto);
        $stmt->execute();
    }
    
    header('Location: /tienda_zapatillas/cliente/carrito.php');
    exit();
}
?>
