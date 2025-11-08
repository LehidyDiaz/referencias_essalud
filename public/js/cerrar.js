
const base_url = BASE_URL + "public/backend/";

const cerrar = document.getElementById("cerrar");

const mesActual = new Date().getMonth() + 1;
const selectMes = document.getElementById('mes_consilacion');

selectMes.value = mesActual;



cerrar.addEventListener("click", function () {
    const textoMes = mes_consilacion.options[mes_consilacion.selectedIndex].text;
    const formData = new FormData();
    formData.append("anio_consilacion", anio_consilacion.value);
    formData.append("mes_consilacion", mes_consilacion.value);

    fetch(base_url + "verificarMA.php", {
        method: "POST",
        body: formData,
    })
        .then((response) => response.json())
        .then((data) => {
            if (data.success) {
                Swal.fire({
                    title: "¿Estás seguro?",
                    html: `¿Estás seguro de cerrar el mes: <strong>${textoMes}</strong> del año: <strong>${anio_consilacion.value}</strong>?`,
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonText: "Sí, cerrar",
                    cancelButtonText: "Cancelar",
                    customClass: {
                        popup: "content-modal-bt",
                        title: "titulo-modal",
                        content: "my-swal-content",
                        confirmButton: "button-modal-bt",
                    },
                }).then((result) => {
                    if (result.isConfirmed) {
                        cerrarMes();
                    }
                });
            } else {
                Swal.fire({
                    title: "Fallo",
                    text: data.error || "Ocurrió un problema desconocido",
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

function cerrarMes() {
    const formData = new FormData();
    formData.append("mes_consilacion", mes_consilacion.value);
    formData.append("anio_consilacion", anio_consilacion.value);

    fetch(base_url + "cerrarMes.php", {
        method: "POST",
        body: formData,
    })
        .then((response) => response.json())
        .then((data) => {
            const title = data.success ? "Éxito" : "Fallo";
            const text = data.success
                ? "Se cerró el mes con éxito"
                : "Hubo un problema fatal";
            const icon = data.success ? "success" : "error";

            Swal.fire({
                title,
                text,
                icon,
                customClass: {
                    popup: "content-modal-bt",
                    title: "titulo-modal",
                    content: "my-swal-content",
                    confirmButton: "button-modal-bt",
                },
            });
        })
        .catch((error) => console.error("Error:", error));
}




// cerrar.addEventListener("click", function () {
//     if (confirm("¿Estás seguro de cerrar el mes?")) {
//         let formiData = new FormData();
//         formiData.append("mes", mes.value);
//         formiData.append("anio", anio.value);

//         fetch(base_url + "cerrarMes.php", {
//             method: "POST",
//             body: formiData,
//         })
//             .then((response) => response.json())
//             .then((data) => {
//                 if (data.success) {
//                     Swal.fire({
//                         title: "Exito",
//                         text: "Se cerró el mes con éxito",
//                         icon: "success",
//                         customClass: {
//                             popup: "content-modal-bt",
//                             title: "titulo-modal",
//                             content: "my-swal-content",
//                             confirmButton: "button-modal-bt",
//                         },
//                     });
//                     cerrar.disabled = true;
//                     disabled.disabled = true;
//                     disabled_a.disabled = true;
//                 } else {
//                     Swal.fire({
//                         title: "Fallo",
//                         text: "Hubo un problema fatal",
//                         icon: "alert",
//                         customClass: {
//                             popup: "content-modal-bt",
//                             title: "titulo-modal",
//                             content: "my-swal-content",
//                             confirmButton: "button-modal-bt",
//                         },
//                     });
//                 }
//             })
//             .catch((error) => console.error("Error:", error));
//     }
// }); 