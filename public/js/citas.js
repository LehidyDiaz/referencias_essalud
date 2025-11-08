const ImagenReferencia = document.querySelector("#ImagenReferencia");
const refe = new bootstrap.Modal(document.getElementById('refe'));
const nReferencia = document.querySelector("#nReferencia");
let tablaReferencias;
const language = {
    "lengthMenu": "Mostrar _MENU_ registros por página",
    "zeroRecords": "No se encontraron registros",
    "info": "Mostrando página _PAGE_ de _PAGES_",
    "infoEmpty": "No hay registros disponibles",
    "infoFiltered": "(filtrado de _MAX_ registros en total)",
    "search": "Buscar:",
    "paginate": {
        "first": "Primero",
        "previous": "Anterior",
        "next": "Siguiente",
        "last": "Último"
    }
};
document.addEventListener("DOMContentLoaded", function () {
    tablaReferencias = $("#tablaReferencias").DataTable({
        ajax: {
            url: "referencia/php/referencias.php",
            dataSrc: "",
        },
        columns: [
            { data: "nro_referencia" },
            { data: "nombre" },
            { data: "fecha_referencia" },
            { data: "fecha_nacimiento" },
            { data: "edad" },
            { data: "dni" },
            { data: "accion" },
        ],
        language,
    });
});
ImagenReferencia.addEventListener('click', function () {
    refe.show();
});
// function SeleccionarRefe(nro_referencia) {
//     nReferencia.value = nro_referencia;
//     detalleAcompanante.disabled = true;
//     limpiezaSNreferencia()
//     refe.hide();
// }

// document.body.addEventListener("click", function (e) {
    //     if (e.target.closest(".btn-select")) {
        //         const btn = e.target.closest(".btn-select");
        //         const nro_referencia = btn.getAttribute("data-refe");
        
        //         if (!bloqueActivo) {
            //             console.warn("bloqueActivo no está definido.");
            //             return;
            //         }
            
            //         SeleccionarRefe(nro_referencia); // ahora sí se llama con bloqueActivo ya definido
            //     }
            // });
            
            // function SeleccionarRefe(nro_referencia) {
                //     // console.log("SeleccionarRefe called with nro_referencia:", nro_referencia);
                //     // const bloque = boton.closest(".bloque-cita");
                
                //     const detalleAcompanante = bloqueActivo.querySelector(".detalleAcompanante");
                //     const nReferencia = bloqueActivo.querySelector(".nReferencia");

//     if (nReferencia) nReferencia.value = nro_referencia;
//     if (detalleAcompanante) detalleAcompanante.disabled = true;

//     limpiezaSNreferencia();  // Asegúrate que funcione por bloque si es necesario
//     refe.hide();
// }
// function SeleccionarRefe(nro_referencia) {
//     // Esto está bien porque está fuera de los bloques
//     document.getElementById("nReferencia").value = nro_referencia;
    
//     // Esto debe hacerse dentro del bloque activo
//     if (bloqueActivo) {
//         const detalleAcompanante = bloqueActivo.querySelector(".detalleAcompanante");
//         if (detalleAcompanante) detalleAcompanante.disabled = true;
//     } else {
//         console.warn("No hay bloque activo definido.");
//     }
    
//     limpiezaSNreferencia();  // Si esta afecta a campos generales, está bien.
//     refe.hide();  // Asegúrate de que refe esté definido.
// }

// document.body.addEventListener("click", function (e) {
//     if (e.target.closest(".btn-select-refe")) {
//         const btn = e.target.closest(".btn-select-refe");
//         bloqueActivo = btn.closest(".bloque-cita"); // ← asegura el contexto
//         const nro_referencia = btn.getAttribute("data-refe");
//         SeleccionarRefe(nro_referencia);
//     }
// });

// document.body.addEventListener("click", function (e) {
//     if (e.target.classList.contains("btn-select")) {
//         const boton = e.target.closest("button");
//         const nroReferencia = boton.dataset.refe;
//         bloqueActivo = document.querySelector(".bloque-cita.activo"); // o la lógica para saber a qué bloque pertenece

//         SeleccionarRefe(nroReferencia);
//     }
// });



// let bloqueActivo = null;

document.body.addEventListener("click", function (e) {
    const btn = e.target.closest(".btn-select-refe");
    if (btn) {
        // Busca el bloque padre correctamente
        bloqueActivo = btn.closest(".bloque-cita");

        if (!bloqueActivo) {
            
            console.warn("No se encontró el bloque-cita contenedor.");
            return;
        }

        const nro_referencia = btn.getAttribute("data-refe");
        SeleccionarRefe(nro_referencia);
    }
});

// function SeleccionarRefe(nro_referencia) {
//     if (!bloqueActivo) {
//         console.warn("No hay bloque activo definido.");
//         return;
//     }

//     const detalleAcompanante = bloqueActivo.querySelector(".detalleAcompanante");
//     const nReferencia = bloqueActivo.querySelector(".nReferencia");

//     if (nReferencia) nReferencia.value = nro_referencia;
//     if (detalleAcompanante) detalleAcompanante.disabled = true;

//     limpiezaSNreferencia();

//     if (typeof refe !== "undefined" && typeof refe.hide === "function") {
//         refe.hide();
//     }
// }

function SeleccionarRefe(nro_referencia) {
    const inputReferencia = document.getElementById("nReferencia");
    if (inputReferencia) {
        inputReferencia.value = nro_referencia;
    } else {
        console.warn("No se encontró el input con id='nReferencia'");
    }

    if (bloqueActivo) {
        const detalleAcompanante = bloqueActivo.querySelector(".detalleAcompanante");
        if (detalleAcompanante) detalleAcompanante.disabled = true;
    } else {
        console.warn("No hay bloque activo definido.");
    }

    limpiezaSNreferencia(); // si afecta campos generales, está bien aquí
    if (typeof refe !== 'undefined' && refe.hide) refe.hide(); // por si usas modal o panel
}
