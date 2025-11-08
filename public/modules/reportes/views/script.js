document.addEventListener('DOMContentLoaded', function() {
    const formulario = document.getElementById('formularioModal');
    
    formulario.addEventListener('submit', function(e) {
        e.preventDefault();

        const formData = new FormData(formulario);
        
        // Ejemplo de cómo obtener los datos
        const datos = {};
        formData.forEach((value, key) => {
            datos[key] = value;
        });
        
        console.log('Datos del formulario:', datos);

        const modal = bootstrap.Modal.getInstance(document.getElementById('exampleModal'));
        modal.hide();

        formulario.reset();
    });
});