<?php
session_start();
require_once($_SERVER['DOCUMENT_ROOT'] . '/tienda_zapatillas/php/config/conexion.php');
require_once($_SERVER['DOCUMENT_ROOT'] . '/tienda_zapatillas/php/config/funciones.php');

verificar_autenticacion();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_carrito = $_POST['id_carrito'] ?? 0;
    
    $query = "DELETE FROM carrito WHERE id_carrito = ? AND id_usuario = ?";
    $stmt = $conexion->prepare($query);
    $stmt->bind_param('ii', $id_carrito, $_SESSION['id_usuario']);
    $stmt->execute();
}

header('Location: /tienda_zapatillas/cliente/carrito.php');
exit();
?>
