// Base URL
const base_url = BASE_URL + "public/backend/";

const dni = document.querySelector("#dni");
const sexo = document.querySelector("#sexo");
const id_tipoDocumento = document.querySelector("#id_tipoDocumento");
const tipo_Documento = document.querySelector("#tipo_Documento");
const inputCondicion = document.querySelector("#codigo_condicion");
const id_condicion = document.querySelector("#id_condicion");
const outputCondicion = document.querySelector("#nombre_condicion");
const fecha_proceso = document.querySelector("#f_proceso");
const hora_refe = document.querySelector("#h_proceso");
const agregar = document.querySelector("#agregar");
const actualizar = document.querySelector("#actualizar");
const escribirUBIGEO = document.querySelector("#ubigeo");
const agregarButton = document.getElementById("agregar");
const eliminar = document.getElementById("eliminar");
const regresar = document.getElementById("regresar");

//modal para ubigeo
const ImagenServices1UBIGEO = document.querySelector("#ImagenServices1UBIGEO");
const servicios1UBIGEO = new bootstrap.Modal(document.getElementById('exampleModalUBIGEO'));


const currentDate = new Date().toISOString().split('T')[0];
fecha_proceso.value = currentDate;

const currentTime = new Date().toLocaleTimeString('es-PE', { 
    hour: '2-digit', 
    minute: '2-digit', 
    hour12: false 
});
hora_refe.value = currentTime;

const h_proceso = document.getElementById("h_proceso");

// Referencias a los elementos
const ImagenServices1Condicion = document.querySelector("#ImagenServices1Condicion");
const servicios1Condicion = new bootstrap.Modal(document.getElementById('exampleModalCondicion'));

// Abre el modal al hacer clic
ImagenServices1Condicion.addEventListener('click', function () {
    servicios1Condicion.show();
});

// Función para seleccionar una condición
function seleccionarCondicion(codigo, nombre, id_condicion) {
    // Asigna los valores al formulario o elementos correspondientes
    document.getElementById('codigo_condicion').value = codigo;
    document.getElementById('nombre_condicion').value = nombre;
    document.getElementById('id_condicion').value = id_condicion;

    // Cierra el modal después de seleccionar
    const modal = bootstrap.Modal.getInstance(document.getElementById('exampleModalCondicion'));
    modal.hide();
}

// Función para filtrar la tabla según el texto ingresado
function filtrarTabla(tablaId, buscadorId) {
    const input = document.getElementById(buscadorId);
    const filter = input.value.toLowerCase();
    const table = document.getElementById(tablaId);
    const rows = table.getElementsByTagName('tr');
    
    // Recorre todas las filas de la tabla
    for (let i = 0; i < rows.length; i++) {
        const cells = rows[i].getElementsByTagName('td');
        
        // Si la fila tiene celdas
        if (cells.length > 0) {
            const codigoCell = cells[0].textContent.toLowerCase();
            const nombreCell = cells[1].textContent.toLowerCase();
            
            // Muestra o esconde la fila según el filtro
            if (codigoCell.includes(filter) || nombreCell.includes(filter)) {
                rows[i].style.display = '';
            } else {
                rows[i].style.display = 'none';
            }
        }
    }
}

// Función para obtener la hora actual en formato HH:MM:SS
function obtenerHoraActual() {
    const ahora = new Date();
    const horas = String(ahora.getHours()).padStart(2, '0');
    const minutos = String(ahora.getMinutes()).padStart(2, '0');
    const segundos = String(ahora.getSeconds()).padStart(2, '0');
    return `${horas}:${minutos}:${segundos}`;
}

// dni.addEventListener("input", function () {
//     const dniValue = dni.value.trim();

//     if (dniValue.length === 8) {
//         let formData = new FormData();
//         formData.append("dni", dniValue);

//         fetch(base_url + "buscarDniUS.php", {
//             method: "POST",
//             body: formData,
//         })
//             .then(response => response.json())

//             .then(data => {
//                 if (data.error) {
//                     console.error(data.error);
//                     limpieza(false);
//                 } else {
//                     id_paciente.value = data.id_paciente;
//                     nombre.value = data.nombre;
//                     f_proceso.value = data.f_proceso;
//                     referenciaDireccion.value = data.reference_direccion;
//                     //nombre de los ubigeo
//                     ubicacion_id.value = data.ubicacion_id;
//                     distrito.value = data.distrito;
//                     provincia.value = data.provincia;
//                     departamento.value = data.departamento;
//                     Nubigeo_completo.value = `${data.distrito} - ${data.provincia} - ${data.departamento}`;
//                     h_proceso.value = data.h_proceso;
//                     telefono.value = data.telefono;
//                     direccion.value = data.direccion;
//                     fecha_na.value = data.fecha_nacimiento;
//                     ubigeo.value = data.ubigeo;
//                     id_tipoDocumento.value = data.tipo_documento_id;
//                     nombre_Documento.value = data.tipo_documento;
//                     id_condicion.value = data.id_condicion;
//                     nombre_condicion.value = data.nombre_condicion;
//                     sexo.value = data.sexo === 'MASCULINO' ? 'MASCULINO' : 'FEMENINO';
//                     console.log("Fecha de nacimiento:", fecha_na.value);

//                     agregarButton.disabled = true;
                    
//                 }
//             })
//             .catch(error => console.error("Error:", error));
//     } else {
//         limpieza(false);
//         agregarButton.disabled = false;
//     }
//     agregarButton.disabled = false;
// });

dni.addEventListener("input", function () {
    const dniValue = dni.value.trim();

    if (dniValue.length === 8) {
        let formData = new FormData();
        formData.append("dni", dniValue);

        fetch(base_url + "buscarDniUS.php", {
            method: "POST",
            body: formData,
        })
            .then(response => response.json())
            .then(data => {
                if (data.error) {
                    console.error(data.error);
                    Swal.fire({
                        title: "Dni no encontrado",
                        text: "No se encontró información para el DNI ingresado.",
                        icon: "warning",
                        confirmButtonText: "Aceptar",
                        customClass: {
                            popup: "content-modal-bt",
                            title: "titulo-modal", 
                            content: "my-swal-content",
                            confirmButton: "button-modal-bt",
                        },
                    });
                    limpieza(false);
                    agregarButton.disabled = false;
                } else {
                    // Actualizar campos con los datos obtenidos
                    id_paciente.value = data.id_paciente;
                    nombre.value = data.nombre;
                    f_proceso.value = data.f_proceso;
                    referenciaDireccion.value = data.reference_direccion;
                    ubicacion_id.value = data.ubicacion_id;
                    distrito.value = data.distrito;
                    provincia.value = data.provincia;
                    departamento.value = data.departamento;
                    Nubigeo_completo.value = `${data.distrito} - ${data.provincia} - ${data.departamento}`;
                    h_proceso.value = data.h_proceso;
                    telefono.value = data.telefono;
                    direccion.value = data.direccion;
                    fecha_na.value = data.fecha_nacimiento;
                    ubigeo.value = data.ubigeo;
                    id_tipoDocumento.value = data.tipo_documento_id;
                    nombre_Documento.value = data.tipo_documento;
                    id_condicion.value = data.id_condicion;
                    codigo_condicion.value = data.codigo;
                    nombre_condicion.value = data.nombre_condicion;
                    sexo.value = data.sexo === 'MASCULINO' ? 'MASCULINO' : 'FEMENINO';
                    
                    agregarButton.disabled = true;
                }
            })
            .catch(error => {
                console.error("Error:", error);
                Swal.fire({
                    title: "Error",
                    text: "Hubo un problema al procesar la solicitud. Inténtalo de nuevo más tarde.",
                    icon: "error",
                    confirmButtonText: "Aceptar",
                });
            });
    } else {
        limpieza(false);
        agregarButton.disabled = false;
    }
});
// Función para limpiar los campos
function limpieza() {
    id_paciente.value = "";
    nombre.value = "";
    f_proceso.value = "";
    distrito.value = "";
    provincia.value = "";
    departamento.value = "";
    Nubigeo_completo.value = "";
    h_proceso.value = "";
    telefono.value = "";
    direccion.value = "";
    fecha_na.value = "";
    ubigeo.value = "";
    id_tipoDocumento.value = "";
    nombre_Documento.value = "";
    codigo_condicion.value = "";
    id_condicion.value = "";
    nombre_condicion.value = "";
    sexo.value = "";
    referenciaDireccion.value = "";
    h_proceso.addEventListener("input", () => {
        if (h_proceso.value === "") {
            h_proceso.value = obtenerHoraActual();
        }
    });
}
ImagenServices1UBIGEO.addEventListener('click', function () {
    servicios1UBIGEO.show();
});
function seleccionarubigeo(ubigeo, departamento, provincia, distrito, id) {
    document.getElementById('ubigeo').value = ubigeo;
    document.getElementById('Nubigeo_completo').value = `${departamento} - ${provincia} - ${distrito}`;
    document.getElementById('ubicacion_id').value = id;
    document.getElementById('departamento').value = departamento;
    document.getElementById('provincia').value = provincia;
    document.getElementById('distrito').value = distrito;
    
    const modal = bootstrap.Modal.getInstance(document.getElementById('exampleModalUBIGEO'));
    modal.hide();
}
//Buscar tipo de documento
id_tipoDocumento.addEventListener('input', function () {
    const id = id_tipoDocumento.value.trim();
    if (id.length === 1) { 
        let formaData = new FormData();
        formaData.append("id", id); 
        fetch(base_url + "buscardocumento.php", {
            method: "POST",
            body: formaData,
        })
            .then(response => response.json())
            .then(data => {
                if (data.error) {
                    console.error(data.error);
                    id_tipoDocumento.value = '';
                    nombre_Documento.value = '';  
                } else {
                    id_tipoDocumento.value = data.id;
                    nombre_Documento.value = data.tipo_documento;  
                }
            })
            .catch(error => console.error("Error:", error));
    } else {
        id_tipoDocumento.value = '';
        nombre_Documento.value = '';
    }
});
//Buscar condicion
inputCondicion.addEventListener('input', function () {
    const id = inputCondicion.value.trim();
    
    if (id.length > 0) {  
        let formaData = new FormData();
        formaData.append("codigo_condicion", id); 
        fetch(base_url + "buscardCondicion.php", {
            method: "POST",
            body: formaData,
        })
            .then(response => response.json())
            .then(data => {
                if (data.error) {
                    console.error(data.error);
                    inputCondicion.value = '';
                    outputCondicion.value = '';  
                } else {
                    inputCondicion.value = data.codigo;
                    id_condicion.value = data.id_condicion;
                    outputCondicion.value = data.nombre_condicion;  
                }
            })
            .catch(error => console.error("Error:", error));
    } else {
        inputCondicion.value = '';
        outputCondicion.value = '';
    }
});

//boton regresar
regresar.addEventListener("click", function(){
    window.location.href = "../index.php";
})
//agregar paciente
agregar.addEventListener("click", function () {
    const campos = [
        { id: "dni", label: "DNI", value: dni.value },
        { id: "id_tipoDocumento", label: "Tipo de Documento", value: id_tipoDocumento.value },
        { id: "nombre", label: "Nombre", value: nombre.value },
        { id: "sexo", label: "Sexo", value: sexo.value },
        { id: "fecha_na", label: "Fecha de Nacimiento", value: fecha_na.value },
        { id: "telefono", label: "Teléfono", value: telefono.value },
        { id: "direccion", label: "Dirección", value: direccion.value },
        { id: "ubicacion_id", label: "Ubicación", value: ubicacion_id.value },
        { id: "f_proceso", label: "Fecha del Proceso", value: f_proceso.value },
        { id: "h_proceso", label: "Hora del Proceso", value: h_proceso.value },
        { id: "codigo_condicion", label: "Condición", value: codigo_condicion.value }
    ];

    const camposFaltantes = campos.filter(campo => !campo.value.trim());

    if (camposFaltantes.length > 0) {
        const listaFaltantes = camposFaltantes.map(campo => `- ${campo.label}`).join("\n");

        Swal.fire({
            title: "Campos incompletos",
            text: `Por favor, completa los siguientes campos:\n${listaFaltantes}`,
            icon: "warning",
            customClass: {
                popup: "content-modal-bt",
                title: "titulo-modal", 
                content: "my-swal-content",
                confirmButton: "button-modal-bt",
            },
        });

        return;
    }


    let formiData = new FormData();
    formiData.append("id_paciente", id_paciente.value);
    formiData.append("n_documento", dni.value);
    formiData.append("tipo_documento_id", id_tipoDocumento.value);
    formiData.append("nombre", nombre.value);
    formiData.append("sexo", sexo.value);
    formiData.append("fecha_nacimiento", fecha_na.value);
    formiData.append("telefono", telefono.value);
    formiData.append("direccion", direccion.value);
    formiData.append("reference_direccion", referenciaDireccion.value);
    formiData.append("ubicacion_id", ubicacion_id.value);
    formiData.append("f_proceso", f_proceso.value);
    formiData.append("h_proceso", h_proceso.value);
    formiData.append("id_condicion", id_condicion.value);

    fetch(base_url + "agregarPaciente.php", {
        method: "POST",
        body: formiData,
    })
        .then((response) => response.json())
        .then((data) => {
            if (data.success) {
                dni.value = "";
                limpieza(true);
                Swal.fire({
                    title: "Éxito",
                    text: "Se agregó un nuevo paciente.",
                    icon: "success",
                    customClass: {
                        popup: "content-modal-bt",
                        title: "titulo-modal", 
                        content: "my-swal-content",
                        confirmButton: "button-modal-bt",
                    },
                });
            } else {
                Swal.fire({
                    title: "Fallo",
                    text: "Hubo un problema fatal.",
                    icon: "error",
                    customClass: {
                        popup: "content-modal-bt",
                        title: "titulo-modal", 
                        content: "my-swal-content",
                        confirmButton: "button-modal-bt",
                    },
                });
            }
        })
        .catch((error) => console.error("Error:", error));
});

//ACTUALIZARRRRRRRRR
actualizar.addEventListener("click", function () {
    if (
        !id_paciente.value
    ) {
        Swal.fire({
            title: "Campos incompletos",
            text: "Por favor, ingrese un dni valido antes de actualizar.",
            icon: "warning",
            customClass: {
                popup: "content-modal-bt",
                title: "titulo-modal", 
                content: "my-swal-content",
                confirmButton: "button-modal-bt",
            },
        });
        return;
    }

    let formiData = new FormData();
    formiData.append("id_paciente", id_paciente.value);
    formiData.append("n_documento", dni.value);
    formiData.append("tipo_documento_id", id_tipoDocumento.value);
    formiData.append("nombre", nombre.value);
    formiData.append("sexo", sexo.value);
    formiData.append("fecha_nacimiento", fecha_na.value);
    formiData.append("telefono", telefono.value);
    formiData.append("direccion", direccion.value);
    formiData.append("reference_direccion", referenciaDireccion.value);
    formiData.append("ubicacion_id", ubicacion_id.value);
    formiData.append("f_proceso", f_proceso.value);
    formiData.append("h_proceso", h_proceso.value);
    formiData.append("id_condicion", id_condicion.value);

    fetch(base_url + "actualizarPaciente.php", {
        method: "POST",
        body: formiData,
    })
        .then((response) => response.json())
        .then((data) => {
            if (data.success) {
                dni.value = "";
                limpieza(true);
                Swal.fire({
                    title: "Exito",
                    text: "Se actualizo a un paciente",
                    icon: "success",
                    customClass: {
                        popup: "content-modal-bt",
                        title: "titulo-modal", 
                        content: "my-swal-content",
                        confirmButton: "button-modal-bt",
                    },
                    
                });
                agregarButton.disabled = false;
            } else {
                Swal.fire({
                    title: "Fallo",
                    text: "Hubo un problema fatal",
                    icon: "alert",
                    customClass: {
                        popup: "content-modal-bt",
                        title: "titulo-modal", 
                        content: "my-swal-content",
                        confirmButton: "button-modal-bt",
                    },
                });

            }
        })
        .catch((error) => console.error("Error:", error));
});
//elimnar paciente
eliminar.addEventListener("click", function () {
    if (!id_paciente.value) {
        Swal.fire({
            title: "DNI no válido",
            text: "Por favor, ingrese un DNI válido para eliminar un paciente.",
            icon: "warning",
            customClass: {
                popup: "content-modal-bt",
                title: "titulo-modal", 
                content: "my-swal-content",
                confirmButton: "button-modal-bt",
            },
        });
        return;
    }

    // Obtén el nombre del paciente desde el input "nombre"
    const nombrePaciente = nombre.value.trim();

    if (!nombrePaciente) {
        Swal.fire({
            title: "Paciente no encontrado",
            text: "No se pudo obtener el nombre del paciente. Verifique los datos ingresados.",
            icon: "warning",
            customClass: {
                popup: "content-modal-bt",
                title: "titulo-modal", 
                content: "my-swal-content",
                confirmButton: "button-modal-bt",
            },
        });
        return;
    }

    Swal.fire({
        title: "¿Estás seguro?",
        text: `Estás a punto de eliminar al paciente: ${nombrePaciente}. Esta acción no se puede deshacer.`,
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Sí, eliminar",
        cancelButtonText: "Cancelar",
        customClass: {
            popup: "content-modal-bt",
            title: "titulo-modal", 
            content: "my-swal-content",
            confirmButton: "button-modal-bt",
            cancelButton: "button-modal-cancel",
        },
    }).then((result) => {
        if (result.isConfirmed) {
            let formiData = new FormData();
            formiData.append("id_paciente", id_paciente.value);
            formiData.append("nombre", nombre.value); 

            fetch(base_url + "eliminarPaciente.php", {
                method: "POST",
                body: formiData,
            })
            .then((response) => response.json())
            .then((data) => {
                if (data.success) {
                    limpieza(true); 
                    Swal.fire({
                        title: "Éxito",
                        text: "Se eliminó el paciente correctamente",
                        icon: "success",
                        customClass: {
                            popup: "content-modal-bt",
                            title: "titulo-modal", 
                            content: "my-swal-content",
                            confirmButton: "button-modal-bt",
                        },
                    });
                    dni.value = '';
                    nombre.value = ''; 
                } else {
                    Swal.fire({
                        title: "Error",
                        text: "No se pudo eliminar el paciente",
                        icon: "error",
                        customClass: {
                            popup: "content-modal-bt",
                            title: "titulo-modal", 
                            content: "my-swal-content",
                            confirmButton: "button-modal-bt",
                        },
                    });
                }
            })
            .catch((error) => {
                console.error("Error:", error);
                Swal.fire({
                    title: "Error",
                    text: "Ocurrió un problema al eliminar",
                    icon: "error",
                    customClass: {
                        popup: "content-modal-bt",
                        title: "titulo-modal", 
                        content: "my-swal-content",
                        confirmButton: "button-modal-bt",
                    },
                });
            });
        }
    });
});


escribirUBIGEO.addEventListener('input', function () {
    const id = escribirUBIGEO.value.trim();
    if (id.length === 6) {
        let formaData = new FormData();
        formaData.append("ubigeo", id);
        fetch(base_url + "buscarUbigeo.php", {
            method: "POST",
            body: formaData,
        })
            .then(response => response.json())

            .then(data => {
                if (data.error) {
                    console.error(data.error);
                    ubicacion_id.value = "";
                    distrito.value = "";
                    provincia.value = "";
                    departamento.value = "";
                    Nubigeo_completo.value = "";
                } else {
                    ubicacion_id.value = data.id;
                    distrito.value = data.distrito;
                    provincia.value = data.provincia;
                    departamento.value = data.departamento;
                    Nubigeo_completo.value = `${data.distrito} - ${data.provincia} - ${data.departamento}`;
                }
            })
            .catch(error => console.error("Error:", error));
    } else {
        ubicacion_id.value = "";
        distrito.value = "";
        provincia.value = "";
        departamento.value = "";
        Nubigeo_completo.value = "";
    }
})
//buscador
function filtrarTabla(tablaId, buscadorId) {
    const input = document.getElementById(buscadorId).value.toLowerCase();
    const rows = document.querySelectorAll(`#${tablaId} tbody tr`);

    rows.forEach(row => {
        let match = false;

        Array.from(row.children).forEach(cell => {
            if (cell.textContent.toLowerCase().includes(input)) {
                match = true;
            }
        });

        row.style.display = match ? "" : "none";
    });
}
