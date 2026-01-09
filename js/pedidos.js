// JS para los pedidos

async function ver_detalle(id_pedido) {
    try {
        const response = await fetch(`/tienda_zapatillas/php/procesar_compras.php?accion=obtener_detalles&id_pedido=${id_pedido}`);
        const resultado = await response.json();
        
        if (resultado.exito) {
            let html = '<table style="width:100%;"><tr><th>Producto</th><th>Cantidad</th><th>Precio</th><th>Subtotal</th></tr>';
            resultado.detalles.forEach(detalle => {
                html += `<tr>
                    <td>${detalle.nombre}</td>
                    <td>${detalle.cantidad}</td>
                    <td>$${parseFloat(detalle.precio_unitario).toFixed(2)}</td>
                    <td>$${parseFloat(detalle.subtotal).toFixed(2)}</td>
                </tr>`;
            });
            html += '</table>';
            alert('Detalles del pedido:\n' + html);
        } else {
            alert('Error al cargar los detalles');
        }
    } catch (error) {
        console.error('Error:', error);
        alert('Error al cargar los detalles del pedido');
    }
}
