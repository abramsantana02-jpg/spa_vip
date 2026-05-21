// Obtener elementos del modal
const modal = document.getElementById('registroModal');
const closeBtn = document.querySelector('.close');
const registroForm = document.getElementById('registroForm');

// Abrir modal
function abrirRegistro() {
    modal.style.display = 'block';
}

// Cerrar modal
closeBtn.onclick = function() {
    modal.style.display = 'none';
}

// Cerrar modal al hacer clic fuera del contenido
window.onclick = function(event) {
    if (event.target == modal) {
        modal.style.display = 'none';
    }
}

// Manejar envío del formulario de registro
registroForm.addEventListener('submit', function(e) {
    e.preventDefault();
    
    // Obtener datos del formulario
    const formData = new FormData(registroForm);
    
    // Validar teléfono
    const telefono = formData.get('telefono');
    if (!validarTelefono(telefono)) {
        alert('Por favor ingresa un número de teléfono válido');
        return;
    }
    
    // Validar correo
    const correo = formData.get('correo');
    if (!validarCorreo(correo)) {
        alert('Por favor ingresa un correo electrónico válido');
        return;
    }
    
    // Enviar formulario
    fetch('php/registro.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('¡Registro exitoso! Tu cita ha sido reservada. Nos pondremos en contacto pronto.');
            registroForm.reset();
            modal.style.display = 'none';
        } else {
            alert('Error: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Hubo un error al procesar tu registro');
    });
});

// Validar formato de teléfono
function validarTelefono(telefono) {
    // Acepta formatos como: 3145762908, 314-576-2908, +52 314 576 2908, etc.
    const regexTelefono = /^[\+]?[(]?[0-9]{3}[)]?[-\s\.]?[0-9]{3}[-\s\.]?[0-9]{4,6}$/;
    return regexTelefono.test(telefono.replace(/\s/g, ''));
}

// Validar formato de correo electrónico
function validarCorreo(correo) {
    const regexCorreo = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return regexCorreo.test(correo);
}

// Suavizar scroll
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    });
});

// Animación al cargar la página
window.addEventListener('load', function() {
    const cards = document.querySelectorAll('.servicio-card');
    cards.forEach((card, index) => {
        card.style.animation = `fadeInUp 0.5s ease forwards`;
        card.style.animationDelay = `${index * 0.1}s`;
    });
});

// Agregar animación CSS
const style = document.createElement('style');
style.textContent = `
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
`;
document.head.appendChild(style);
