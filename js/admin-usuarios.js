// JS pantalla de usuarios del administrador

function mostrar_modal_crear() {
    document.getElementById('usuario-form').reset();
    document.getElementById('modal-titulo').textContent = 'Crear Usuario';
    document.getElementById('contrasena').required = true;
    document.getElementById('modal-usuario').classList.add('show');
}

function cerrar_modal() {
    document.getElementById('modal-usuario').classList.remove('show');
}

function editar_usuario(id_usuario) {
    fetch(`/tienda_zapatillas/php/procesar_admin.php?modulo=usuarios&accion=obtener&id=${id_usuario}`)
        .then(response => response.json())
        .then(resultado => {
            if (resultado.exito) {
                const usuario = resultado.usuario;
                document.getElementById('nombre').value = usuario.nombre;
                document.getElementById('apellidos').value = usuario.apellidos;
                document.getElementById('email').value = usuario.email;
                document.getElementById('telefono').value = usuario.telefono || '';
                
                document.getElementById('modal-titulo').textContent = 'Editar Usuario';
                document.getElementById('contrasena').required = false;
                document.getElementById('modal-usuario').classList.add('show');
                
                document.getElementById('usuario-form').onsubmit = (e) => guardar_usuario(e, id_usuario);
            }
        })
        .catch(error => console.error('Error:', error));
}

async function guardar_usuario(e, id_usuario = null) {
    e.preventDefault();
    
    const nombre = document.getElementById('nombre').value;
    const apellidos = document.getElementById('apellidos').value;
    const email = document.getElementById('email').value;
    const telefono = document.getElementById('telefono').value;
    const contrasena = document.getElementById('contrasena').value;
    
    const accion = id_usuario ? 'actualizar' : 'crear';
    let body = `nombre=${encodeURIComponent(nombre)}&apellidos=${encodeURIComponent(apellidos)}&email=${encodeURIComponent(email)}&telefono=${encodeURIComponent(telefono)}`;
    
    if (contrasena) {
        body += `&contrasena=${encodeURIComponent(contrasena)}`;
    }
    
    if (id_usuario) {
        body += `&id_usuario=${id_usuario}`;
    }
    
    try {
        const response = await fetch(`/tienda_zapatillas/php/procesar_admin.php?modulo=usuarios&accion=${accion}`, {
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
        alert('Error al guardar el usuario');
    }
}

async function eliminar_usuario(id_usuario) {
    if (!confirm('¿Desea eliminar este usuario?')) {
        return;
    }
    
    try {
        const response = await fetch('/tienda_zapatillas/php/procesar_admin.php?modulo=usuarios&accion=eliminar', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded'
            },
            body: `id_usuario=${id_usuario}`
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
        alert('Error al eliminar el usuario');
    }
}

window.onclick = function(event) {
    const modal = document.getElementById('modal-usuario');
    if (event.target == modal) {
        modal.classList.remove('show');
    }
}
