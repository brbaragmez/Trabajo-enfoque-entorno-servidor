<?php
require_once($_SERVER['DOCUMENT_ROOT'] . '/tienda_zapatillas/php/datos/DatosCarrito.php');
require_once($_SERVER['DOCUMENT_ROOT'] . '/tienda_zapatillas/php/datos/DatosPedidos.php');
require_once($_SERVER['DOCUMENT_ROOT'] . '/tienda_zapatillas/php/datos/DatosProductos.php');

class NegocioCompras {
    private $carrito;
    private $pedidos;
    private $productos;
    
    public function __construct($conexion) {
        $this->carrito = new DatosCarrito($conexion);
        $this->pedidos = new DatosPedidos($conexion);
        $this->productos = new DatosProductos($conexion);
    }
    
    public function agregar_carrito($id_usuario, $id_producto, $cantidad) {
        $id_usuario = (int)$id_usuario;
        $id_producto = (int)$id_producto;
        $cantidad = (int)$cantidad;
        
        if ($cantidad <= 0) {
            return ['error' => 'La cantidad debe ser mayor a 0'];
        }
        
        $producto = $this->productos->obtener_por_id($id_producto);
        
        if (!$producto) {
            return ['error' => 'Producto no encontrado'];
        }
        
        if (!$this->productos->verificar_stock($id_producto, $cantidad)) {
            return ['error' => 'Stock insuficiente'];
        }
        
        if ($this->carrito->agregar($id_usuario, $id_producto, $cantidad, $producto['precio'])) {
            return ['exito' => true, 'mensaje' => 'Producto agregado al carrito'];
        }
        
        return ['error' => 'Error al agregar al carrito'];
    }
    
    public function obtener_carrito($id_usuario) {
        return $this->carrito->obtener_carrito($id_usuario);
    }
    
    public function eliminar_carrito($id_usuario, $id_producto) {
        if ($this->carrito->eliminar($id_usuario, $id_producto)) {
            return ['exito' => true, 'mensaje' => 'Producto eliminado del carrito'];
        }
        
        return ['error' => 'Error al eliminar del carrito'];
    }

    public function actualizar_carrito($id_usuario, $id_producto, $cantidad) {
        $cantidad = (int)$cantidad;
        
        if ($cantidad < 0) {
            return ['error' => 'La cantidad no puede ser negativa'];
        }
        
        if ($cantidad > 0 && !$this->productos->verificar_stock($id_producto, $cantidad)) {
            return ['error' => 'Stock insuficiente'];
        }
        
        if ($this->carrito->actualizar_cantidad($id_usuario, $id_producto, $cantidad)) {
            return ['exito' => true];
        }
        
        return ['error' => 'Error al actualizar carrito'];
    }
    
    public function confirmar_compra($id_usuario) {
        $items = $this->carrito->obtener_carrito($id_usuario);
        
        if (empty($items)) {
            return ['error' => 'El carrito está vacío'];
        }
        
        $total = $this->carrito->calcular_total($id_usuario);
        
        $id_pedido = $this->pedidos->crear_pedido($id_usuario, $total);
        
        if (!$id_pedido) {
            return ['error' => 'Error al crear el pedido'];
        }
     
        foreach ($items as $item) {
            $this->pedidos->crear_detalle($id_pedido, $item['id_producto'], $item['cantidad'], $item['precio_unitario']);
            $this->productos->actualizar_stock($item['id_producto'], $item['cantidad']);
        }
        
        $this->carrito->vaciar_carrito($id_usuario);
        
        return ['exito' => true, 'id_pedido' => $id_pedido, 'total' => $total];
    }
    
    public function obtener_pedidos($id_usuario) {
        return $this->pedidos->obtener_pedidos_usuario($id_usuario);
    }
    
    public function obtener_detalle_pedido($id_pedido) {
        return $this->pedidos->obtener_detalle_pedido($id_pedido);
    }
}
?>
