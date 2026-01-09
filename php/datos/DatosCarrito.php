<?php
// Clase para acceso a datos de Carrito
require_once($_SERVER['DOCUMENT_ROOT'] . '/tienda_zapatillas/php/config/conexion.php');

class DatosCarrito {
    private $conexion;
    
    public function __construct($conexion) {
        $this->conexion = $conexion;
    }
    
    public function agregar($id_usuario, $id_producto, $cantidad, $precio_unitario) {
        $id_usuario = (int)$id_usuario;
        $id_producto = (int)$id_producto;
        $cantidad = (int)$cantidad;
        $precio_unitario = (float)$precio_unitario;
        
        $query = "SELECT * FROM carrito WHERE id_usuario = $id_usuario AND id_producto = $id_producto";
        $resultado = mysqli_query($this->conexion, $query);
        
        if (mysqli_num_rows($resultado) > 0) {
            $fila = mysqli_fetch_assoc($resultado);
            $nueva_cantidad = $fila['cantidad'] + $cantidad;
            $query = "UPDATE carrito SET cantidad = $nueva_cantidad WHERE id_usuario = $id_usuario AND id_producto = $id_producto";
        } else {
            $query = "INSERT INTO carrito (id_usuario, id_producto, cantidad, precio_unitario) 
                      VALUES ($id_usuario, $id_producto, $cantidad, $precio_unitario)";
        }
        
        return mysqli_query($this->conexion, $query);
    }
    
    public function obtener_carrito($id_usuario) {
        $id_usuario = (int)$id_usuario;
        $query = "SELECT c.*, p.nombre, p.marca, p.modelo FROM carrito c 
                  JOIN productos p ON c.id_producto = p.id_producto 
                  WHERE c.id_usuario = $id_usuario";
        $resultado = mysqli_query($this->conexion, $query);
        
        if ($resultado) {
            return mysqli_fetch_all($resultado, MYSQLI_ASSOC);
        }
        return [];
    }
    
    public function eliminar($id_usuario, $id_producto) {
        $id_usuario = (int)$id_usuario;
        $id_producto = (int)$id_producto;
        $query = "DELETE FROM carrito WHERE id_usuario = $id_usuario AND id_producto = $id_producto";
        return mysqli_query($this->conexion, $query);
    }
    
    public function vaciar_carrito($id_usuario) {
        $id_usuario = (int)$id_usuario;
        $query = "DELETE FROM carrito WHERE id_usuario = $id_usuario";
        return mysqli_query($this->conexion, $query);
    }
    
    public function actualizar_cantidad($id_usuario, $id_producto, $cantidad) {
        $id_usuario = (int)$id_usuario;
        $id_producto = (int)$id_producto;
        $cantidad = (int)$cantidad;
        
        if ($cantidad <= 0) {
            return $this->eliminar($id_usuario, $id_producto);
        }
        
        $query = "UPDATE carrito SET cantidad = $cantidad WHERE id_usuario = $id_usuario AND id_producto = $id_producto";
        return mysqli_query($this->conexion, $query);
    }
    
    public function calcular_total($id_usuario) {
        $id_usuario = (int)$id_usuario;
        $query = "SELECT SUM(cantidad * precio_unitario) as total FROM carrito WHERE id_usuario = $id_usuario";
        $resultado = mysqli_query($this->conexion, $query);
        
        if ($resultado) {
            $fila = mysqli_fetch_assoc($resultado);
            return $fila['total'] ?? 0;
        }
        return 0;
    }
}
?>
