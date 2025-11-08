// Base URL
const base_url = "php/";

// Evento para buscar DNI
document.querySelector("#dni").addEventListener("input", function () {
    const dni = this.value.trim();

    if (dni.length === 8) {
        let formData = new FormData();
        formData.append("dni", dni);

        fetch(base_url + "buscarDni.php", {
            method: "POST",
            body: formData,
        })
        .then(response => response.json())
        .then(data => {
            if (data.error) {
                console.error(data.error);
                limpieza();
            } else {
                document.querySelector("#nombre").value = data.nombre;
                document.querySelector("#direccion").value = data.direccion;
                document.querySelector("#fecha_na").value = data.fecha_nacimiento;
            }
        })
        .catch(error => console.error("Error:", error));
    } else {
        limpieza();
    }
});

// Evento para agregar referencia
document.querySelector("#agregar").addEventListener("click", function () {
    const formData = new FormData(document.querySelector("form"));
    
    fetch(base_url + "agregarReferencia.php", {
        method: "POST",
        body: formData,
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(data.success);
            limpieza();
        } else {
            alert(data.error);
        }
    })
    .catch(error => console.error("Error:", error));
});

// Función para limpiar los campos
function limpieza() {
    document.querySelectorAll("input").forEach(input => input.value = "");
    document.querySelector("#motivoReferencia").selectedIndex = 0;
}
