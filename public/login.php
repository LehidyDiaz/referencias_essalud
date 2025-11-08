<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Pasajes</title>
    <!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script> -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.2.0/remixicon.min.css">
    <link rel="shortcut icon" href="images/icon.png" type="image/x-icon">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> 
    <link rel="stylesheet" href="css/login.css">
    
    <link rel="icon" href="img/" type="image/x-icon">

</head>
<body>
    
    <div class="container">
        <div class="form-container">
            <div class="logo">
                <a href="login.php">
                    <img src="images/logoMain.png" alt="Logo Essalud">
                </a>
            </div>
            <div class="login-form">
                <h2>INICIO DE SESIÓN</h2>

                <!-- Formulario de login -->
                <form class="form" action="backend/b_login.php" method="POST">
                    <!-- Mensajes de error -->
                <?php if (isset($_GET['error'])): ?>
                    <div class="mensaje-error">
                        <?php
                        switch ($_GET['error']) {
                            case 'usuario_o_contrasena_incorrectos':
                                echo "El usuario o la contraseña son incorrectos.";
                                break;
                            case 'campos_vacios':
                                echo "Por favor, complete todos los campos.";
                                break;
                            case 'modulo_no_permitido':
                                echo "El módulo seleccionado no corresponde a su rol.";
                                break;
                            default:
                                echo "Ocurrió un error desconocido. Intente nuevamente.";
                        }
                        ?>
                    </div>
                <?php endif; ?>
                <!-- modulo 4k -->
                <!-- <div class="input-group">
                    <label for="modulo">Módulo:</label>
                    <select name="modulo" id="modulo" required>
                        <option value="">Seleccione una Opción</option>
                        <option value="administracion">Administración de usuarios</option>
                        <option value="aplicacion">Sistema</option>
                    </select>
                </div> -->
                <!-- Usuario (DNI) -->
                <div class="input-group">
                    <label for="usuario">Usuario:</label>
                    <input type="text" id="usuario" name="usuario" required autofocus>
                    
                </div>
                <!-- Contrasena -->
                <div class="input-group">
                    <div class="password-wrapper">
                        <label for="contraseña">Contraseña:</label><br>
                        <input type="password" id="password" name="contrasena" required>
                        <i class="fas fa-eye" id="togglePassword"></i>
                    </div>
                </div>
                <!-- boton de inicio -->
                <button class="button_interactivo" type="submit" id="btnEnviar">
                    Acceder
                </button>
                
            </form>
            </div>
            <div class="footer"></div>
        </div>
        
        
        <img class="img_fondo" src="images/fondo.jfif" alt="Essalud">
    </div>

    <script>
        const togglePassword = document.querySelector('#togglePassword');
        const password = document.querySelector('#password');

        togglePassword.addEventListener('click', function () {
            const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
            password.setAttribute('type', type);
            
            this.classList.toggle('fa-eye');
            this.classList.toggle('fa-eye-slash');
        });
            
    </script>
    <script src="js/console-alert.js"></script>


</body>
</html>
