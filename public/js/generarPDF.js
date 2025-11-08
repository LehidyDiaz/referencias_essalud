function generatePDF() {
    // Recoger los datos de los inputs de paciente
    const fechaNacimiento = document.getElementById('fecha-nacimiento').value;
    const edad = document.getElementById('edad').value;
    const direccion = document.getElementById('direccion').value;
    const paciente = document.getElementById('paciente').value;
    const documento = document.getElementById('documento').value;
    const condicion = document.getElementById('condicion').value;
    const ubigeo = document.getElementById('ubigeo').value;
    const tipoSeguro = document.getElementById('tipo-seguro').value;

    // Recoger los datos de los diagnósticos
    const cie10_1 = document.getElementById('smallInput1').value + ' - ' + document.getElementById('input1').value;
    const cie10_2 = document.getElementById('smallInput2').value + ' - ' + document.getElementById('input2').value;
    const cie10_3 = document.getElementById('smallInput3').value + ' - ' + document.getElementById('input3').value;

    // Recoger los datos de detalles
    const motivo = document.getElementById('motivo').value;

    // Recoger los datos de vigencia
    const fechaInicio1 = document.getElementById('fecha_inicio_1').value;
    const fechaInicio2 = document.getElementById('fecha_inicio_2').value;
    const fechaFinal1 = document.getElementById('fecha_final_1').value;
    const fechaFinal2 = document.getElementById('fecha_final_2').value;
    const observaciones = document.getElementById('observaciones').value;

    // Crear un objeto FormData para enviar los datos
    const formData = new FormData();
    formData.append('fecha_nacimiento', fechaNacimiento);
    formData.append('edad', edad);
    formData.append('direccion', direccion);
    formData.append('paciente', paciente);
    formData.append('documento', documento);
    formData.append('condicion', condicion);
    formData.append('ubigeo', ubigeo);
    formData.append('tipo_seguro', tipoSeguro);
    formData.append('cie10_1', cie10_1);
    formData.append('cie10_2', cie10_2);
    formData.append('cie10_3', cie10_3);
    formData.append('motivo', motivo);
    formData.append('fecha_inicio_1', fechaInicio1);
    formData.append('fecha_inicio_2', fechaInicio2);
    formData.append('fecha_final_1', fechaFinal1);
    formData.append('fecha_final_2', fechaFinal2);
    formData.append('observaciones', observaciones);

    // Usar fetch para enviar los datos al servidor y abrir el PDF en una nueva pestaña
    fetch('../backend/generar_pdf.php', {
        method: 'POST',
        body: formData
    })
        .then(response => response.blob())
        .then(blob => {
            const link = document.createElement('a');
            const url = URL.createObjectURL(blob);
            link.href = url;
            link.target = '_blank';
            link.click();
        })
        .catch(error => console.error('Error al generar el PDF:', error));
}

document.getElementById('aceptarBtn').addEventListener('click', function() {
    var numeroRecibo = document.getElementById('numeroRecibo').value;
    // Aquí puedes manejar el valor del número de recibo, por ejemplo, enviarlo al servidor o mostrarlo en otro lugar
    alert('Número de recibo ingresado: ' + numeroRecibo);
    // Cerrar el modal después de aceptar
    var modal = bootstrap.Modal.getInstance(document.getElementById('consultaModal'));
    modal.hide();
});
