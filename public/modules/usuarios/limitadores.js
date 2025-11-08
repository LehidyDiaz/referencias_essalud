const dni = document.querySelector("#dni");
const telefono = document.querySelector("#telefono");
const correo = document.querySelector("#correo");
const usuario = document.querySelector("#usuario");

//Nuestro limitador para el dni
dni.addEventListener("input", function () {
    const dniValue = dni.value.trim();
    if (dniValue.length === 8) {
        $.ajax({
            type: "POST",
            url: "php/buscarDNI.php",
            data: {
                dni: dniValue
            },
            dataType: "json",
            success: function (response) {
                if (response.success == 1) {
                    $('#dniError').text('El DNI ya existe. Por favor, ingrese uno diferente');
                    disableInputs("#dni");
                } else {
                    $('#dniError').text('');
                    enableInputs();
                }
            },
            error: function () {
                $('#dniError').text('Error al verificar el DNI.');
            }
        });
    } else {
        if (dniValue.length === 0) {
            enableInputs();
            $('#dniError').text('');
        } else {
            disableInputs("#dni");
            $('#dniError').text('El DNI debe contener 8 digitos');
        }
    }
});

//Nuestro limitador para el telefono
telefono.addEventListener("input", function () {
    const telefonoValue = telefono.value.trim();
    if (telefonoValue.length === 9) {
        $.ajax({
            type: "POST",
            url: "php/buscarTelefono.php",
            data: {
                telefono: telefonoValue
            },
            dataType: "json",
            success: function (response) {
                if (response.success == 1) {
                    $('#telefonoError').text('El telefono ya existe. Por favor, ingrese uno diferente');
                    disableInputs("#telefono");
                } else {
                    $('#telefonoError').text('');
                    enableInputs();
                }
            },
            error: function () {
                $('#telefonoError').text('Error al verificar el Telefono');
            }
        });
    } else {
        if (telefonoValue.length === 0) {
            enableInputs();
            $('#telefonoError').text('');
        } else {
            disableInputs("#telefono");
            $('#telefonoError').text('El Telefono debe contener 9 digitos');
        }
    }
});

//Nuestro limitador para el correo

correo.addEventListener("input", function () {
    const correoValue = correo.value.trim();
    const correoPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    if (correoValue.length === 0) {
        enableInputs();
        document.querySelector("#correoError").textContent = '';
    } else if (!correoPattern.test(correoValue)) {
        disableInputs("#correo");
        document.querySelector("#correoError").textContent = 'Por favor, ingrese un email válido.';
    } else {
        document.querySelector("#correoError").textContent = '';
        $.ajax({
            type: "POST",
            url: "php/verificarCorreo.php",
            data: {
                correo: correoValue
            },
            dataType: "json",
            success: function (response) {
                if (response.success == 1) {
                    document.querySelector("#correoError").textContent = 'El correo ya existe. Por favor, ingrese uno diferente.';
                    disableInputs("#correo");
                } else {
                    document.querySelector("#correoError").textContent = '';
                    enableInputs();
                }
            },
            error: function () {
                document.querySelector("#correoError").textContent = 'Error al verificar el correo.';
            }
        });
    }
});

usuario.addEventListener("input", function () {
    const usuarioValue = usuario.value.trim();

    if (usuarioValue.length === 0) {
        enableInputs();
        document.querySelector("#usuarioError").textContent = '';
    } else {
        $.ajax({
            type: "POST",
            url: "php/verificarUsuario.php",
            data: {
                usuario: usuarioValue
            },
            dataType: "json",
            success: function (response) {
                if (response.success == 1) {
                    document.querySelector("#usuarioError").textContent = 'El Usuario ya existe. Por favor, ingrese uno diferente.';
                    disableInputs("#usuario");
                } else {
                    document.querySelector("#usuarioError").textContent = '';
                    enableInputs();
                }
            },
            error: function () {
                document.querySelector("#usuarioError").textContent = 'Error al verificar el Usuario.';
            }
        });
    }
});

function disableInputs(exceptSelector = '') {
    $('input').not(exceptSelector).prop('disabled', true);
    $('select').not(exceptSelector).prop('disabled', true);
    $('#frmRegistro button[type="submit"]').prop('disabled', true);
}

function enableInputs(exceptSelector = '') {
    $('input').not(exceptSelector).prop('disabled', false);
    $('select').not(exceptSelector).prop('disabled', false);
    $('#frmRegistro button[type="submit"]').prop('disabled', false);
}