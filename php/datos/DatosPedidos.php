<?php

require_once($_SERVER['DOCUMENT_ROOT'] . '/tienda_zapatillas/php/config/conexion.php');

class DatosPedidos {
    private $conexion;
    
    public function __construct($conexion) {
        $this->conexion = $conexion;
    }
    
   
    public function crear_pedido($id_usuario, $total) {
        $id_usuario = (int)$id_usuario;
        $total = (float)$total;
        
        $query = "INSERT INTO pedidos (id_usuario, total) VALUES ($id_usuario, $total)";
        
        if (mysqli_query($this->conexion, $query)) {
            return mysqli_insert_id($this->conexion);
        }
        return false;
    }
    
    public function crear_detalle($id_pedido, $id_producto, $cantidad, $precio_unitario) {
        $id_pedido = (int)$id_pedido;
        $id_producto = (int)$id_producto;
        $cantidad = (int)$cantidad;
        $precio_unitario = (float)$precio_unitario;
        $subtotal = $cantidad * $precio_unitario;
        
        $query = "INSERT INTO detalle_pedidos (id_pedido, id_producto, cantidad, precio_unitario, subtotal) 
                  VALUES ($id_pedido, $id_producto, $cantidad, $precio_unitario, $subtotal)";
        
        return mysqli_query($this->conexion, $query);
    }
    
    public function obtener_pedidos_usuario($id_usuario) {
        $id_usuario = (int)$id_usuario;
        $query = "SELECT * FROM pedidos WHERE id_usuario = $id_usuario ORDER BY fecha_pedido DESC";
        $resultado = mysqli_query($this->conexion, $query);
        
        if ($resultado) {
            return mysqli_fetch_all($resultado, MYSQLI_ASSOC);
        }
        return [];
    }
    
    public function obtener_detalle_pedido($id_pedido) {
        $id_pedido = (int)$id_pedido;
        $query = "SELECT dp.*, p.nombre, p.marca FROM detalle_pedidos dp 
                  JOIN productos p ON dp.id_producto = p.id_producto 
                  WHERE dp.id_pedido = $id_pedido";
        $resultado = mysqli_query($this->conexion, $query);
        
        if ($resultado) {
            return mysqli_fetch_all($resultado, MYSQLI_ASSOC);
        }
        return [];
    }
    
    public function obtener_todos_pedidos() {
        $query = "SELECT p.*, u.nombre, u.apellidos FROM pedidos p 
                  JOIN usuarios u ON p.id_usuario = u.id_usuario 
                  ORDER BY p.fecha_pedido DESC";
        $resultado = mysqli_query($this->conexion, $query);
        
        if ($resultado) {
            return mysqli_fetch_all($resultado, MYSQLI_ASSOC);
        }
        return [];
    }
    
    public function cambiar_estado($id_pedido, $estado) {
        $id_pedido = (int)$id_pedido;
        $estado = mysqli_real_escape_string($this->conexion, $estado);
        $query = "UPDATE pedidos SET estado = '$estado' WHERE id_pedido = $id_pedido";
        return mysqli_query($this->conexion, $query);
    }
}
?>
