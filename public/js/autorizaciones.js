const base_url = BASE_URL +"public/backend/";

$('#exampleModal').on('show.bs.modal', function(e) {
    $.ajax({
        url: base_url +'get_data.php',
        type: 'GET',
        success: function(response) {
            $('#modal-data').html(response);
        },
        error: function() {
            $('#modal-data').html('<tr><td colspan="4">Hubo un error al cargar los datos.</td></tr>');
        }
    });
});
let tablaAutorizaciones;
document.addEventListener("DOMContentLoaded", function () {
    tablaAutorizaciones = $("#tablaAutorizaciones").DataTable({
        ajax: {
            url: BASE_URL + "public/modules/referencia/php/cie.php",
            dataSrc: "",
        },
        columns: [
            { data: "clave" },
            { data: "descripcion" },
            { data: "accion" },
        ],
        language,
    });
});

$(document).on('click', '.btn-insertar', function() {
    const documento = $(this).data('documento');
    $('#documento-prin').val(documento);
    $('#exampleModal').modal('hide');
});

$('#search-input').on('keyup', function() {
    const searchTerm = $(this).val().toLowerCase();
    $('#modal-data tr').filter(function() {
        const text = $(this).text().toLowerCase();
        $(this).toggle(text.includes(searchTerm));
    });
});
document.getElementById('documento-prin').addEventListener('keyup', function () {
    const documento = document.getElementById('documento-prin').value;

    if (documento !== "") {
        fetch(base_url + `obtenerPacienteN.php?documento=${documento}`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    document.getElementById('id-paciente').value = data.id_paciente;
                    document.getElementById('paciente').value = data.nombre;
                    document.getElementById('fecha-nacimiento').value = data.fecha_nacimiento;
                    document.getElementById('direccion').value = data.direccion;
                    document.getElementById('edad').value = data.edad + " años";
                    document.getElementById('documento').value = data.n_documento;
                    document.getElementById('documento-small').value = data.tipo_documento_id;
                    document.getElementById('condicion-small').value = data.id_condicion;
                    document.getElementById('condicion').value = data.nombre_condicion;
                    document.getElementById('tipo-seguro-small').value = data.id_condicion;
                    document.getElementById('tipo-seguro').value = data.nombre_condicion;
                    document.getElementById('ubigeo').value = data.ubigeo;

                } else {
                   
                    document.getElementById('paciente').value = "";
                    document.getElementById('fecha-nacimiento').value = "";
                    document.getElementById('direccion').value = "";
                    document.getElementById('edad').value = "";
                    document.getElementById('documento').value = "";
                    document.getElementById('documento-small').value = "";
                    document.getElementById('condicion-small').value = "";
                    document.getElementById('condicion').value = "";
                    document.getElementById('tipo-seguro-small').value = "";
                    document.getElementById('tipo-seguro').value = "";
                    document.getElementById('ubigeo').value = "";
                    document.getElementById('id-paciente').value = "";
                }
            })
            .catch(error => {
                console.error('Error:', error);
            });
    }
});

window.onload = function () {
    const fechaActual = new Date();

    const dia = ("0" + fechaActual.getDate()).slice(-2);
    const mes = ("0" + (fechaActual.getMonth() + 1)).slice(-2);
    const anio = fechaActual.getFullYear();

    const fechaFormateada = `${dia}/${mes}/${anio}`;

    document.getElementById('emision').value = fechaFormateada;
};

(function cargarDescripcion() {
    const codigoInput = document.getElementById('smallInput1');
    const descripcionInput = document.getElementById('input1');
    const id_cie = document.getElementById("id_cie");

    codigoInput.addEventListener('keyup', () => {
        const codigo = codigoInput.value;

        if (codigo !== "") {
            fetch(base_url +`obtenerDatos.php?codigo=${codigo}`)
                .then(response => response.json())
                .then(data => {
                    descripcionInput.value = data.success ? data.descripcion : "No encontrado";
                    id_cie.value = data.id_cie;
                })
                .catch(error => {
                    console.error('Error:', error);
                    descripcionInput.value = "Error al cargar";
                    id_cie.value = "";
                });
        } else {
            descripcionInput.value = "";
        }
    });
})();

document.getElementById('documento-prin').addEventListener('keyup', function () {
    const documento = this.value;

    if (documento !== "") {
        const fechaActual = new Date();
        const fechaFinal = new Date(fechaActual);
        fechaFinal.setMonth(fechaFinal.getMonth() + 2);

        // Formatear las fechas en formato YYYY-MM-DD, ajustado a la zona horaria local
        const formatoFecha = (fecha) => {
            const anio = fecha.getFullYear();
            const mes = String(fecha.getMonth() + 1).padStart(2, '0');
            const dia = String(fecha.getDate()).padStart(2, '0');
            return `${anio}-${mes}-${dia}`;
        };

        document.getElementById('fecha_inicio_1').value = formatoFecha(fechaActual);
        document.getElementById('fecha_final_1').value = formatoFecha(fechaFinal);

        // Actualizar los días de la semana
        actualizarDia('fecha_inicio_1', 'fecha_inicio_2');
        actualizarDia('fecha_final_1', 'fecha_final_2');
    }
});

function actualizarDia(inputFechaId, inputDiaId) {
    const inputFecha = document.getElementById(inputFechaId);
    const inputDia = document.getElementById(inputDiaId);

    const actualizar = () => {
        const fechaIngresada = inputFecha.value; // El valor ya está en formato YYYY-MM-DD
        const fecha = new Date(fechaIngresada + "T00:00:00"); // Añadimos "T00:00:00" para asegurarnos de que se usa la zona horaria local

        if (!isNaN(fecha.getTime())) {
            // Obtener el día de la semana con getDay() (0 = domingo, 1 = lunes, etc.)
            const diasDeLaSemana = ["domingo", "lunes", "martes", "miércoles", "jueves", "viernes", "sábado"];
            const diaSemana = diasDeLaSemana[fecha.getDay()];

            inputDia.value = diaSemana.charAt(0).toUpperCase() + diaSemana.slice(1); // Capitalizar el primer carácter
        } else {
            inputDia.value = "";
        }
    };

    inputFecha.addEventListener('input', actualizar);
    actualizar();
}
var myModal = new bootstrap.Modal(document.getElementById('diagnosticoModal'));
function seleccionarCIE(clave, descripcion, id) {
    // document.getElementById('cie10').value = clave;

    // document.getElementById('cie10Text').value = descripcion;
    // document.getElementById('id_cie10').value = id;

    document.getElementById(`smallInput1`).value = clave;
    document.getElementById(`input1`).value = descripcion;
    document.getElementById(`id_cie`).value = id;
    
    myModal.hide();
}
document.querySelectorAll('.open-modal').forEach(button => {
    button.addEventListener('click', function () {
        myModal.show();
        // const group = this.getAttribute('data-group');

        // fetch(base_url + 'obtenerDiagnosticos.php')
        //     .then(response => response.json())
        //     .then(data => {
        //         if (data.success) {
        //             let tablaContent = '';

        //             data.diagnosticos.forEach(diagnostico => {
        //                 tablaContent += `
        //                     <tr>
        //                         <td>${diagnostico.clave}</td>
        //                         <td>${diagnostico.descripcion}</td>
        //                         <td>
        //                             <button 
        //                                 class="btn btn-primary btn-sm select-diagnostico" 
        //                                 data-clave="${diagnostico.clave}" 
        //                                 data-descripcion="${diagnostico.descripcion}" 
        //                                 data-id_cie="${diagnostico.id}" 
        //                                 data-group="${group}">
        //                                 Seleccionar
        //                             </button>
        //                         </td>
        //                     </tr>
        //                 `;
        //             });

        //             document.getElementById('diagnosticosTabla').innerHTML = tablaContent;

        //             var myModal = new bootstrap.Modal(document.getElementById('diagnosticoModal'));
        //             myModal.show();

        //             document.querySelectorAll('.select-diagnostico').forEach(selectButton => {
        //                 selectButton.addEventListener('click', function () {
        //                     const clave = this.getAttribute('data-clave');
        //                     const descripcion = this.getAttribute('data-descripcion');
        //                     const group = this.getAttribute('data-group');
        //                     const id_cie = this.getAttribute('data-id_cie');

        //                     document.getElementById(`smallInput${group}`).value = clave;
        //                     document.getElementById(`input${group}`).value = descripcion;
        //                     document.getElementById(`id_cie`).value = id_cie;

        //                     myModal.hide();
        //                 });
        //             });
        //         } else {
        //             alert("No se encontraron diagnósticos.");
        //         }
        //     })
        //     .catch(error => {
        //         console.error('Error:', error);
        //         alert("Error al cargar los datos.");
        //     });
    });
});

document.getElementById('searchInput').addEventListener('input', function () {
    const searchValue = this.value.toLowerCase();
    const rows = document.querySelectorAll('#diagnosticosTabla tr');

    rows.forEach(row => {
        const clave = row.querySelector('td:nth-child(1)').textContent.toLowerCase();
        const descripcion = row.querySelector('td:nth-child(2)').textContent.toLowerCase();

        if (clave.includes(searchValue) || descripcion.includes(searchValue)) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
});
