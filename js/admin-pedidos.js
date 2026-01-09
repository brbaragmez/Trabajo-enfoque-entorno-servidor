
function cerrar_modal() {
    document.getElementById('modal-pedido').classList.remove('show');
}

async function ver_detalle(id_pedido) {
    try {
        const response = await fetch(`/tienda_zapatillas/php/procesar_admin.php?modulo=pedidos&accion=obtener_detalle&id=${id_pedido}`);
        const resultado = await response.json();
        
        if (resultado.exito) {
            let html = '<table style="width:100%; border-collapse: collapse;"><tr style="background-color: #ecf0f1;"><th style="padding: 0.5rem;">Producto</th><th style="padding: 0.5rem;">Cantidad</th><th style="padding: 0.5rem;">Precio</th><th style="padding: 0.5rem;">Subtotal</th></tr>';
            
            resultado.detalles.forEach(detalle => {
                html += `<tr style="border-bottom: 1px solid #ecf0f1;">
                    <td style="padding: 0.5rem;">${detalle.nombre}</td>
                    <td style="padding: 0.5rem;">${detalle.cantidad}</td>
                    <td style="padding: 0.5rem;">$${parseFloat(detalle.precio_unitario).toFixed(2)}</td>
                    <td style="padding: 0.5rem;">$${parseFloat(detalle.subtotal).toFixed(2)}</td>
                </tr>`;
            });
            html += '</table>';
            
            document.getElementById('detalle-contenido').innerHTML = html;
            document.getElementById('modal-pedido').classList.add('show');
        } else {
            alert('Error al cargar los detalles');
        }
    } catch (error) {
        console.error('Error:', error);
        alert('Error al cargar los detalles del pedido');
    }
}

async function cambiar_estado(id_pedido, estado) {
    try {
        const response = await fetch('/tienda_zapatillas/php/procesar_admin.php?modulo=pedidos&accion=cambiar_estado', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded'
            },
            body: `id_pedido=${id_pedido}&estado=${estado}`
        });
        
        const resultado = await response.json();
        
        if (resultado.exito) {
            alert(resultado.mensaje);
        } else {
            alert('Error: ' + resultado.error);
        }
    } catch (error) {
        console.error('Error:', error);
        alert('Error al cambiar el estado');
    }
}

window.onclick = function(event) {
    const modal = document.getElementById('modal-pedido');
    if (event.target == modal) {
        modal.classList.remove('show');
    }
}
