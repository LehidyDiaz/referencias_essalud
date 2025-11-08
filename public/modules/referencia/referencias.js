// Base URL
const base_url = "php/";

const dni = document.querySelector("#dni");
const nombre = document.querySelector("#nombre");
const sexo = document.querySelector("#sexo");
const fecha_na = document.querySelector("#fecha_na");
const num_document = document.querySelector("#num_document");
const direccion = document.querySelector("#direccion");
const ubigeo = document.querySelector("#ubigeo");
const tip_segu = document.querySelector("#tip_segu");
const fecha_refe = document.querySelector("#fecha_refe");
const num_refe = document.querySelector("#num_refe");
const motivoReferencia = document.querySelector("#motivoReferencia");
const servicioOrigen = document.querySelector("#servicioOrigen");
const ServicioDestino = document.querySelector("#ServicioDestino");
const cie10 = document.querySelector("#cie10");
const cie12 = document.querySelector("#cie12");
const hospitalDestino = document.querySelector("#hospitalDestino");
const ubicacion = document.querySelector("#ubicacion");
const num_document1 = document.querySelector("#num_document1");
const num_document2 = document.querySelector("#num_document2");
const num_document3 = document.querySelector("#num_document3");
const tip_segu1 = document.querySelector("#tip_segu1");
const tip_segu2 = document.querySelector("#tip_segu2");
const origenText = document.querySelector("#origenText");
const destinoText = document.querySelector("#destinoText");
const cie10Text = document.querySelector("#cie10Text");
const cie12Text = document.querySelector("#cie12Text");
const hospitalDestinoText = document.querySelector("#hospitalDestinoText");
const agregar = document.querySelector("#agregar");
const actualizar = document.querySelector("#actualizar");
const eliminar = document.querySelector("#eliminar");
const limpiar = document.querySelector("#limpiar");
const regresar = document.querySelector("#regresar");
const agregarButton = document.getElementById("agregar");

//Para nuestro modal servicios 1
const ImagenServices1 = document.querySelector("#ImagenServices1");
const ImagenServices2 = document.querySelector("#ImagenServices2");
const modalCie10 = document.querySelector("#modalCie10");
const modalCie12 = document.querySelector("#modalCie12");
const FinalBoss = document.querySelector("#FinalBoss");
const servicios1 = new bootstrap.Modal(document.getElementById('exampleModal'));
const serviciosDes = new bootstrap.Modal(document.getElementById('serviciosDes'));
const cie = new bootstrap.Modal(document.getElementById('cie'));
const cies12 = new bootstrap.Modal(document.getElementById('cies12'));
const destinoHos = new bootstrap.Modal(document.getElementById('destinoHos'));

//Esto es para el modal de referencias
const ImagenReferencia = document.querySelector("#ImagenReferencia");
const refe = new bootstrap.Modal(document.getElementById('refe'));

//IDs de los campos
const id_destino = document.querySelector("#id_destino");
const id_cie10 = document.querySelector("#id_cie10");
const id_cie12 = document.querySelector("#id_cie12");
const id_servicioOrigen = document.querySelector("#id_servicioOrigen");
const id_servicioDestino = document.querySelector("#id_servicioDestino");
const id_paciente = document.querySelector("#id_paciente");

const currentDate = new Date().toISOString().split('T')[0];
fecha_refe.value = currentDate;

dni.addEventListener("input", function () {
    const dniValue = dni.value.trim();

    if (dniValue.length === 8) {
        let formData = new FormData();
        formData.append("dni", dniValue);

        fetch(base_url + "buscarDni.php", {
            method: "POST",
            body: formData,
        })
            .then(response => response.json())

            .then(data => {
                if (data.error) {
                    console.error(data.error);
                    limpieza(false);
                } else {
                    id_paciente.value = data.id_paciente;
                    nombre.value = data.nombre;
                    direccion.value = data.direccion;
                    fecha_na.value = data.fecha_nacimiento;
                    ubigeo.value = data.ubigeo;
                    num_document1.value = data.tipo_documento_id;
                    num_document2.value = data.tipo_documento;
                    num_document3.value = data.n_documento;
                    tip_segu1.value = data.id_condicion;
                    tip_segu2.value = data.nombre_condicion;
                    sexo.value = data.sexo;
                    fecha_refe.value = currentDate;
                }
            })
            .catch(error => console.error("Error:", error));
    } else {
        limpieza(false);
    }
});

limpiar.addEventListener('click', function () {
    dni.value = "";
    limpieza();
});
servicioOrigen.addEventListener('input', function () {
    const services = servicioOrigen.value.trim();
    if (services.length === 3) {
        let formaData = new FormData();
        formaData.append("services", services);
        fetch(base_url + "buscarOrigen.php", {
            method: "POST",
            body: formaData,
        })
            .then(response => response.json())

            .then(data => {
                if (data.error) {
                    console.error(data.error);
                    origenText.value = '';
                    id_servicioOrigen.value = '';
                } else {
                    origenText.value = data.descripcion;
                    id_servicioOrigen.value = data.id;
                }
            })
            .catch(error => console.error("Error:", error));
    } else {
        origenText.value = '';
        id_servicioOrigen.value = '';
    }
})
ServicioDestino.addEventListener('input', function () {
    const desti = ServicioDestino.value.trim();
    if (desti.length === 3) {
        let formaData = new FormData();
        formaData.append("services", desti);
        fetch(base_url + "buscarOrigen.php", {
            method: "POST",
            body: formaData,
        })
            .then(response => response.json())

            .then(data => {
                if (data.error) {
                    console.error(data.error);
                    destinoText.value = '';
                    id_servicioDestino.value = '';
                } else {
                    destinoText.value = data.descripcion;
                    id_servicioDestino.value = data.id;
                }
            })
            .catch(error => console.error("Error:", error));
    } else {
        destinoText.value = '';
        id_servicioDestino.value = '';
    }
})
cie10.addEventListener('input', function () {
    const cie10pro = cie10.value.trim();
    if (cie10pro.length === 4) {
        let formaData = new FormData();
        formaData.append("services", cie10pro);
        fetch(base_url + "buscarCie10.php", {
            method: "POST",
            body: formaData,
        })
            .then(response => response.json())

            .then(data => {
                if (data.error) {
                    console.error(data.error);
                    id_cie10.value = '';
                    cie10Text.value = '';
                } else {
                    cie10Text.value = data.descripcion;
                    id_cie10.value = data.id;
                }
            })
            .catch(error => console.error("Error:", error));
    } else {
        cie10Text.value = '';
        id_cie10.value = '';
    }
})
cie12.addEventListener('input', function () {
    const cie12pro = cie12.value.trim();
    if (cie12pro.length === 4) {
        let formaData = new FormData();
        formaData.append("services", cie12pro);
        fetch(base_url + "buscarCie10.php", {
            method: "POST",
            body: formaData,
        })
            .then(response => response.json())

            .then(data => {
                if (data.error) {
                    console.error(data.error);
                    cie12Text.value = '';
                    id_cie12.value = '';
                } else {
                    cie12Text.value = data.descripcion;
                    id_cie12.value = data.id;
                }
            })
            .catch(error => console.error("Error:", error));
    } else {
        cie12Text.value = '';
        id_cie12.value = '';
    }
})
hospitalDestino.addEventListener('input', function () {
    const hospital = hospitalDestino.value.trim();
    if (hospital.length === 3) {
        let formaData = new FormData();
        formaData.append("services", hospital);
        fetch(base_url + "buscarHospital.php", {
            method: "POST",
            body: formaData,
        })
            .then(response => response.json())

            .then(data => {
                if (data.error) {
                    console.error(data.error);
                    hospitalDestinoText.value = '';
                    id_destino.value = '';
                } else {
                    hospitalDestinoText.value = data.descripcion;
                    ubicacion.value = data.destino;
                    id_destino.value = data.id;
                }
            })
            .catch(error => console.error("Error:", error));
    } else {
        hospitalDestinoText.value = '';
        ubicacion.value = '';
        id_destino.value = '';
    }
})




// Variable para verificar si ya se bloquearon los campos
// Variable para verificar si ya se bloquearon los campos
let camposBloqueados = false;

dni.addEventListener("input", function () {
    const dniValue = dni.value.trim();

    if (dniValue.length === 8 && !camposBloqueados) {  // Solo proceder si el DNI tiene 8 caracteres y los campos no están bloqueados
        let formData = new FormData();
        formData.append("dni", dniValue);

        fetch(base_url + "buscarDni.php", {
            method: "POST",
            body: formData,
        })
            .then(response => response.json())
            .then(data => {
                if (data.error) {
                    console.error(data.error);
                    limpieza(false);
                } else {
                    // Asignar valores a los campos del cliente
                    id_paciente.value = data.id_paciente;
                    nombre.value = data.nombre;
                    direccion.value = data.direccion;
                    fecha_na.value = data.fecha_nacimiento;
                    ubigeo.value = data.ubigeo;
                    num_document1.value = data.tipo_documento_id;
                    num_document2.value = data.tipo_documento;
                    num_document3.value = data.n_documento;
                    tip_segu1.value = data.id_condicion;
                    tip_segu2.value = data.nombre_condicion;
                    sexo.value = data.sexo;
                    fecha_refe.value = currentDate;

                    // Bloquear los campos de datos personales excepto el DNI
                    bloquearCampos(true);

                    // Asegurarse de que el campo de referencia esté habilitado
                    num_refe.disabled = false;

                    // Marcar como bloqueados
                    camposBloqueados = true;

                    // Habilitar el campo DNI para modificaciones si es necesario
                    dni.disabled = false;
                }
            })
            .catch(error => console.error("Error:", error));
    } else {
        limpieza(false);
    }
});

// Función para bloquear o desbloquear los campos del usuario (sin bloquear el campo DNI)
function bloquearCampos(bloquear) {
    nombre.disabled = bloquear;
    sexo.disabled = bloquear;
    fecha_na.disabled = bloquear;
    direccion.disabled = bloquear;
    ubigeo.disabled = bloquear;
    num_document1.disabled = bloquear;
    num_document2.disabled = bloquear;
    num_document3.disabled = bloquear;
    tip_segu1.disabled = bloquear;
    tip_segu2.disabled = bloquear;
    fecha_refe.disabled = bloquear;
}

let typingTimer;
const typingDelay = 1000; // 2 segundos de espera después de que el usuario deje de escribir

document.getElementById('num_refe').addEventListener('input', function () {
    const referencia = this.value.trim(); // Obtener el valor del campo de referencia y quitar espacios

    console.log("Valor del campo referencia:", referencia); // Verificar el valor

    // Si el campo de referencia tiene texto
    if (referencia.length > 0) {
        // Limpiar cualquier temporizador anterior
        clearTimeout(typingTimer);

        // Establecer un nuevo temporizador para hacer la solicitud después de un pequeño retraso
        typingTimer = setTimeout(function () {

            // Realizar la solicitud al servidor
            fetch('php/buscarReferencia.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded'
                },
                body: `referencia=${referencia}` // Enviar la referencia al servidor
            })
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Error en la respuesta del servidor');
                    }
                    return response.json();
                })
                .then(data => {
                    try {
                        console.log("Datos recibidos del servidor:", data);

                        // Verificar si la referencia tiene datos válidos
                        if (data.motivo_referencia && data.serv_origen) {
                            console.log("Referencia encontrada, mostrando modal.");
                            // Mostrar el modal de confirmación
                            const modal = new bootstrap.Modal(document.getElementById('confirmationModal'));
                            modal.show();

                            // Si el usuario acepta, auto-llenar los campos y cerrar el modal
                            document.getElementById('acceptUpdate').addEventListener('click', function () {
                                //Para rellenar los IDs
                                id_referencia.value= data.id;
                                id_destino.value = data.ccaa_destino;
                                id_cie10.value = data.id_cieDiagnostico;
                                id_cie12.value = data.id_cieDiagnostico2;
                                id_servicioOrigen.value = data.serv_origen;
                                id_servicioDestino.value = data.serv_destino;
                                id_paciente.value = data.id_paciente;
                                // Rellenar los campos con los valores obtenidos del servidor
                                document.getElementById('motivoReferencia').value = data.motivo_referencia || '';
                                document.getElementById('servicioOrigen').value = data.codigo_origen || '';
                                document.getElementById('origenText').value = data.descripcion_origen || '';
                                document.getElementById('ServicioDestino').value = data.codigo_destino || '';
                                document.getElementById('destinoText').value = data.descripcion_destino || '';
                                document.getElementById('hospitalDestino').value = data.codigo || '';
                                document.getElementById('hospitalDestinoText').value = data.descripcion || '';
                                document.getElementById('ubicacion').value = data.destino || '';
                                document.getElementById('cie10').value = data.clave_cie1 || '';
                                document.getElementById('cie10Text').value = data.descripcion_cie1 || '';
                                document.getElementById('cie12').value = data.clave_cie2 || '';
                                document.getElementById('cie12Text').value = data.descripcion_cie2 || '';

                                // Datos del paciente
                                document.getElementById('dni').value = data.n_documento || '';
                                document.getElementById('nombre').value = data.nombre || '';
                                document.getElementById('sexo').value = data.sexo || '';
                                document.getElementById('fecha_na').value = data.fecha_nacimiento || '';
                                num_document1.value = data.tipo_documento_id || '';
                                num_document2.value = data.tipo_documento || '';
                                num_document3.value = data.n_documento || '';
                                document.getElementById('direccion').value = data.direccion || '';
                                ubigeo.value = data.ubigeo || '';
                                document.getElementById('tip_segu2').value = data.nombre_condicion || '';
                                document.getElementById('tip_segu1').value = data.id_condicion || '';

                                console.log("Campos actualizados.");
                                // Cerrar el modal
                                agregarButton.disabled = true;
                                modal.hide();
                            });
                            document.getElementById('cancelUpdate').addEventListener('click', function () {
                                document.getElementById('num_refe').value = '';
                                console.log("Número de referencia borrado.");
                                modal.hide();
                            });
                        } else {
                            console.log("Referencia no encontrada.");
                        }
                    } catch (error) {
                        console.error("Error al procesar la respuesta JSON:", error);
                    }
                });

        }, typingDelay); // Ejecutar después de 2 segundos de inactividad
    } else {
        // Si el campo de referencia está vacío, limpiar todos los campos relacionados
        limpieza();

        agregarButton.disabled = false;
    }
});
actualizar.addEventListener('click', function () {
    // Verificar si se ha ingresado la referencia a actualizar
    if (num_refe.value.trim() === "") {
        Swal.fire({
            title: "Referencia no ingresada",
            text: "Por favor, ingrese la referencia que desea actualizar.",
            icon: "warning",
            confirmButtonText: "Aceptar"
        });
        return;  // Detener la ejecución si no hay referencia ingresada
    }

    // Verificar si todos los campos están llenos antes de proceder con la actualización
    if (motivoReferencia.value.trim() === "" || id_servicioOrigen.value.trim() === "" ||
        id_servicioDestino.value.trim() === "" || id_destino.value.trim() === "" ||
        id_cie10.value.trim() === "" || id_cie12.value.trim() === "") {
        Swal.fire({
            title: "Campos incompletos",
            text: "Por favor, complete todos los campos para poder actualizar la referencia.",
            icon: "warning",
            confirmButtonText: "Aceptar"
        });
        return;  // Detener la ejecución si hay campos vacíos
    }

    // Preparar los datos del formulario para la actualización
    let formiData = new FormData();
    formiData.append("nro_referencia", num_refe.value);
    formiData.append("motivoReferencia", motivoReferencia.value);
    formiData.append("serv_origen", id_servicioOrigen.value);
    formiData.append("serv_destino", id_servicioDestino.value);
    formiData.append("ccaa_destino", id_destino.value);
    formiData.append("id_cieDiagnostico", id_cie10.value);
    formiData.append("id_cieDiagnostico2", id_cie12.value);

    // Enviar los datos al servidor para la actualización
    fetch(base_url + "actualizar.php", {
        method: "POST",
        body: formiData,
    })
        .then((response) => response.json())
        .then((data) => {
            if (data.success) {
                dni.value = "";  // Limpiar el campo DNI
                limpieza(true);  // Limpiar otros campos si es necesario
                Swal.fire({
                    title: "Éxito",
                    text: "Los datos se actualizaron correctamente.",
                    icon: "success",
                    confirmButtonText: "Aceptar"
                });
            } else {
                Swal.fire({
                    title: "Error",
                    text: "Hubo un problema al actualizar los datos. Por favor, intente nuevamente.",
                    icon: "error",
                    confirmButtonText: "Aceptar"
                });
            }
        })
        .catch((error) => {
            Swal.fire({
                title: "Error de conexión",
                text: "Hubo un error al comunicarse con el servidor. Por favor, intente nuevamente.",
                icon: "error",
                confirmButtonText: "Aceptar"
            });
            console.error("Error:", error);
        });
});


function limpieza() {
    id_paciente.value = "";
    nombre.value = "";
    sexo.value = "";
    fecha_na.value = "";
    direccion.value = "";
    ubigeo.value = "";
    num_refe.value = "";
    servicioOrigen.value = "";
    ServicioDestino.value = "";
    cie10.value = "";
    cie12.value = "";
    hospitalDestino.value = "";
    ubicacion.value = "";

    num_document1.value = "";
    num_document2.value = "";
    num_document3.value = "";

    tip_segu1.value = "";
    tip_segu2.value = "";

    origenText.value = "";
    destinoText.value = "";
    cie10Text.value = "";
    cie12Text.value = "";
    hospitalDestinoText.value = "";

    motivoReferencia.selectedIndex = 0;
}
//Nuevo modal de referencia
ImagenReferencia.addEventListener('click', function () {
    refe.show();
});

ImagenServices1.addEventListener('click', function () {
    servicios1.show();
});
ImagenServices2.addEventListener('click', function () {
    serviciosDes.show();
});
modalCie10.addEventListener('click', function () {
    cie.show();
});
modalCie12.addEventListener('click', function () {
    cies12.show();
});
FinalBoss.addEventListener('click', function () {
    destinoHos.show();
});





agregar.addEventListener("click", function () {
    // Verificar si todos los campos están llenos
    if (id_paciente.value.trim() === "" || fecha_refe.value.trim() === "" || num_refe.value.trim() === "" ||
        motivoReferencia.value.trim() === "" || id_servicioOrigen.value.trim() === "" ||
        id_servicioDestino.value.trim() === "" || id_destino.value.trim() === "" ||
        id_cie10.value.trim() === "" || id_cie12.value.trim() === "") {
        Swal.fire({
            title: "Campos incompletos",
            text: "Por favor, complete todos los campos para continuar.",
            icon: "warning",
            confirmButtonText: "Aceptar"
        });
        return;
    }

    let formiData = new FormData();
    formiData.append("id_pass", id_paciente.value);
    formiData.append("fecha_referencia", fecha_refe.value);
    formiData.append("nro_referencia", num_refe.value);
    formiData.append("motivoReferencia", motivoReferencia.value);
    formiData.append("serv_origen", id_servicioOrigen.value);
    formiData.append("serv_destino", id_servicioDestino.value);
    formiData.append("ccaa_destino", id_destino.value);
    formiData.append("id_cieDiagnostico", id_cie10.value);
    formiData.append("id_cieDiagnostico2", id_cie12.value);

    // Enviar los datos al servidor
    fetch(base_url + "agregarReferencia.php", {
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
                    text: "Se agregó una nueva referencia exitosamente.",
                    icon: "success",
                    confirmButtonText: "Aceptar"
                });
            } else {
                Swal.fire({
                    title: "Error",
                    text: "Hubo un problema al agregar la referencia, por favor intente nuevamente.",
                    icon: "error",
                    confirmButtonText: "Aceptar"
                });
            }
        })
        .catch((error) => {
            Swal.fire({
                title: "Error de conexión",
                text: "Hubo un error al comunicarse con el servidor. Por favor, intente nuevamente.",
                icon: "error",
                confirmButtonText: "Aceptar"
            });
            console.error("Error:", error);
        });
});



eliminar.addEventListener('click', function () {
    if (!id_referencia.value) {
        Swal.fire({
            title: "No existe referencia",
            text: "Por favor, ingrese una referencia válido para eliminar.",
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

    // Mostrar confirmación de eliminación
    Swal.fire({
        title: "Alerta",
        text: "¿Está seguro de que desea eliminar esta referencia? Esta acción no puede deshacerse.",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Sí, eliminar"
    }).then((result) => {
        if (result.isConfirmed) {
            let formiData = new FormData();
            formiData.append("id_referencia", id_referencia.value);

            fetch(base_url + "eliminarReferencia.php", {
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
                    agregarButton.disabled = false;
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









