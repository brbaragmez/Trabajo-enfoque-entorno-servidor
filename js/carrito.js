// JS para el carrito de compras

async function actualizar_total() {
    const items = document.querySelectorAll('.item-carrito');
    let total = 0;
    
    items.forEach(item => {
        const cantidad = parseInt(item.querySelector('.cantidad').value);
        const precio = parseFloat(item.querySelector('td:nth-child(2)').textContent.replace('$', ''));
        const subtotal = cantidad * precio;
        item.querySelector('.subtotal').textContent = '$' + subtotal.toFixed(2);
        total += subtotal;
    });
    
    document.getElementById('subtotal').textContent = '$' + total.toFixed(2);
    document.getElementById('total-final').textContent = '$' + total.toFixed(2);
}

// actualizar cantidad cuando cambia el input
document.addEventListener('change', async (e) => {
    if (e.target.classList.contains('cantidad')) {
        const item = e.target.closest('.item-carrito');
        const id_producto = item.dataset.id;
        const cantidad = parseInt(e.target.value);
        
        if (cantidad < 0) {
            e.target.value = 0;
            return;
        }
        
        try {
            const response = await fetch('/tienda_zapatillas/php/procesar_compras.php?accion=actualizar', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded'
                },
                body: `id_producto=${id_producto}&cantidad=${cantidad}`
            });
            
            const resultado = await response.json();
            
            if (resultado.exito) {
                actualizar_total();
            } else {
                alert('Error: ' + resultado.error);
            }
        } catch (error) {
            console.error('Error:', error);
            alert('Error al actualizar el carrito');
        }
    }
});

async function eliminar_carrito(id_producto) {
    if (!confirm('¿Desea eliminar este producto del carrito?')) {
        return;
    }
    
    try {
        const response = await fetch('/tienda_zapatillas/php/procesar_compras.php?accion=eliminar', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded'
            },
            body: `id_producto=${id_producto}`
        });
        
        const resultado = await response.json();
        
        if (resultado.exito) {
            location.reload();
        } else {
            alert('Error: ' + resultado.error);
        }
    } catch (error) {
        console.error('Error:', error);
        alert('Error al eliminar del carrito');
    }
}

async function confirmar_compra() {
    if (!confirm('¿Desea confirmar la compra?')) {
        return;
    }
    
    try {
        const response = await fetch('/tienda_zapatillas/php/procesar_compras.php?accion=confirmar', {
            method: 'POST'
        });
        
        const resultado = await response.json();
        
        if (resultado.exito) {
            alert(`Compra confirmada!\nNúmero de pedido: #${resultado.id_pedido}\nTotal: $${parseFloat(resultado.total).toFixed(2)}`);
            location.href = '/tienda_zapatillas/cliente/pedidos.php';
        } else {
            alert('Error: ' + resultado.error);
        }
    } catch (error) {
        console.error('Error:', error);
        alert('Error al confirmar la compra');
    }
}
