let tablaServicios2;
let tablaServicios6;
let tablaReferencias;
document.addEventListener("DOMContentLoaded", function () {
    tablaServicios2 = $("#tablaServicios2").DataTable({
        ajax: {
            url: "php/cie.php",
            dataSrc: "",
        },
        columns: [
            { data: "clave" },
            { data: "descripcion" },
            { data: "accion" },
        ],
        language,
    });
    tablaServicios6 = $("#tablaServicios6").DataTable({
        ajax: {
            url: "php/cie2.php",
            dataSrc: "",
        },
        columns: [
            { data: "clave" },
            { data: "descripcion" },
            { data: "accion" },
        ],
        language,
    });
    tablaReferencias = $("#tablaReferencias").DataTable({
        ajax: {
            url: "php/referencias.php",
            dataSrc: "",
        },
        columns: [
            { data: "nro_referencia" },
            { data: "nombre" },
            { data: "fecha_referencia" },
            { data: "dni" },
            { data: "accion" },
        ],
        language,
    });
    
});
