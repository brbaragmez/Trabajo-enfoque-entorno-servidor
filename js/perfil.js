// JS para el perfil de usuario

document.getElementById('perfil-form')?.addEventListener('submit', async (e) => {
    e.preventDefault();
    
    const nombre = document.getElementById('nombre').value;
    const apellidos = document.getElementById('apellidos').value;
    const email = document.getElementById('email').value;
    const telefono = document.getElementById('telefono').value;
    const direccion = document.getElementById('direccion').value;    
    const ciudad = document.getElementById('ciudad').value;
    const codigo_postal = document.getElementById('codigo_postal').value;
    const pais = document.getElementById('pais').value;
    const mensajeDiv = document.getElementById('perfil-mensaje');
    
    try {
        const response = await fetch('/tienda_zapatillas/php/procesar_admin.php?modulo=usuarios&accion=actualizar', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded'
            },
            body: `nombre=${encodeURIComponent(nombre)}&apellidos=${encodeURIComponent(apellidos)}&email=${encodeURIComponent(email)}&telefono=${encodeURIComponent(telefono)}&direccion=${encodeURIComponent(direccion)}&ciudad=${encodeURIComponent(ciudad)}&codigo_postal=${encodeURIComponent(codigo_postal)}&pais=${encodeURIComponent(pais)}`
        });
        
        const resultado = await response.json();
        
        mensajeDiv.classList.remove('exito', 'error');
        if (resultado.exito) {
            mensajeDiv.textContent = 'Perfil actualizado correctamente';
            mensajeDiv.classList.add('exito');
        } else {
            mensajeDiv.textContent = 'Error: ' + resultado.error;
            mensajeDiv.classList.add('error');
        }
    } catch (error) {
        console.error('Error:', error);
        mensajeDiv.textContent = 'Error al actualizar el perfil';
        mensajeDiv.classList.add('error');
    }
});
