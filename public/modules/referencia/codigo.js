
const menuToggle = document.getElementById('menu-toggle');
const navSidebar = document.querySelector('.nav-sidebar');
const mainContent = document.querySelector('.main-content');

// Crear el overlay
const overlay = document.createElement('div');
overlay.className = 'overlay';
document.body.appendChild(overlay);

menuToggle.addEventListener('click', function () {
    navSidebar.classList.toggle('active');
    overlay.classList.toggle('active');
    mainContent.classList.toggle('shifted');

    // Cambiar el ícono según el estado del menú
    const icon = menuToggle.querySelector('i');
    if (navSidebar.classList.contains('active')) {
        icon.classList.remove('fa-bars');
        icon.classList.add('fa-times');
    } else {
        icon.classList.remove('fa-times');
        icon.classList.add('fa-bars');
    }
});

// Cerrar el menú al hacer clic en el overlay
overlay.addEventListener('click', function () {
    navSidebar.classList.remove('active');
    overlay.classList.remove('active');
    mainContent.classList.remove('shifted');

    const icon = menuToggle.querySelector('i');
    icon.classList.remove('fa-times');
    icon.classList.add('fa-bars');
});

// Cerrar el menú al hacer clic en un enlace dentro de la barra de navegación
const navLinks = document.querySelectorAll('.nav-item a');
navLinks.forEach(link => {
    link.addEventListener('click', function () {
        navSidebar.classList.remove('active');
        overlay.classList.remove('active');
        mainContent.classList.remove('shifted');

        const icon = menuToggle.querySelector('i');
        icon.classList.remove('fa-times');
        icon.classList.add('fa-bars');
    });
});

// Prevenir que el menú se cierre al hacer clic dentro de él
navSidebar.addEventListener('click', function (e) {
    e.stopPropagation();
});

//Buscador
function filtrarTabla(tablaId, buscadorId) {
    const input = document.getElementById(buscadorId).value.toLowerCase();
    const rows = document.querySelectorAll(`#${tablaId} tbody tr`);

    rows.forEach(row => {
        const codigo = row.children[0].textContent.toLowerCase();
        const descripcion = row.children[1].textContent.toLowerCase();

        if (codigo.includes(input) || descripcion.includes(input)) {
            row.style.display = "";
        } else {
            row.style.display = "none";
        }
    });
}

function seleccionarServicio(codigo, descripcion, id) {
    document.getElementById('servicioOrigen').value = codigo;

    document.getElementById('origenText').value = descripcion;

    document.getElementById('id_servicioOrigen').value = id;

    const modal = bootstrap.Modal.getInstance(document.getElementById('exampleModal'));
    modal.hide();
}
//Para servicios de destino xD tengo sueño
function seleccionarServicioDes(codigo, descripcion, id) {
    document.getElementById('ServicioDestino').value = codigo;

    document.getElementById('destinoText').value = descripcion;

    document.getElementById('id_servicioDestino').value = id;

    const modal = bootstrap.Modal.getInstance(document.getElementById('serviciosDes'));
    modal.hide();
}

function seleccionarCIE(clave, descripcion, id) {
    document.getElementById('cie10').value = clave;

    document.getElementById('cie10Text').value = descripcion;
    document.getElementById('id_cie10').value = id;

    const modal = bootstrap.Modal.getInstance(document.getElementById('cie'));
    modal.hide();
}
function seleccionarCIE2(clave, descripcion, id) {
    document.getElementById('cie12').value = clave;

    document.getElementById('cie12Text').value = descripcion;
    document.getElementById('id_cie12').value = id;


    const modal = bootstrap.Modal.getInstance(document.getElementById('cies12'));
    modal.hide();
}
//Destino Hospital
function seleccionarHospital(clave, descripcion, destino, id) {
    document.getElementById('hospitalDestino').value = clave;
    document.getElementById('hospitalDestinoText').value = descripcion;
    document.getElementById('ubicacion').value = destino;
    document.getElementById('id_destino').value = id;

    const modal = bootstrap.Modal.getInstance(document.getElementById('destinoHos'));
    modal.hide();
}
function SeleccionarRefe(nro_referencia) {
    fetch('php/buscarReferencia.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded'
        },
        body: `referencia=${nro_referencia}`
    })
        .then(response => {
            if (!response.ok) {
                throw new Error('Error en la respuesta del servidor');
            }
            return response.json();
        })
        .then(data => {
            try {
                id_referencia.value= data.id;
                id_destino.value = data.ccaa_destino;
                id_cie10.value = data.id_cieDiagnostico;
                id_cie12.value = data.id_cieDiagnostico2;
                id_servicioOrigen.value = data.serv_origen;
                id_servicioDestino.value = data.serv_destino;
                id_paciente.value = data.id_paciente;
                document.getElementById('num_refe').value = data.nro_referencia || '';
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
                agregarButton.disabled = true;
                refe.hide();
            } catch (error) {
                console.error("Error al procesar los datos:", error);
            }
        })
        .catch(error => {
            console.error("Error en la petición:", error);
        });
}

