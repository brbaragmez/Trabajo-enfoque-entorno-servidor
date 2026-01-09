// JS para la pantalla de la tienda

async function agregar_carrito(id_producto) {
    const input = event.target.closest('.producto-footer').querySelector('.cantidad-input');
    const cantidad = parseInt(input.value);
    
    if (cantidad <= 0) {
        alert('La cantidad debe ser mayor a 0');
        return;
    }
    
    try {
        const response = await fetch('/tienda_zapatillas/php/procesar_compras.php?accion=agregar', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded'
            },
            body: `id_producto=${id_producto}&cantidad=${cantidad}`
        });
        
        const resultado = await response.json();
        
        if (resultado.exito) {
            alert(resultado.mensaje);
            input.value = 1;
        } else {
            alert('Error: ' + resultado.error);
        }
    } catch (error) {
        console.error('Error:', error);
        alert('Error al agregar al carrito');
    }
}
