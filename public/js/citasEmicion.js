
const base_url = BASE_URL +"public/backend/";

const escribirUBIGEO = document.querySelector("#ubigeo");
const ImagenServices1UBIGEO = document.querySelector("#ImagenServices1UBIGEO");
const servicios1UBIGEO = new bootstrap.Modal(document.getElementById('exampleModalUBIGEO'));
const inputCondicion = document.querySelector("#codigo_condicion");
const id_condicion = document.querySelector("#id_condicion");
const outputCondicion = document.querySelector("#nombre_condicion");
const divDetallesAutorizacion = document.querySelector('.detalle-autorizacion');

const ImagenServices1Condicion = document.querySelector("#ImagenServices1Condicion");
const servicios1Condicion = new bootstrap.Modal(document.getElementById('exampleModalCondicion'));
btnAconpanante = document.querySelector(".btn_aconpananteSelect");

ImagenServices1UBIGEO.addEventListener('click', function () {
    servicios1UBIGEO.show();
});

ImagenServices1Condicion.addEventListener('click', function () {
    servicios1Condicion.show();
});
// Función para calcular la edad
function calcularEdad(fechaNacimiento) {
    const hoy = new Date();
    const fechaNac = new Date(fechaNacimiento);
    let edad = hoy.getFullYear() - fechaNac.getFullYear();
    // Ajustar si el cumpleaños de este año aún no ha ocurrido
    const mes = hoy.getMonth() - fechaNac.getMonth();
    if (mes < 0 || (mes === 0 && hoy.getDate() < fechaNac.getDate())) {
        edad--;
    }

    return edad;
}
// para evitar que se escriba en el input de fecha
document.querySelectorAll('.fechaCita.datepicker').forEach(input => {
    input.addEventListener('keydown', event => event.preventDefault());
});



        //funcion para levantar el modal de aconpanante
        // const btnAconpanante = document.querySelector("#acompananteBTN");
        // const modalAconpanante = new bootstrap.Modal(document.getElementById('modalAconpanante'));

        // btnAconpanante.addEventListener('click', function () {
        //     modalAconpanante.show();
        // });
        // const modalAconpanante = new bootstrap.Modal(document.getElementById('modalAconpanante'));

        // document.body.addEventListener("click", function (e) {
        //     if (e.target.classList.contains("btn_aconpananteSelect")) {
        //         e.preventDefault();
        //         bloqueActivo = e.target.closest(".bloque-cita");
        //         modalAconpanante.show();
        //     }
        // });

document.body.addEventListener("click", function (e) {
    if (e.target.closest(".btn_aconpananteSelect")) {
        const bloque = e.target.closest(".bloque-cita");
        const dataIndex = bloque.dataset.index;

        // Guarda en el modal como atributo personalizado
        const modal = document.getElementById("modalAconpanante");
        modal.setAttribute("data-index", dataIndex);
    }
});
//para recorrer los bloques de citas y ajustar los pasajes por edad
function ajustarPasajesPorEdadTodos() {
    document.querySelectorAll('.bloque-cita').forEach(bloque => {
        ajustarPasajesPorEdad(bloque);
    });
}
        document.addEventListener('DOMContentLoaded', function () {
            document.getElementById('nReferencia').addEventListener('keypress', function (e) {
                if (e.key === 'Enter') {
                    e.preventDefault();

                    divDetallesAutorizacion.style.display = "none";
                    const nReferencia = this.value.trim();

                    fetch('../backend/buscar_datos.php?nReferencia=' + encodeURIComponent(nReferencia))
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                const fields = data.data;
                                

                                // Validar y llenar los campos del formulario solo si el elemento existe
                                const fillField = (id, value) => {
                                    const field = document.getElementById(id);
                                    if (field) {
                                        field.value = value || '';
                                    }
                                };
                                
                                

                                fillField("id_referencias", fields.id_referencias);
                                fillField('titular', fields.titular);
                                fillField('paciente', fields.titular);
                                fillField('fechaNacimiento', fields.fecha_nacimiento);
                                fillField('edad', fields.edad);
                                ajustarPasajesPorEdadTodos();

                                document.getElementById('costo').value = fields.costo;

                                fillField('tipoDocumento', fields.tipo_documento_id);
                                fillField('detalleDocumento', fields.tipo_documento);
                                fillField('tipoSeguro', fields.nombre_condicion);

                                fillField('hospitalDestino', fields.id_centro_destino);
                                fillField('detalleHospital', fields.hospital_destino);
                                fillField("detalleHospital2", fields.ubicacion_destino);

                                fillField('detalleServicio', fields.servicio_origen);
                                fillField('detalleSD', fields.servicio_destino);
                                fillField('servicioOrigen', fields.id_origen);
                                fillField('destino', fields.id_destino);
                                fillField('id_paciente', fields.id_paciente);

                                fillField('numDocumento', fields.n_documento);

                                fillField('motivoReferencia', fields.motivo_referencia);
                                fillField('detalleMotivo', fields.detalle_motivo);
                                fillField('detalleviaje', fields.detalle_motivo_2);

                                fillField('nReferencia2', fields.nro_referencia);
                                fillField('fechaReferencia', fields.fecha_referencia);
                                fillField('numDocumento2', fields.n_documento);

                            } else {
                                Swal.fire({
                                    title: "Alerta",
                                    text: data.message || "No se encontraron datos para el número de referencia proporcionado.",
                                    icon: "warning",
                                    timer: 3000,
                                    timerProgressBar: true,
                                    confirmButtonText: "Aceptar",
                                    customClass: {
                                        popup: "content-modal-bt",
                                        title: "titulo-modal",
                                        content: "my-swal-content",
                                        confirmButton: "button-modal-bt",
                                    },
                                });
                            }
                        })
                        .catch(error => {
                           
                            Swal.fire({
                                title: "Error",
                                text: "Hubo un error al realizar la consulta: " + error.message,
                                icon: "error",
                                confirmButtonText: "Aceptar",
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

        //Función para limpiar los campos
        function limpieza() {
            id_paciente.value = "";
            // id_aconpanante.value = "";
            document.querySelectorAll(".id_aconpanante").forEach(input => {
                input.value = "";
            });
            id_autorizacion.value = "";
            costo.value = "";
            nReferencia.value = "";
            id_referencias.value = "";
            titular.value = "";
            paciente.value = "";
            fechaNacimiento.value = "";
            edad.value = "";
            tipoDocumento.value = "";
            detalleDocumento.value = "";
            tipoSeguro.value = "";
            hospitalDestino.value = "";
            detalleHospital.value = "";
            detalleHospital2.value = "";
            // n_pasajes.value = "";
            document.querySelectorAll(".n_pasajes").forEach(input => {
                input.value = "";
            });
            detalleServicio.value = "";
            detalleSD.value = "";
            servicioOrigen.value = "";
            destino.value = "";
            // fechaCita.value = "";
            document.querySelectorAll(".fechaCita").forEach(input => {
                input.value = "";
            });
            numDocumento.value = "";
            motivoReferencia.value = "";
            detalleMotivo.value = "";
            nReferencia2.value = "";
            fechaReferencia.value = "";
            numDocumento2.value = "";
        }
        function limpiezaSNreferencia() {
            id_referencias.value = "";
            titular.value = "";
            paciente.value = "";
            fechaNacimiento.value = "";
            edad.value = "";
            tipoDocumento.value = "";
            detalleDocumento.value = "";
            tipoSeguro.value = "";
            hospitalDestino.value = "";
            detalleHospital.value = "";
            detalleHospital2.value = "";
            // para los bloques dinamicos
            if (bloqueActivo) {
                const selectPasajes = bloqueActivo.querySelector(".n_pasajes");
                const fechaCita = bloqueActivo.querySelector(".fechaCita");
                if (selectPasajes) {
                    selectPasajes.value = "";
                }
                if (fechaCita) {
                    fechaCita.value = "";
                }

            }
            // n_pasajes.value = "";
            detalleServicio.value = "";
            detalleSD.value = "";
            servicioOrigen.value = "";
            destino.value = "";
            // fechaCita.value = "";
            numDocumento.value = "";
            motivoReferencia.value = "";
            detalleMotivo.value = "";
            nReferencia2.value = "";
            fechaReferencia.value = "";
            numDocumento2.value = "";
        }

        let citasExistentes = [];

        // Obtener citas existentes al cargar la página
        fetch(base_url + "obtener_cita.php")
        .then(response => response.json())
        .then(data => {
            citasExistentes = data;
            
        })
        .catch(error => console.error("Error al cargar las citas:", error));


// Agregar cita
const agregar = document.querySelector("#agregar");

agregar.addEventListener("click", function () {
    const idReferencia = document.querySelector("#id_referencias").value;
    const fechaEmisionCita = document.querySelector("#fechaEmisionCita").value;
    const nReferencia = document.querySelector("#nReferencia").value;
    const costo = document.querySelector("#costo").value;

    const bloques = document.querySelectorAll(".bloque-cita");
    let citas = [];

    let errores = [];

    bloques.forEach((bloque, index) => {
        const fechaCita = bloque.querySelector(".fechaCita")?.value?.trim();
        const horaCita = bloque.querySelector(".horaCita")?.value?.trim();
        const acompanante = bloque.querySelector(".acompanante")?.value?.trim();
        const detalleAcompanante = bloque.querySelector(".detalleAcompanante")?.value?.trim();
        const n_pasajes = bloque.querySelector(".n_pasajes")?.value?.trim();
        const observaciones = bloque.querySelector(".observaciones")?.value?.trim();
        const id_aconpanante = bloque.querySelector(".id_aconpanante")?.value?.trim();
        // const edad = bloque.querySelector(".edadAcompanante")?.value?.trim() || 0;
        const edad = parseInt(document.getElementById('edad').value, 10);

        // Validación
        if (!fechaCita || !horaCita || !n_pasajes) {
            errores.push(`Bloque ${index + 1}: Falta completar campos obligatorios.`);
            return;
        }
        // console.log(edad);
        if ((edad < 18 || edad > 74) && !id_aconpanante) {
            errores.push(`Bloque ${index + 1}: Acompañante requerido para esta edad.`);
            return;
        }

        // Armar objeto de cita
        citas.push({
            f_emicion_cita: fechaEmisionCita,
            id_referencias: idReferencia,
            f_cita: fechaCita,
            h_cita: horaCita,
            nombre_acompanante: acompanante,
            dni_acompanante: detalleAcompanante,
            cant_pasajes: n_pasajes,
            observacion: observaciones,
            costo: costo * 2,
            id_aconpanante: id_aconpanante || null,
            indiceBloque: index ,
            idBloque: bloque.getAttribute("data-index"),
        });
    });

    if (errores.length > 0) {
        Swal.fire({
            title: "Errores en los bloques",
            html: errores.join("<br>"),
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

    if (citas.length === 0) {
        Swal.fire("Advertencia", "No hay citas válidas para enviar.", "warning");
        return;
    }
    // validacion antes de enviar al backend de citas duplicadas
    const combinaciones = new Set();
    const erroresDuplicadosFrontend = [];

    citas.forEach((cita) => {
        const numReferencia = document.getElementById("nReferencia").value;
        const titular = document.getElementById("titular").value;
        const key = `${cita.id_referencias}|${cita.f_cita}`;
        if (combinaciones.has(key)) {
            const bloqueDOM = document.querySelector(`.bloque-cita[data-index='${cita.idBloque}']`);
            const numeroVisual = bloqueDOM?.getAttribute("data-cita-numero") || "???";

            erroresDuplicadosFrontend.push(
                `<b class="title-cita-bloque">CITA Nº ${numeroVisual}:</b> La <b>referencia Nº${numReferencia}</b> del paciente ${titular} ya tiene una cita el <b>${cita.f_cita}</b> (duplicada en el formulario).`
            );
        } else {
            combinaciones.add(key);
        }
    });

    if (erroresDuplicadosFrontend.length > 0) {
        Swal.fire({
            title: "CITAS DUPLICADAS EN EL FORMULARIO",
            html: `<div style="text-align:left">${erroresDuplicadosFrontend.join("<br>")}</div>`,
            icon: "warning",
            customClass: {
                popup: "content-modal-bt",
                title: "titulo-modal",
                htmlContainer: "my-swal-content",
                confirmButton: "button-modal-bt",
            },
            buttonsStyling: false
        });
        return;
    }

    
    console.log(JSON.stringify(citas))
    // Enviar todas las citas
    fetch(base_url + "agregarCitasMultiples.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ citas })
    })
        .then(res => res.json())
        .then(res => {
            const errores = res.resultados.filter(r => !r.success);
            const exitosas = res.resultados.filter(r => r.success);

            if (res.success && exitosas.length > 0) {
                // Swal.fire("Éxito", `${exitosas.length} cita(s) fueron registradas correctamente.`, "success");

                // limpieza(true);

                // document.querySelectorAll(".bloque-cita").forEach(bloque => {
                //     const index = bloque.getAttribute("data-cita-numero");
                //     if (index !== "1") {
                //         bloque.remove();
                //     } else {
                //         bloque.querySelectorAll("input, select, textarea").forEach(el => {
                //             if (el.type !== "hidden") el.value = "";
                //         });
                //     }
                // });
                document.querySelectorAll(".bloque-cita").forEach(bloque => {
                    const index = bloque.getAttribute("data-cita-numero");
                    if (index !== "1") {
                        bloque.remove();
                    } else {
                        bloque.querySelectorAll("input, select, textarea").forEach(el => {
                            if (el.type !== "hidden") el.value = "";
                        });
                        // para reiniciar el contador de los bloquessss
                        bloque.setAttribute("data-index", Date.now());
                        bloque.setAttribute("data-cita-numero", "1");
                        const titulo = bloque.querySelector("h5");
                        if (titulo) titulo.innerHTML = `<i class="ri-sticky-note-add-fill"></i>
                            <span class="fw-bold">CITA Nº1</span>`;
                    }
                });

                // Reiniciar el contador
                totalCitas = 1;
                actualizarContador();

                // exitosas.forEach((item, index) => {
                //     setTimeout(() => {
                //         generarReporte(item.id_cita);
                //     }, index * 1500);
                // });
                
                Swal.fire({
                    title: "Procesando",
                    html: `Guardando citas y generando ${exitosas.length} reportes...`,
                    allowOutsideClick: false,
                    didOpen: () => Swal.showLoading()
                });

                limpieza(true);
                
                // Generación escalonada de PDFs
                exitosas.forEach((item, index) => {
                    setTimeout(async () => {
                        try {
                            await generarReporte(item.id_cita);
                            
                            // Actualizar progreso
                            if (index === exitosas.length - 1) {
                                Swal.fire({
                                    title: "¡Completado!",
                                    text: "Todos los reportes fueron generados.",
                                    icon: "success",
                                    confirmButtonText: "Aceptar",
                                    customClass: {
                                        popup: "content-modal-bt",
                                        title: "titulo-modal",
                                        htmlContainer: "my-swal-content", // este reemplaza a 'content' que no existe
                                        confirmButton: "button-modal-bt"
                                    },
                                    buttonsStyling: false
                                });
                            }

                        } catch (error) {
                            console.error(`Error al generar PDF para cita ${item.id_cita}:`, error);
                        }
                    }, index * 1500); // Espaciado de 2 segundos
                });
                

            } else {
                const errores = res.resultados;

                // const listaErrores = errores.map((e) =>
                    
                //     `<b class="title-cita-bloque">CITA Nº ${e.indiceBloque + 1}:</b> El paciente <b>${e.nombre_paciente}</b> con referencia <b>Nº${e.nro_referencia}</b> ya tiene cita el <b>${formatearFechaPeru(e.fecha)}</b>, realizado por <b>${e.nombre_trabajador}</b> con DNI <b>${e.dni_trabajador}</b> emitido el <b>${formatearFechaPeru(e.f_emicion_cita)}</b>`
                // ).join("<br>");
                const listaErrores = errores.map((e) => {
                    const bloqueDOM = document.querySelector(`.bloque-cita[data-index='${e.idBloque}']`);
                    const numeroVisual = bloqueDOM?.getAttribute("data-cita-numero") || "???";
                    return  `<b class="title-cita-bloque">CITA Nº ${numeroVisual}:</b> El paciente <b>${e.nombre_paciente}</b> con referencia <b>Nº${e.nro_referencia}</b> ya tiene cita el <b>${formatearFechaPeru(e.fecha)}</b>, realizado por <b>${e.nombre_trabajador}</b> con DNI <b>${e.dni_trabajador}</b> emitido el <b>${formatearFechaPeru(e.f_emicion_cita)}</b>`;
                }).join("<br>");

                Swal.fire({
                    title: "CITAS DUPLICADAS",
                    icon: "error",
                    html: `<div style="text-align:center">${listaErrores}</div>`,
                    customClass: {
                        popup: "content-modal-bt",
                        title: "titulo-modal",
                        content: "my-swal-content",
                        confirmButton: "button-modal-bt",
                    }
                });
            }

        })
        .catch(err => {
            console.error(err);
            Swal.fire("Error", "Hubo un problema con la conexión.", "error");
        });
});
//generar reportes de las citas
function generarReporte(idCita) {
    fetch(base_url + "reportePDF_vales.php", {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `id_cita=${idCita}`
    })
        .then(response => {
            if (!response.ok) {
                throw new Error(`Error en la respuesta: ${response.statusText}`);
            }
            return response.blob();
        })
        .then(blob => {
            const url = window.URL.createObjectURL(blob);
            window.open(url, '_blank');
        });
}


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
                    Nubigeo_completo.value = "";
                } else {
                    ubicacion_id.value = data.id;
                    Nubigeo_completo.value = `${data.distrito} - ${data.provincia} - ${data.departamento}`;
                }
            })
            .catch(error => console.error("Error:", error));
    } else {
        ubicacion_id.value = "";
        Nubigeo_completo.value = "";
        ubicacion_id.value = "";
    }
})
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
function seleccionarubigeo(ubigeo, departamento, provincia, distrito, id) {
    document.getElementById('ubigeo').value = ubigeo;
    document.getElementById('Nubigeo_completo').value = `${departamento} - ${provincia} - ${distrito}`;
    document.getElementById('ubicacion_id').value = id;

    const modal = bootstrap.Modal.getInstance(document.getElementById('exampleModalUBIGEO'));
    modal.hide();
}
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
//eliminar enter de formulario globalmente
document.querySelector("form").addEventListener("keypress", function (event) {
    if (event.key === "Enter") {
        event.preventDefault();
    }
});
const agregarAcompanante = document.querySelector("#guardarAcompanante");

agregarAcompanante.addEventListener("click", function () {
    event.preventDefault();
    const nDocumento = document.querySelector("#n_documento").value;
    const nombre = document.querySelector("#nombre").value;
    const fecha_nacimiento = document.querySelector("#fecha_nacimiento").value;
    const sexo = document.querySelector("#sexo").value;
    const telefono = document.querySelector("#telefono").value;
    const direccion = document.querySelector("#direccion").value;
    const r_direccion = document.querySelector("#r_direccion").value;
    const iDCondicion = document.querySelector("#id_condicion").value;
    const ubicacion = document.querySelector("#ubicacion_id").value;
    const campos = [
        { id: "nDocumento", label: "Nº Documento", value: nDocumento },
        { id: "nombre", label: "Nombre Completo", value: nombre },
        { id: "fecha_nacimiento", label: "Fecha de Nacimiento", value: fecha_nacimiento },
        { id: "sexo", label: "Sexo", value: sexo },
        { id: "telefono", label: "Telefono", value: telefono },
        { id: "direccion", label: "Dirección", value: direccion },
        { id: "id_condicion", label: "Condición", value: iDCondicion },
        { id: "ubicacion", label: "UBIGEO", value: ubicacion }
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
            }
        });
        return;
    }
    //condicion de menor de edad
    const edad = calcularEdad(fecha_nacimiento);
    if (edad < 18) {
        Swal.fire({
            icon: 'warning',
            title: '¡Atención!',
            html: `El acompañante tiene <strong>${edad}</strong> años, debe ser mayor de 18 años.`,
            confirmButtonText: 'Aceptar'
        });
        return;
    }
    // Preparar datos para enviar al servidor dfadsdsadsa
    let formiData = new FormData();
    formiData.append("n_documento", nDocumento);
    formiData.append("nombre", nombre);
    formiData.append("f_nacimiento", fecha_nacimiento);
    formiData.append("sexo", sexo);
    formiData.append("telefono", telefono);
    formiData.append("direccion", direccion);
    formiData.append("ref_direccion", r_direccion);
    formiData.append("id_condicion", iDCondicion);
    formiData.append("id_ubicacion", ubicacion);
    fetch(base_url + "add_acompanante.php", {
        method: "POST",
        body: formiData
    })
        .then(respuesta => respuesta.json())
        .then(datos => {
            if (datos.success) {
                const id_aconpanante = datos.id_aconpanante;
                Swal.fire({
                    title: "Éxito",
                    text: "El acompañante se agregó correctamente.",
                    icon: "success",
                    customClass: {
                        popup: "content-modal-bt",
                        title: "titulo-modal",
                        content: "my-swal-content",
                        confirmButton: "button-modal-bt",
                    },
                });
                document.querySelector("#n_documento").value = "";
                document.querySelector("#nombre").value = "";
                document.querySelector("#fecha_nacimiento").value = "";
                document.querySelector("#sexo").value = "";
                document.querySelector("#telefono").value = "";
                document.querySelector("#direccion").value = "";
                document.querySelector("#r_direccion").value = "";
                document.querySelector("#id_condicion").value = "";
                document.querySelector("#ubicacion_id").value = "";
                document.querySelector("#codigo_condicion").value = "";
                document.querySelector("#nombre_condicion").value = "";
                document.querySelector("#ubigeo").value = "";
                document.querySelector("#Nubigeo_completo").value = "";
                const tbody = document.querySelector("#tblUsuarios tbody");
                const row = document.createElement("tr");
                row.innerHTML = `
                    <td>${nDocumento}</td>
                    <td>${nombre}</td>
                    <td>${fecha_nacimiento}</td>
                    <td>
                        <button class="btn btn-sm btn-success btn-select" onclick="seleccionarAconpanante('${id_aconpanante}')"> 
                            <i class="fas fa-check"></i> Seleccionar 
                        </button>
                    </td>
                `;
                tbody.appendChild(row);
            } else {
                Swal.fire({
                    title: "Error",
                    text: "Hubo un problema al agregar el acompañante: " + datos.message,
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
        .catch(error => {
            Swal.fire({
                title: "Error",
                text: "Hubo un problema al agregar el acompañante: " + error.message,
                icon: "error",
                customClass: {
                    popup: "content-modal-bt",
                    title: "titulo-modal",
                    content: "my-swal-content",
                    confirmButton: "button-modal-bt",
                },
            });
        });
});
//para bloquear el boton de pasajes con el aedad esatablecida
// function ajustarPasajesPorEdad() {
//     const edadInput = document.getElementById('edad');
//     const bloque = document.querySelector(".bloque-cita.activo");
//     const pasajes = bloque?.querySelector('.n_pasajes');

//     const edad = parseInt(edadInput.value, 10);

//     if (!isNaN(edad)) {
//         if (edad >= 18 && edad <= 74) {
//             //rango de edad que nesesitan autorización
//             pasajes.value = "1";
//             pasajes.disabled = false;
//             //jasjjasdd para desactivar el boton de acompanante asjdja
//             btnAconpanante.style.pointerEvents = "none";
//             btnAconpanante.style.opacity = "0.2";
//             detalleAcompanante.value = "";
//             id_aconpanante.value = "";
//             acompanante.value = "";
//             f_nacimiento.value = "";
//             edadAcompanante.value = "";
//             detalleAcompanante.disabled = true;
//         } else {
//             pasajes.value = "2";
//             pasajes.disabled = true;
//             btnAconpanante.style.pointerEvents = "auto";
//             btnAconpanante.style.opacity = "0.6";
//             detalleAcompanante.disabled = false;
//         }
//     } else {
//         pasajes.value = "";
//         pasajes.disabled = true;
//         btnAconpanante.style.pointerEvents = "none";
//         btnAconpanante.style.opacity = "0.2";
//         detalleAcompanante.value = "";
//         id_aconpanante.value = "";
//         acompanante.value = "";
//         f_nacimiento.value = "";
//         edadAcompanante.value = "";
//     }
// }
function ajustarPasajesPorEdad(bloque) {
    // document.querySelectorAll('.bloque-cita').forEach(bloque => {
        const edadInput = document.getElementById('edad');
        const pasajes = bloque.querySelector('.n_pasajes');
        const btnAconpanante = bloque.querySelector('.btn_aconpananteSelect');
        const detalleAcompanante = bloque.querySelector('.detalleAcompanante');
        const id_aconpanante = bloque.querySelector('.id_aconpanante');
        const acompanante = bloque.querySelector('.acompanante');
        const f_nacimiento = bloque.querySelector('.f_nacimiento');
        const edadAcompanante = bloque.querySelector('.edadAcompanante');

        if (!edadInput || !pasajes) return;

        const edad = parseInt(edadInput.value, 10);

        if (!isNaN(edad)) {
            if (edad >= 18 && edad <= 74) {
                pasajes.value = "1";
                pasajes.disabled = false;

                if (btnAconpanante) {
                    btnAconpanante.style.pointerEvents = "none";
                    btnAconpanante.style.opacity = "0.2";
                }

                if (detalleAcompanante) detalleAcompanante.value = "";
                if (id_aconpanante) id_aconpanante.value = "";
                if (acompanante) acompanante.value = "";
                if (f_nacimiento) f_nacimiento.value = "";
                if (edadAcompanante) edadAcompanante.value = "";
                if (detalleAcompanante) detalleAcompanante.disabled = true;

            } else {
                pasajes.value = "2";
                pasajes.disabled = true;

                if (btnAconpanante) {
                    btnAconpanante.style.pointerEvents = "auto";
                    btnAconpanante.style.opacity = "0.6";
                }

                if (detalleAcompanante) detalleAcompanante.disabled = false;
            }
        } else {
            pasajes.value = "";
            pasajes.disabled = true;

            if (btnAconpanante) {
                btnAconpanante.style.pointerEvents = "none";
                btnAconpanante.style.opacity = "0.2";
            }

            if (detalleAcompanante) detalleAcompanante.value = "";
            if (id_aconpanante) id_aconpanante.value = "";
            if (acompanante) acompanante.value = "";
            if (f_nacimiento) f_nacimiento.value = "";
            if (edadAcompanante) edadAcompanante.value = "";
        }
    // });
}


//bloque para asignar el acompañante seleccionado a los compos djksadjskadjska
// document.body.addEventListener("click", function (e) {
//     if (e.target.classList.contains("btn_aconpananteSelect")) {
//         bloqueActivo = e.target.closest(".bloque-cita");
//         seleccionarAconpanante();
//     }
// });
// document.body.addEventListener("click", function (e) {
//     if (e.target.classList.contains("btn_aconpananteSelect")) {
//         bloqueActivo = e.target.closest(".bloque-cita");
//         const modal = new bootstrap.Modal(document.getElementById('modalAconpanante'));
//         modal.show();
//     }
// });

// document.body.addEventListener("click", function (e) {
//     if (e.target.classList.contains("btn-select-aconpanante")) {
//         const id_aconpanante = e.target.getAttribute("data-id");
//         seleccionarAconpanante(id_aconpanante);
//     }
// });

// document.body.addEventListener("click", function (e) {
//     if (e.target.closest(".btn-select-aconpanante")) {
//         const btn = e.target.closest(".btn-select-aconpanante");
//         bloqueActivo = btn.closest(".bloque-cita");
//         const id = btn.getAttribute("data-id");
//         seleccionarAconpanante(id);
//     }
// });

// document.body.addEventListener("click", function (e) {
//     if (e.target.closest(".btn-select-aconpanante")) {
//         const btn = e.target.closest(".btn-select-aconpanante");
//         const bloque = btn.closest(".bloque-cita"); 

//         document.querySelectorAll(".bloque-cita").forEach(b => b.classList.remove("activo"));

//         bloque.classList.add("activo");
//         bloqueActivo = bloque;

//         const id = btn.getAttribute("data-id");
//         seleccionarAconpanante(id);
//     }
// });

document.body.addEventListener("click", function (e) {
    if (e.target.closest(".btn-select-aconpanante")) {
        const btn = e.target.closest(".btn-select-aconpanante");

        // Obtener el índice almacenado en el modal
        const modal = document.getElementById("modalAconpanante");
        const dataIndex = modal.getAttribute("data-index");

        // Buscar el bloque con ese índice
        const bloque = document.querySelector(`.bloque-cita[data-index="${dataIndex}"]`);
        if (!bloque) {
            console.error("No se encontró el bloque con data-index:", dataIndex);
            return;
        }

        // Asignar el bloque como activo
        bloqueActivo = bloque;

        const id = btn.getAttribute("data-id");
        seleccionarAconpanante(id); // esta función ya usa bloqueActivo
    }
});


function seleccionarAconpanante(id_aconpanante) {
    console.log("Seleccionar Acompañante con ID:", id_aconpanante);
    // event.preventDefault();
    let formData = new FormData();
    formData.append("id_aconpanante", id_aconpanante);

    fetch(base_url + 'obtenerAconpanante.php', {
        method: 'POST',
        body: formData
    })
        .then(response => response.json())
        .then(data => {
            console.log("Respuesta del servidor:", data); 
            if (data.success && bloqueActivo) {
                // document.getElementById("id_aconpanante").value = data.id_aconpanante;
                // document.getElementById("detalleAcompanante").value = data.n_documento;
                // document.getElementById("acompanante").value = data.nombre;
                // document.getElementById("f_nacimiento").value = data.f_nacimiento;

                // const edad = calcularEdad(data.f_nacimiento);
                // document.getElementById("edadAcompanante").value = edad;


                bloqueActivo.querySelector(".detallesAutorizacion").value = data.detalles || "";
                bloqueActivo.querySelector(".detalleAcompanante").value = data.n_documento || "";
                bloqueActivo.querySelector(".acompanante").value = data.nombre || "";
                bloqueActivo.querySelector(".f_nacimiento").value = data.f_nacimiento || "";

                const edad = calcularEdad(data.f_nacimiento);
                bloqueActivo.querySelector(".edadAcompanante").value = edad;

                bloqueActivo.querySelector(".id_aconpanante").value = data.id_aconpanante;

            } else {
                console.error("Acompañante no encontrado:", data.message || "Error desconocido.");
            }
        })
        .catch(error => console.error("Error al buscar el acompañante:", error));
    const modal = bootstrap.Modal.getInstance(document.getElementById('modalAconpanante'));
    modal.hide();
}
//para recorrer la tabla de acompanantes
// document.getElementById("n_pasajes").addEventListener("change", function () {
//     // Obtener el valor seleccionado
//     const nPasajes = this.value;
//     if (nPasajes === "1") {
//         divDetallesAutorizacion.style.display = "none";
//     }
//     // Verificar si se seleccionó 2
//     if (nPasajes === "2") {
//         const idPaciente = document.getElementById("id_paciente").value;
//         if (!idPaciente) {
//             Swal.fire({
//                 title: "Error",
//                 text: "Debes seleccionar un referencia antes de agregar el Nº de pasajes.",
//                 icon: "error",
//                 customClass: {
//                     popup: "content-modal-bt",
//                     title: "titulo-modal",
//                     content: "my-swal-content",
//                     confirmButton: "button-modal-bt",
//                 },
//             });
//             document.getElementById("n_pasajes").value = "1";
//             return;
//         }
//         const formData = new FormData();
//         formData.append("id_paciente", idPaciente);

//         fetch(base_url + "buscarAutorizacion.php", {
//             method: "POST",
//             body: formData,
//         })
//             .then(response => response.json())
//             .then(data => {
//                 if (data.error) {
//                     // Si no hay datos para el paciente
//                     Swal.fire({
//                         title: "Error",
//                         html: "TODO PACIENTE QUE VIAJA CON ACOMPAÑANTE DEBE REGULARIZAR SU <strong>AUTORIZACIÓN</strong>... ACERCARSE CON SU HOJA DE REFERENCIA PARA CAMBIARLA. <strong>USTED A LA FECHA NO CUENTA CON DICHA AUTORIZACIÓN.</strong> REGULARÍCELO A LA BREVEDAD POSIBLE... <strong>NO PROCEDE.</strong>",
//                         icon: "error",
//                         customClass: {
//                             popup: "content-swal",
//                             title: "titulo-modal",
//                             content: "my-swal-content",
//                             confirmButton: "button-modal-bt",
//                         },
//                     });
//                     document.getElementById("n_pasajes").value = "1";
//                     divDetallesAutorizacion.style.display = "none";
//                 } else {
//                     if (data.status === 'Activo') {
//                         document.getElementById("id_autorizacion").value = data.id_autorizacion;
//                         const mensajeDetalleAcompanante = `El paciente: ${data.nombre} tiene autorización hasta el: ${data.fecha_hasta}`;
//                         document.getElementById("detallesAutorizacion").value = mensajeDetalleAcompanante;
//                         divDetallesAutorizacion.style.display = "block";


//                     } else if (data.status === 'Inactivo') {
//                         Swal.fire({
//                             title: "Error",
//                             html: "Su cita está Inactiva, por favor regularice su cita.<br> <strong>NO PROCEDE.</strong>",
//                             icon: "error",
//                             customClass: {
//                                 popup: "content-modal-bt",
//                                 title: "titulo-modal",
//                                 content: "my-swal-content",
//                                 confirmButton: "button-modal-bt",
//                             },
//                         });
//                         document.getElementById("n_pasajes").value = "1";
//                         divDetallesAutorizacion.style.display = "none";
//                     }
//                 }
//             })
//             .catch(error => console.error('Error:', error));

//     }
// });

document.body.addEventListener("change", function (e) {
    if (e.target.classList.contains("n_pasajes")) {
        const bloque = e.target.closest(".bloque-cita");
        const nPasajes = e.target.value;

        const divDetallesAutorizacion = bloque.querySelector(".detalle-autorizacion");
        const detallesAutorizacionInput = bloque.querySelector(".detallesAutorizacion");
        const idPacienteInput = document.getElementById("id_paciente");

        const idPaciente = idPacienteInput.value;

        if (nPasajes === "1") {
            if (divDetallesAutorizacion) divDetallesAutorizacion.style.display = "none";
        }

        if (nPasajes === "2") {
            if (!idPaciente) {
                Swal.fire({
                    title: "Error",
                    text: "Debes seleccionar una referencia antes de agregar el Nº de pasajes.",
                    icon: "error",
                    customClass: {
                        popup: "content-modal-bt",
                        title: "titulo-modal",
                        content: "my-swal-content",
                        confirmButton: "button-modal-bt",
                    },
                });
                e.target.value = "1";
                if (divDetallesAutorizacion) divDetallesAutorizacion.style.display = "none";
                return;
            }

            const formData = new FormData();
            formData.append("id_paciente", idPaciente);

            fetch(base_url + "buscarAutorizacion.php", {
                method: "POST",
                body: formData,
            })
                .then(response => response.json())
                .then(data => {
                    if (data.error) {
                        Swal.fire({
                            title: "Error",
                            html: "TODO PACIENTE QUE VIAJA CON ACOMPAÑANTE DEBE REGULARIZAR SU <strong>AUTORIZACIÓN</strong>...",
                            icon: "error",
                            customClass: {
                                popup: "content-swal",
                                title: "titulo-modal",
                                content: "my-swal-content",
                                confirmButton: "button-modal-bt",
                            },
                        });
                        e.target.value = "1";
                        if (divDetallesAutorizacion) divDetallesAutorizacion.style.display = "none";
                    } else {
                        if (data.status === 'Activo') {
                            document.getElementById("id_autorizacion").value = data.id_autorizacion;
                            const inputAutorizacion = document.querySelector('input.detallesAutorizacion');
                            const mensaje = `El/la paciente: ${data.nombre} tiene autorización hasta el: ${data.fecha_hasta}`;
                            detallesAutorizacionInput.value = mensaje;
                            // estilos para el contenido de la input
                            divDetallesAutorizacion.style.display = "block";
                            inputAutorizacion.style.color = "green";
                            inputAutorizacion.style.fontWeight = "bold";
                        } else if (data.status === 'Inactivo') {
                            Swal.fire({
                                title: "Error",
                                html: "Su cita está Inactiva, por favor regularice su cita.<br><strong>NO PROCEDE.</strong>",
                                icon: "error",
                                customClass: {
                                    popup: "content-modal-bt",
                                    title: "titulo-modal",
                                    content: "my-swal-content",
                                    confirmButton: "button-modal-bt",
                                },
                            });
                            e.target.value = "1";
                            divDetallesAutorizacion.style.display = "none";
                        }
                    }
                })
                .catch(error => console.error("Error:", error));
        }
    }
});
//format fecha numerica ejemplo: 01/01/2023 - dia/mes/anio dajkdsajkdajksadjk
function formatearFechaPeru(fechaStr) {
    const [anio, mes, dia] = fechaStr.split("-");
    return `${dia}/${mes}/${anio}`;
}
