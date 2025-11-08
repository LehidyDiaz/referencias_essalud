function generatePDF() {
    const paciente = document.getElementById('paciente').value;
    const smallInput1 = document.getElementById('smallInput1').value;
    const input1 = document.getElementById('input1').value;
    const direccion = document.getElementById('direccion').value;
    const edad = document.getElementById('edad').value;
    const condicion = document.getElementById('condicion').value;
    const ubigeo = document.getElementById('ubigeo').value;

    const documento = document.getElementById('id-paciente').value;
    const documento_2 = document.getElementById('documento').value;
    const fechaNacimiento = document.getElementById('fecha-nacimiento').value;
    const fecha_inicio_1 = document.getElementById('fecha_inicio_1').value;
    const fecha_final_1 = document.getElementById('fecha_final_1').value;
    const id_cie = document.getElementById('id_cie').value;
    const motivo = document.getElementById('motivo').value;
    const observaciones = document.getElementById('observaciones').value;

    if (!smallInput1) {
        document.getElementById('smallInput1-error').style.display = 'block';
        return;
    } else {
        document.getElementById('smallInput1-error').style.display = 'none';
    }

    const formData = new FormData();
    formData.append('id_paciente', documento);
    formData.append('dni_document', documento_2);
    formData.append('fecha_nacimiento', fechaNacimiento);
    formData.append('fecha_desde', fecha_inicio_1);
    formData.append('fecha_hasta', fecha_final_1);
    formData.append('id_cie', id_cie);
    formData.append('motivo', motivo);
    formData.append('observaciones', observaciones);
    formData.append('smallInput1', smallInput1);

    fetch(base_url +'guardarAutorizacion.php', {
        method: 'POST',
        body: formData
    })
        .then(response => response.json())
        .then(datos => {
            if (datos.success) {
                const id_Autorizacion = datos.id_autorizacion;
                function generarReporte(id_Autorizacion) {
                    fetch(base_url + "generar_pdfAutorizacion.php", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/x-www-form-urlencoded',
                        },
                        body: `id=${id_Autorizacion}`
                    })
                    .then(response => {
                        if (!response.ok) {
                            throw new Error("Error en la respuesta: ${response.statusText}");
                        }
                        return response.blob();
                    })
                    .then(blob => {
                        const url = window.URL.createObjectURL(blob);
                        window.open(url, '_blank'); 
                        Swal.fire({
                            title: "Éxito",
                            text: "PDF generado correctamente.",
                            icon: "success",
                            customClass: {
                                popup: "content-modal-bt",
                                title: "titulo-modal", 
                                content: "my-swal-content",
                                confirmButton: "button-modal-bt",
                            },
                        });
                    });
                }
        
                // En el Swal.fire:
                Swal.fire({
                    title: "Éxito",
                    text: "La cita se agregó correctamente.",
                    icon: "success",
                    customClass: {
                        popup: "content-modal-bt",
                        title: "titulo-modal",
                        content: "my-swal-content",
                        confirmButton: "button-modal-bt",
                    },
                }).then(() => {
                    generarReporte(id_Autorizacion); // Solo se ejecutará cuando el usuario cierre el modal
                });
        
            } else {
                Swal.fire({
                    title: "Error",
                    text: datos.message || "Hubo un problema al agregar la cita.",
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
            console.error('Error al enviar los datos:', error);
            alert("Hubo un error al enviar los datos.");
        });
}
