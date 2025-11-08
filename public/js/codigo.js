
const menuToggle = document.getElementById('menu-toggle');
const navSidebar = document.querySelector('.nav-sidebar');
const mainContent = document.querySelector('.main-content');

// Crear el overlay
const overlay = document.createElement('div');
overlay.className = 'overlay';
document.body.appendChild(overlay);

menuToggle.addEventListener('click', function() {   
    navSidebar.classList.toggle('active');
    overlay.classList.toggle('active');
    mainContent.classList.toggle('shifted');
    
    // Cambiar el ícono según el estado del menú
    const icon = menuToggle.querySelector('i');
    if (navSidebar.classList.contains('active')) {
        icon.classList.remove('fa-bars');
        icon.classList.add('fa-times');
    } else {
        icon.classList.remove('fa-times');
        icon.classList.add('fa-bars');
    }
});

// Cerrar el menú al hacer clic en el overlay
overlay.addEventListener('click', function() {
    navSidebar.classList.remove('active');
    overlay.classList.remove('active');
    mainContent.classList.remove('shifted');
    
    const icon = menuToggle.querySelector('i');
    icon.classList.remove('fa-times');
    icon.classList.add('fa-bars');
});

// Cerrar el menú al hacer clic en un enlace dentro de la barra de navegación
const navLinks = document.querySelectorAll('.nav-item a');
navLinks.forEach(link => {
    link.addEventListener('click', function() {
        navSidebar.classList.remove('active');
        overlay.classList.remove('active');
        mainContent.classList.remove('shifted');
        
        const icon = menuToggle.querySelector('i');
        icon.classList.remove('fa-times');
        icon.classList.add('fa-bars');
    });
});

// Prevenir que el menú se cierre al hacer clic dentro de él
navSidebar.addEventListener('click', function(e) {
    e.stopPropagation();
});

