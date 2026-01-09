// Autenticación (Login y Registro)

function cambiar_tab(tab) {

    document.querySelectorAll('.auth-form').forEach(form => {
        form.classList.remove('active');
    });
    
    document.querySelectorAll('.tab-btn').forEach(btn => {
        btn.classList.remove('active');
    });
    
    if (tab === 'login') {
        document.getElementById('login-form').classList.add('active');
        document.querySelectorAll('.tab-btn')[0].classList.add('active');
    } else {
        document.getElementById('registro-form').classList.add('active');
        document.querySelectorAll('.tab-btn')[1].classList.add('active');
    }
}

// login
document.getElementById('login-form')?.addEventListener('submit', async (e) => {
    e.preventDefault();
    
    const email = document.getElementById('login-email').value;
    const contrasena = document.getElementById('login-contrasena').value;
    const errorDiv = document.getElementById('login-error');
    
    try {
        const response = await fetch('/tienda_zapatillas/php/procesar_login.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded'
            },
            body: `email=${encodeURIComponent(email)}&contrasena=${encodeURIComponent(contrasena)}`
        });
        
        const resultado = await response.json();
        
        if (resultado.exito) {
            // redirigir a la tienda si se loguea bien
            setTimeout(() => {
                window.location.href = '/tienda_zapatillas/cliente/tienda.php';
            }, 100);
        } else {
            errorDiv.textContent = resultado.error;
            errorDiv.classList.add('visible');
        }
    } catch (error) {
        console.error('Error:', error);
        errorDiv.textContent = 'Error al procesar la solicitud';
        errorDiv.classList.add('visible');
    }
});

// formulario para registrarse
document.getElementById('registro-form')?.addEventListener('submit', async (e) => {
    e.preventDefault();
    
    const nombre = document.getElementById('registro-nombre').value;
    const apellidos = document.getElementById('registro-apellidos').value;
    const email = document.getElementById('registro-email').value;
    const telefono = document.getElementById('registro-telefono').value;
    const contrasena = document.getElementById('registro-contrasena').value;
    const contrasena_conf = document.getElementById('registro-contrasena-conf').value;
    const errorDiv = document.getElementById('registro-error');
    
    try {
        const response = await fetch('/tienda_zapatillas/php/procesar_registro.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded'
            },
            body: `nombre=${encodeURIComponent(nombre)}&apellidos=${encodeURIComponent(apellidos)}&email=${encodeURIComponent(email)}&telefono=${encodeURIComponent(telefono)}&contrasena=${encodeURIComponent(contrasena)}&contrasena_conf=${encodeURIComponent(contrasena_conf)}`
        });
        
        const resultado = await response.json();
        
        if (resultado.exito) {
            errorDiv.textContent = 'Registro exitoso. Redirigiendo al login...';
            errorDiv.style.background = '#d5f4e6';
            errorDiv.style.color = '#27ae60';
            errorDiv.classList.add('visible');
            
            setTimeout(() => {
                document.getElementById('registro-form').reset();
                cambiar_tab('login');
                errorDiv.classList.remove('visible');
            }, 2000);
        } else {
            errorDiv.innerHTML = resultado.error;
            errorDiv.classList.add('visible');
        }
    } catch (error) {
        console.error('Error:', error);
        errorDiv.textContent = 'Error al procesar la solicitud';
        errorDiv.classList.add('visible');
    }
});
