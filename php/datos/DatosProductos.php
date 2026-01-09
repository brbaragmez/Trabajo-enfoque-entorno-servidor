<?php

require_once($_SERVER['DOCUMENT_ROOT'] . '/tienda_zapatillas/php/config/conexion.php');

class DatosProductos {
    private $conexion;
    
    public function __construct($conexion) {
        $this->conexion = $conexion;
    }
    
    public function obtener_por_id($id_producto) {
        $id_producto = (int)$id_producto;
        $query = "SELECT * FROM productos WHERE id_producto = $id_producto";
        $resultado = mysqli_query($this->conexion, $query);
        
        if ($resultado && mysqli_num_rows($resultado) > 0) {
            return mysqli_fetch_assoc($resultado);
        }
        return null;
    }
    
    public function obtener_todos() {
        $query = "SELECT * FROM productos WHERE estado = 'disponible'";
        $resultado = mysqli_query($this->conexion, $query);
        
        if ($resultado) {
            return mysqli_fetch_all($resultado, MYSQLI_ASSOC);
        }
        return [];
    }
    
    public function obtener_todos_admin() {
        $query = "SELECT * FROM productos";
        $resultado = mysqli_query($this->conexion, $query);
        
        if ($resultado) {
            return mysqli_fetch_all($resultado, MYSQLI_ASSOC);
        }
        return [];
    }
    
    public function crear_producto($nombre, $descripcion, $marca, $modelo, $precio, $talla, $color, $stock) {
        $nombre = mysqli_real_escape_string($this->conexion, $nombre);
        $descripcion = mysqli_real_escape_string($this->conexion, $descripcion);
        $marca = mysqli_real_escape_string($this->conexion, $marca);
        $modelo = mysqli_real_escape_string($this->conexion, $modelo);
        $precio = (float)$precio;
        $talla = mysqli_real_escape_string($this->conexion, $talla);
        $color = mysqli_real_escape_string($this->conexion, $color);
        $stock = (int)$stock;
        
        $query = "INSERT INTO productos (nombre, descripcion, marca, modelo, precio, talla, color, stock) 
                  VALUES ('$nombre', '$descripcion', '$marca', '$modelo', $precio, '$talla', '$color', $stock)";
        
        return mysqli_query($this->conexion, $query);
    }
    
    public function modificar_producto($id_producto, $nombre, $descripcion, $marca, $modelo, $precio, $talla, $color, $stock, $estado) {
        $id_producto = (int)$id_producto;
        $nombre = mysqli_real_escape_string($this->conexion, $nombre);
        $descripcion = mysqli_real_escape_string($this->conexion, $descripcion);
        $marca = mysqli_real_escape_string($this->conexion, $marca);
        $modelo = mysqli_real_escape_string($this->conexion, $modelo);
        $precio = (float)$precio;
        $talla = mysqli_real_escape_string($this->conexion, $talla);
        $color = mysqli_real_escape_string($this->conexion, $color);
        $stock = (int)$stock;
        $estado = mysqli_real_escape_string($this->conexion, $estado);
        
        $query = "UPDATE productos SET nombre='$nombre', descripcion='$descripcion', marca='$marca', modelo='$modelo', 
                  precio=$precio, talla='$talla', color='$color', stock=$stock, estado='$estado' 
                  WHERE id_producto = $id_producto";
        
        return mysqli_query($this->conexion, $query);
    }
    
    public function eliminar_producto($id_producto) {
        $id_producto = (int)$id_producto;
        $query = "DELETE FROM productos WHERE id_producto = $id_producto";
        return mysqli_query($this->conexion, $query);
    }
    
    public function verificar_stock($id_producto, $cantidad) {
        $id_producto = (int)$id_producto;
        $cantidad = (int)$cantidad;
        $query = "SELECT stock FROM productos WHERE id_producto = $id_producto";
        $resultado = mysqli_query($this->conexion, $query);
        
        if ($resultado && mysqli_num_rows($resultado) > 0) {
            $fila = mysqli_fetch_assoc($resultado);
            return $fila['stock'] >= $cantidad;
        }
        return false;
    }
    
    public function actualizar_stock($id_producto, $cantidad) {
        $id_producto = (int)$id_producto;
        $cantidad = (int)$cantidad;
        $query = "UPDATE productos SET stock = stock - $cantidad WHERE id_producto = $id_producto";
        return mysqli_query($this->conexion, $query);
    }
}
?>
