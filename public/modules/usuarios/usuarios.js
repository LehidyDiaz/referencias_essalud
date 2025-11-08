const field = document.getElementById('password-field');
const frm = document.querySelector("#frmRegistro");
const frmDestino = document.querySelector("#frmDestino");
const btnAccion = document.querySelector('#btnAccion');
const btnAccionDestino = document.querySelector('#btnAccionDestino');
let tblUsuarios;
let tbldeshabilitado;
let tblDestino;
var firstTabEl = document.querySelector("#myTab li:last-child button");
var firstTab = new bootstrap.Tab(firstTabEl);
var firstTabElDestino = document.querySelector("#myTabDestino li:last-child button");
var firstTabDestino = new bootstrap.Tab(firstTabElDestino);
let desc;
const cancelar = document.querySelector("#cancelar");
const cancelarDestino = document.querySelector("#cancelarDestino");

const btnProcesar = document.querySelector('#btnProcesar');
document.addEventListener("DOMContentLoaded", function () {
    tblUsuarios = $("#tblUsuarios").DataTable({
        ajax: {
            url: BASE_URL +"public/modules/usuarios/php/datos.php",
            dataSrc: "",
        },
        columns: [
            { data: "id" },
            { data: "trabajador" },
            { data: "dni" },
            { data: "usuario" },
            { data: "rol" },
            { data: "accion" },
        ],
        language,
    });
    tbldeshabilitado = $("#tbldeshabilitado").DataTable({
        ajax: {
            url: BASE_URL +"public/modules/usuarios/php/deshabilitado.php",
            dataSrc: "",
        },
        columns: [
            { data: "id" },
            { data: "trabajador" },
            { data: "dni" },
            { data: "usuario" },
            { data: "rol" },
            { data: "accion" },
        ],
        language,
    });
    tblDestino = $("#tblDestino").DataTable({
        ajax: {
            url: BASE_URL +"public/modules/usuarios/php/destino.php",
            dataSrc: "",
        },
        columns: [
            { data: "id" },
            { data: "codigo" },
            { data: "descripcion" },
            { data: "destino" },
            { data: "precio" },
            { data: "accion" },
        ],
        language,
    });
    //submit Productos
    frm.addEventListener("submit", function (e) {
        e.preventDefault();
        let data = new FormData(this);
        const url = BASE_URL +"public/modules/usuarios/php/agregar.php";
        const http = new XMLHttpRequest();
        http.open("POST", url, true);
        http.send(data);
        http.onreadystatechange = function () {
            if (this.readyState == 4 && this.status == 200) {
                console.log(this.responseText);
                const res = JSON.parse(this.responseText);
                if (res.icono == "success") {
                    document.querySelector("#id").value = "";
                    document.querySelector("#id_trabajador").value = "";
                    btnAccion.textContent = 'Registrar';
                    if (field.hidden) {
                        field.hidden = true;
                    } else {
                        field.hidden = true;
                    }
                    frm.reset();
                    tblUsuarios.ajax.reload();
                    tbldeshabilitado.ajax.reload();
                }
                Swal.fire({
                    title: "Aviso",
                    text: res.msg,
                    icon: res.icono,
                    customClass: {
                        popup: "content-modal-bt",
                        title: "titulo-modal", 
                        content: "my-swal-content",
                        confirmButton: "button-modal-bt",
                    },
                });
            }
        };
    });
    frmDestino.addEventListener("submit", function (e) {
        e.preventDefault();
        let data = new FormData(this);
        const url = BASE_URL +"public/modules/usuarios/php/agregarDestino.php";
        const http = new XMLHttpRequest();
        http.open("POST", url, true);
        http.send(data);
        http.onreadystatechange = function () {
            if (this.readyState == 4 && this.status == 200) {
                console.log(this.responseText);
                const res = JSON.parse(this.responseText);
                if (res.icono == "success") {
                    document.querySelector("#idDestino").value = "";
                    btnAccionDestino.textContent = 'Registrar';
                    frmDestino.reset();
                    tblDestino.ajax.reload();
                }
                Swal.fire({
                    title: "Aviso",
                    text: res.msg,
                    icon: res.icono,
                    customClass: {
                        popup: "content-modal-bt",
                        title: "titulo-modal", 
                        content: "my-swal-content",
                        confirmButton: "button-modal-bt",
                    },
                });
            }
        };
    });
});

function eliminarPro(idPro) {
    Swal.fire({
        title: "AVISO",
        text: "¿Está seguro de deshabilitar al usuario?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Sí, deshabilitar",
        cancelButtonText: "Cancelar",
    }).then((result) => {
        if (result.isConfirmed) {
            const url = BASE_URL +"public/modules/usuarios/php/estado.php?id=" + idPro;
            const http = new XMLHttpRequest();
            http.open("GET", url, true);
            http.send();
            http.onreadystatechange = function () {
                if (this.readyState === 4 && this.status === 200) {
                    console.log(this.responseText);
                    const res = JSON.parse(this.responseText);
                    Swal.fire({
                        title: "Aviso",
                        text: res.msg.toUpperCase(),
                        icon: res.icono,
                        customClass: {
                            popup: "content-modal-bt",
                            title: "titulo-modal", 
                            content: "my-swal-content",
                            confirmButton: "button-modal-bt",
                        },
                    });
                    if (res.icono === "success") {
                        tblUsuarios.ajax.reload();
                        tbldeshabilitado.ajax.reload();
                    }
                }
            };
        }
    });
}
//esto es para los destinos
function eliminarDestino(idPro) {
    Swal.fire({
        title: "AVISO",
        text: "¿Está seguro de Eliminar permanentemente este centro de destino?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Sí, eliminar",
        cancelButtonText: "Cancelar",
        customClass: {
            popup: "content-modal-bt",
            title: "titulo-modal", 
            content: "my-swal-content",
            confirmButton: "button-modal-bt",
        },
    }).then((result) => {
        if (result.isConfirmed) {
            const url = BASE_URL +"public/modules/usuarios/php/eliminarDestino.php?id=" + idPro;
            const http = new XMLHttpRequest();
            http.open("GET", url, true);
            http.send();
            http.onreadystatechange = function () {
                if (this.readyState === 4 && this.status === 200) {
                    console.log(this.responseText);
                    const res = JSON.parse(this.responseText);
                    Swal.fire({
                        title: "Aviso",
                        text: res.msg.toUpperCase(),
                        icon: res.icono,
                        customClass: {
                            popup: "content-modal-bt",
                            title: "titulo-modal", 
                            content: "my-swal-content",
                            confirmButton: "button-modal-bt",
                        },
                    });
                    if (res.icono === "success") {
                        tblDestino.ajax.reload();
                    }
                }
            };
        }
    });
}
//Aun me faltra esto
function editPro(idPro) {
    const url = BASE_URL +"public/modules/usuarios/php/recuperar.php?id=" + idPro;
    const http = new XMLHttpRequest();
    http.open("GET", url, true);
    http.send();
    http.onreadystatechange = function () {
        if (this.readyState == 4 && this.status == 200) {
            const res = JSON.parse(this.responseText);
            if (res.length > 0) {
                const user = res[0];
                document.querySelector('#id').value = user.id;
                document.querySelector('#id_trabajador').value = user.id_trabajador;
                document.querySelector('#nombre').value = user.trabajador;
                document.querySelector('#dni').value = user.dni;
                document.querySelector('#fecha').value = user.fecha;
                document.querySelector('#telefono').value = user.telefono;
                document.querySelector('#correo').value = user.correo;
                document.querySelector('#cargo').value = user.rol;
                document.querySelector('#usuario').value = user.usuario;
                if (field.hidden) {
                    field.hidden = false;
                }
                btnAccion.textContent = 'Actualizar';
                firstTab.show();
            } else {
                console.error("No se encontró el usuario");
            }
        }
    };
}
//esto es para los destinos
function editDestino(idPro) {
    const url = BASE_URL +"public/modules/usuarios/php/recuperarDestino.php?id=" + idPro;
    const http = new XMLHttpRequest();
    http.open("GET", url, true);
    http.send();
    http.onreadystatechange = function () {
        if (this.readyState == 4 && this.status == 200) {
            const res = JSON.parse(this.responseText);
            if (res.length > 0) {
                const user = res[0];
                document.querySelector('#idDestino').value = user.id;
                document.querySelector('#codigo').value = user.codigo;
                document.querySelector('#hospital').value = user.descripcion;
                document.querySelector('#ciudad_destino').value = user.destino;
                document.querySelector('#costo').value = user.costo;
                btnAccionDestino.textContent = 'Actualizar';
                firstTabDestino.show();
            } else {
                console.error("No se encontró el usuario");
            }
        }
    };
}

//Oe maldito Angelo esto es para los deshabilitados
function habilitar(idPro) {
    Swal.fire({
        title: "AVISO",
        text: "¿Está seguro de volver a dar acceso al usuario?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Sí, habilitar",
        cancelButtonText: "No deseo",
        customClass: {
            popup: "content-modal-bt",
            title: "titulo-modal", 
            content: "my-swal-content",
            confirmButton: "button-modal-bt",
        },
    }).then((result) => {
        if (result.isConfirmed) {
            const url = BASE_URL +"public/modules/usuarios/php/habilitar.php?id=" + idPro;
            const http = new XMLHttpRequest();
            http.open("GET", url, true);
            http.send();
            http.onreadystatechange = function () {
                if (this.readyState === 4 && this.status === 200) {
                    console.log(this.responseText);
                    const res = JSON.parse(this.responseText);
                    Swal.fire({
                        title: "Aviso",
                        text: res.msg.toUpperCase(),
                        icon: res.icono,
                        customClass: {
                            popup: "content-modal-bt",
                            title: "titulo-modal", 
                            content: "my-swal-content",
                            confirmButton: "button-modal-bt",
                        },
                    });
                    if (res.icono === "success") {
                        tblUsuarios.ajax.reload();
                        tbldeshabilitado.ajax.reload();
                    }
                }
            };
        }
    });
}
//Esta terminado xD
function eliminarPer(id_tra) {
    Swal.fire({
        title: "AVISO",
        text: "¿Está seguro de eliminar permanentemente al usuario?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Sí, eliminar",
        cancelButtonText: "Cancelar",
        customClass: {
            popup: "content-modal-bt",
            title: "titulo-modal", 
            content: "my-swal-content",
            confirmButton: "button-modal-bt",
        },
    }).then((result) => {
        if (result.isConfirmed) {
            const url = BASE_URL +"public/modules/usuarios/php/eliminar.php?id_tra=" + id_tra;
            const http = new XMLHttpRequest();
            http.open("GET", url, true);
            http.send();
            http.onreadystatechange = function () {
                if (this.readyState === 4 && this.status === 200) {
                    console.log(this.responseText);
                    const res = JSON.parse(this.responseText);
                    Swal.fire({
                        title: "Aviso",
                        text: res.msg.toUpperCase(),
                        icon: res.icono,
                        customClass: {
                            popup: "content-modal-bt",
                            title: "titulo-modal", 
                            content: "my-swal-content",
                            confirmButton: "button-modal-bt",
                        },
                    });
                    if (res.icono === "success") {
                        tblUsuarios.ajax.reload();
                        tbldeshabilitado.ajax.reload();
                    }
                }
            };
        }
    });
}

//Para limpiar todo porsiacaso
cancelar.addEventListener("click", function () {
    document.querySelector("#id").value = "";
    document.querySelector("#id_trabajador").value = "";
    document.querySelector("#usuarioError").textContent = '';
    if (field.hidden) {
        field.hidden = true;
    } else {
        field.hidden = true;
    }
    frm.reset();
    enableInputs();
})
cancelarDestino.addEventListener("click", function () {
    document.querySelector("#idDestino").value = "";
    document.querySelector("#codigo").value = "";
    document.querySelector("#hospital").value = "";
    document.querySelector("#ciudad_destino").value = "";
    document.querySelector("#costo").value = "";
    frmDestino.reset();
})
