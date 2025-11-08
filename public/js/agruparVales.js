const base_url = BASE_URL + "public/backend/";

const mes = document.querySelector("#mes");

const limpiar = document.querySelector("#limpiar");
const agrupar = document.querySelector("#agrupar");
// const desagrupar = document.getElementById('desagrupar');
const desagruparButton = document.getElementById('agrupar');
const agruparButton = document.getElementById('desagrupar');

function fillField(fieldId, value) {
    const field = document.getElementById(fieldId);
    if (field) {
        field.value = value;
    } else {
        console.warn(`El campo con ID ${fieldId} no existe.`);
    }
}
document.addEventListener('input', function (event) {
    // Verificar si el evento proviene del elemento con ID 'mes'
    if (event.target && event.target.id === 'mes') {
        const mesValor = event.target.value.trim().padStart(2, '0');
        const nombreMesInput = document.getElementById('nombre_mes');

        const meses = {
            "01": "ENERO",
            "02": "FEBRERO",
            "03": "MARZO",
            "04": "ABRIL",
            "05": "MAYO",
            "06": "JUNIO",
            "07": "JULIO",
            "08": "AGOSTO",
            "09": "SEPTIEMBRE",
            "10": "OCTUBRE",
            "11": "NOVIEMBRE",
            "12": "DICIEMBRE",
        };

        if (mesValor.length >= 1 && mesValor.length <= 2) {
            const nombreMes = meses[mesValor] || "";

            if (nombreMes) {
                nombreMesInput.value = nombreMes;
                console.log("Valor del campo relación:", nombreMes);
            } else {
                nombreMesInput.value = "";
            }
        } else {
            nombreMesInput.value = "";
        }
    }
});




//buscar el numero de pasaje
document.addEventListener('DOMContentLoaded', function () {
    document.getElementById('n_pasaje').addEventListener('keypress', function (e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            const n_pasaje = this.value.trim();

            const formData = new FormData();
            formData.append('n_pasaje', n_pasaje);

            fetch(base_url + "buscarNpasaje.php", {
                method: "POST",
                body: formData,
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const fields = data.data;
                    // Verifica si existen las columnas anio_relacion y mes_relacion
                    if (fields.anio_relacion && fields.mes_relacion) {
                        fillField("anio_relacion", fields.anio_relacion);
                        fillField("mes", fields.mes_relacion);
                        // Mapeo de nombres de meses
                        const meses = {
                            "01": "ENERO",
                            "02": "FEBRERO",
                            "03": "MARZO",
                            "04": "ABRIL",
                            "05": "MAYO",
                            "06": "JUNIO",
                            "07": "JULIO",
                            "08": "AGOSTO",
                            "09": "SEPTIEMBRE",
                            "10": "OCTUBRE",
                            "11": "NOVIEMBRE",
                            "12": "DICIEMBRE",
                        };

                        const nombreMesInput = document.getElementById('nombre_mes');
                        let mesValor = fields.mes_relacion;

                        // Asegura que mesValor tenga dos dígitos
                        mesValor = mesValor.toString().padStart(2, '0');

                        // Asigna automáticamente el nombre del mes correspondiente
                        nombreMesInput.value = meses[mesValor] || "no se encontro el mes";
                    } else if (fields.f_emicion_cita) {
                        const [anio, mes, dia] = fields.f_emicion_cita.split('-');

                        // Mapeo de meses a nombres
                        const meses = {
                            "01": "ENERO",
                            "02": "FEBRERO",
                            "03": "MARZO",
                            "04": "ABRIL",
                            "05": "MAYO",
                            "06": "JUNIO",
                            "07": "JULIO",
                            "08": "AGOSTO",
                            "09": "SEPTIEMBRE",
                            "10": "OCTUBRE",
                            "11": "NOVIEMBRE",
                            "12": "DICIEMBRE",
                        };

                        const nombreMes = meses[mes] || "Mes desconocido";

                        fillField("mes", `${mes}`);
                        fillField("anio_relacion", `${anio}`);
                        fillField("nombre_mes", nombreMes);
                        console.log("Valor del campo relación:", nombreMes);
                    }

                    fillField("id_cita", fields.id_cita);
                    fillField('nombre_paciente', fields.nombre_paciente);
                    fillField('t_documento', fields.tipo_documento);
                    fillField('n_documento', fields.n_documento);
                    fillField('id_destino', fields.codigo);
                    fillField('nombre_destino', fields.descripcion);
                    fillField('ubicacion', fields.destino);
                    fillField('n_servicioDes', fields.codigo_servicio_des);
                    fillField('nombre_servicioDes', fields.nombre_servicio_des);
                    fillField("n_referencia", fields.nro_referencia);
                    fillField("f_referencia", fields.fecha_referencia);
                    fillField("observacion", fields.observacion);
                    fillField("f_atencion", fields.f_cita);
                    fillField("h_atencion", fields.h_cita);
                    fillField("precio",fields.costo);
                    fillField("can_pasajes", fields.cant_pasajes * 2);
                    fillField("agrupado", fields.agrupado);

                    Swal.fire({
                        title: "Éxito",
                        text: "Se encontraron datos para el número de pasaje proporcionado.",
                        icon: "success",
                        timer: 3000,
                        timerProgressBar: true,
                        confirmButtonText: "Aceptar",
                        customClass: {
                            popup: "content-modal-bt",
                            title: "titulo-modal",
                            content: "my-swal-content",
                            confirmButton: "button-modal-bt",
                        }
                    });
                    if (Number(fields.cerrado) === 1) {
                        if (desagruparButton) desagruparButton.disabled = true;
                        if (agruparButton) agruparButton.disabled = true;
                        Swal.fire({
                            title: "Vale Cerrado",
                            html: "El vale está <strong>Cerrado</strong>, no se puede <strong>Agrupar.</strong>",
                            icon: "warning",
                            confirmButtonText: "Aceptar",
                            customClass: {
                                popup: "content-modal-bt",
                                title: "titulo-modal",
                                content: "my-swal-content",
                                confirmButton: "button-modal-bt",
                            }
                        });
                    }else if (Number(fields.agrupado) === 1) {
                        if (desagruparButton) desagruparButton.disabled = true;
                        
                    }else{
                        if (desagruparButton) desagruparButton.disabled = false;
                        if (agruparButton) agruparButton.disabled = true;
                        
                    }

                    
                    // console.log('Valor agrupado:', document.getElementById('agrupado').value);

                    
                } else {
                    Swal.fire({
                        title: "Alerta",
                        text: data.message || "No se encontraron datos para el número de pasaje proporcionado.",
                        icon: "warning",
                        timer: 3000,
                        timerProgressBar: true,
                        confirmButtonText: "Aceptar",
                        customClass: {
                            popup: "content-modal-bt",
                            title: "titulo-modal",
                            content: "my-swal-content",
                            confirmButton: "button-modal-bt",
                        }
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
                    }
                });
            });
        }
    });
});

limpiar.addEventListener('click', function () {
    n_pasaje.value = "";
    limpieza();
});
// Función para limpiar los campos
function limpieza() {
    id_cita.value = "";
    mes.value = "";
    nombre_mes.value = "";
    anio_relacion.value = "";
    nombre_paciente.value = "";
    h_clinica.value = "";
    t_documento.value = "";
    n_documento.value = "";
    id_destino.value = "";
    nombre_destino.value = "";
    f_referencia.value = "";
    ubicacion.value = "";
    n_servicioDes.value = "";
    nombre_servicioDes.value = "";
    n_referencia.value = "";
    precio.value = "";
    observacion.value = "";
    f_atencion.value = "";
    h_atencion.value = "";
    can_pasajes.value = "";
    desagruparButton.disabled = false;
    // agruparButton.disabled = false;
}
//agrupar vales
agrupar.addEventListener("click", function () {
    if (
        !id_cita.value
    ) {
        Swal.fire({
            title: "Error",
            text: "Por favor, ingrese un Nº de Pasaje valido antes de agrupar.",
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
    formiData.append("id_cita", id_cita.value);
    
    const mes = document.getElementById("mes");

    if (mes.value < 1 || mes.value > 12) {
        Swal.fire({
            icon: 'error',
            title: 'Mes inválido',
            text: 'El mes debe estar entre 1 y 12.',
            customClass: {
                popup: "content-modal-bt",
                title: "titulo-modal", 
                content: "my-swal-content",
                confirmButton: "button-modal-bt",
            },
        });
    } else {
        formiData.append("mes_relacion", mes.value);
    }
    formiData.append("anio_relacion", anio_relacion.value);
    formiData.append("precio", precio.value);
    formiData.append("agrupado", 1);



    fetch(base_url + "agruparValesBackend.php", {
        method: "POST",
        body: formiData,
    })
        .then((response) => response.json())
        .then((data) => {
            if (data.success) {
                n_pasaje.value = "";
                limpieza(true);
                Swal.fire({
                    title: "Exito",
                    text: "Vale agrupado con éxito",   
                    icon: "success",
                    customClass: {
                        popup: "content-modal-bt",
                        title: "titulo-modal", 
                        content: "my-swal-content",
                        confirmButton: "button-modal-bt",
                    },
                    
                });
                // agregarButton.disabled = false;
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
//agrupar vales
// desagrupar.addEventListener("click", function () {
//     if (
//         !id_cita.value
//     ) {
//         Swal.fire({
//             title: "Error",
//             text: "Por favor, ingrese un Nº de Pasaje valido antes de Desagrupar.",
//             icon: "warning",
//             customClass: {
//                 popup: "content-modal-bt",
//                 title: "titulo-modal", 
//                 content: "my-swal-content",
//                 confirmButton: "button-modal-bt",
//             },
//         });
//         return;
//     }

//     let formiData = new FormData();
//     formiData.append("id_cita", id_cita.value);
//     formiData.append("mes_relacion", mes.value);
//     formiData.append("anio_relacion", anio_relacion.value);
//     formiData.append("agrupado", 0);

//     fetch(base_url + "desagruparVales.php", {
//         method: "POST",
//         body: formiData,
//     })
//         .then((response) => response.json())
//         .then((data) => {
//             if (data.success) {
//                 n_pasaje.value = "";
//                 limpieza(true);
//                 Swal.fire({
//                     title: "Exito",
//                     text: "Vale agrupado con éxito",   
//                     icon: "success",
//                     customClass: {
//                         popup: "content-modal-bt",
//                         title: "titulo-modal", 
//                         content: "my-swal-content",
//                         confirmButton: "button-modal-bt",
//                     },
                    
//                 });
//                 agregarButton.disabled = false;
//             } else {
//                 Swal.fire({
//                     title: "Fallo",
//                     text: "Hubo un problema fatal",
//                     icon: "alert",
//                     customClass: {
//                         popup: "content-modal-bt",
//                         title: "titulo-modal", 
//                         content: "my-swal-content",
//                         confirmButton: "button-modal-bt",
//                     },
//                 });

//             }
//         })
//         .catch((error) => console.error("Error:", error));
// });