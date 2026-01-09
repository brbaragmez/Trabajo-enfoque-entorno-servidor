// JS pantalla de productos del administrador

function mostrar_modal_crear() {
    document.getElementById('producto-form').reset();
    document.getElementById('modal-titulo').textContent = 'Crear Producto';
    document.getElementById('estado-grupo').style.display = 'none';
    document.getElementById('modal-producto').classList.add('show');
}

function cerrar_modal() {
    document.getElementById('modal-producto').classList.remove('show');
}

function editar_producto(id_producto) {
    // obtengo los datos del producto
    fetch(`/tienda_zapatillas/php/procesar_admin.php?modulo=productos&accion=obtener&id=${id_producto}`)
        .then(response => response.json())
        .then(resultado => {
            if (resultado.exito) {
                const producto = resultado.producto;
                document.getElementById('nombre').value = producto.nombre;
                document.getElementById('marca').value = producto.marca;
                document.getElementById('modelo').value = producto.modelo;
                document.getElementById('color').value = producto.color;
                document.getElementById('talla').value = producto.talla;
                document.getElementById('precio').value = producto.precio;
                document.getElementById('stock').value = producto.stock;
                document.getElementById('descripcion').value = producto.descripcion;
                document.getElementById('estado').value = producto.estado;
                
                document.getElementById('modal-titulo').textContent = 'Editar Producto';
                document.getElementById('estado-grupo').style.display = 'block';
                document.getElementById('modal-producto').classList.add('show');
                
                // cuandoi guarde, usar la función con id_producto
                document.getElementById('producto-form').onsubmit = (e) => guardar_producto(e, id_producto);
            }
        })
        .catch(error => console.error('Error:', error));
}

async function guardar_producto(e, id_producto = null) {
    e.preventDefault();
    
    const nombre = document.getElementById('nombre').value;
    const marca = document.getElementById('marca').value;
    const modelo = document.getElementById('modelo').value;
    const color = document.getElementById('color').value;
    const talla = document.getElementById('talla').value;
    const precio = document.getElementById('precio').value;
    const stock = document.getElementById('stock').value;
    const descripcion = document.getElementById('descripcion').value;
    const estado = document.getElementById('estado').value || 'disponible';
    
    const accion = id_producto ? 'actualizar' : 'crear';
    let body = `nombre=${encodeURIComponent(nombre)}&marca=${encodeURIComponent(marca)}&modelo=${encodeURIComponent(modelo)}&color=${encodeURIComponent(color)}&talla=${encodeURIComponent(talla)}&precio=${precio}&stock=${stock}&descripcion=${encodeURIComponent(descripcion)}&estado=${estado}`;
    
    if (id_producto) {
        body += `&id_producto=${id_producto}`;
    }
    
    try {
        const response = await fetch(`/tienda_zapatillas/php/procesar_admin.php?modulo=productos&accion=${accion}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded'
            },
            body: body
        });
        
        const resultado = await response.json();
        
        if (resultado.exito) {
            alert(resultado.mensaje);
            location.reload();
        } else {
            alert('Error: ' + resultado.error);
        }
    } catch (error) {
        console.error('Error:', error);
        alert('Error al guardar el producto');
    }
}

async function eliminar_producto(id_producto) {
    if (!confirm('¿Desea eliminar este producto?')) {
        return;
    }
    
    try {
        const response = await fetch('/tienda_zapatillas/php/procesar_admin.php?modulo=productos&accion=eliminar', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded'
            },
            body: `id_producto=${id_producto}`
        });
        
        const resultado = await response.json();
        
        if (resultado.exito) {
            alert(resultado.mensaje);
            location.reload();
        } else {
            alert('Error: ' + resultado.error);
        }
    } catch (error) {
        console.error('Error:', error);
        alert('Error al eliminar el producto');
    }
}

// cerrar la modal al hacer clic fuera
window.onclick = function(event) {
    const modal = document.getElementById('modal-producto');
    if (event.target == modal) {
        modal.classList.remove('show');
    }
}
