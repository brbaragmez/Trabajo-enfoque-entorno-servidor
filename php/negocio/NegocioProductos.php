<?php

require_once($_SERVER['DOCUMENT_ROOT'] . '/tienda_zapatillas/php/datos/DatosProductos.php');

class NegocioProductos {
    private $datos;
    
    public function __construct($conexion) {
        $this->datos = new DatosProductos($conexion);
    }
    
    public function obtener_productos() {
        return $this->datos->obtener_todos();
    }
    
    public function obtener_productos_admin() {
        return $this->datos->obtener_todos_admin();
    }
    
    public function obtener_producto($id_producto) {
        return $this->datos->obtener_por_id($id_producto);
    }
    
    private function validar_producto($nombre, $precio, $stock) {
        $errores = [];
        
        if (empty($nombre)) {
            $errores[] = 'El nombre del producto es requerido';
        }
        
        if (empty($precio) || !is_numeric($precio) || $precio <= 0) {
            $errores[] = 'El precio debe ser un número positivo';
        }
        
        if (!is_numeric($stock) || $stock < 0) {
            $errores[] = 'El stock debe ser un número no negativo';
        }
        
        return $errores;
    }
    
    public function crear_producto($nombre, $descripcion, $marca, $modelo, $precio, $talla, $color, $stock) {
        $errores = $this->validar_producto($nombre, $precio, $stock);
        
        if (!empty($errores)) {
            return ['error' => implode('<br>', $errores)];
        }
        
        if ($this->datos->crear_producto($nombre, $descripcion, $marca, $modelo, $precio, $talla, $color, $stock)) {
            return ['exito' => true, 'mensaje' => 'Producto creado correctamente'];
        }
        
        return ['error' => 'Error al crear el producto'];
    }
    
    public function modificar_producto($id_producto, $nombre, $descripcion, $marca, $modelo, $precio, $talla, $color, $stock, $estado) {
        $errores = $this->validar_producto($nombre, $precio, $stock);
        
        if (!empty($errores)) {
            return ['error' => implode('<br>', $errores)];
        }
        
        if ($this->datos->modificar_producto($id_producto, $nombre, $descripcion, $marca, $modelo, $precio, $talla, $color, $stock, $estado)) {
            return ['exito' => true, 'mensaje' => 'Producto actualizado correctamente'];
        }
        
        return ['error' => 'Error al actualizar el producto'];
    }
    
    public function eliminar_producto($id_producto) {
        if ($this->datos->eliminar_producto($id_producto)) {
            return ['exito' => true, 'mensaje' => 'Producto eliminado correctamente'];
        }
        
        return ['error' => 'Error al eliminar el producto'];
    }
}
?>
