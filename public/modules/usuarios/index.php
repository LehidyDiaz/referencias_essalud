<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet">
    <link rel="shortcut icon" href="../../images/icon.png" type="image/x-icon">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/estilous.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="css/fontpoppyns.css">
    <link rel="stylesheet" href="../../css/estilos.css">
    <link rel="stylesheet" type="text/css" href="DataTables/datatables.min.css">
    <title>Seccion Usuarios</title>
    <style>
        .nav-sidebar {
            animation: none !important;
            height: 100% !important;
        }

        #loading {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            z-index: 9999;
            color: white;
            font-family: Arial, sans-serif;
        }

        .spinner {
            border: 4px solid rgba(255, 255, 255, 0.3);
            border-top: 4px solid white;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }
    </style>

</head>

<body>
    <div id="loading" style="display: none;">
        <div class="spinner"></div>
        <p>Cargando, por favor espera...</p>
    </div>

    <?php
    include_once "../../../template/header.php";
    ?>
    <main class="main-content">
        <?php
        include_once "../../../template/menu.php";
        ?>

        <div class="form-container">
            <div class="alert alert-info" role="alert">
                Control de Usuarios
            </div>
            <div class="contenedores">
                <ul class="nav nav-tabs" id="myTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="home-tab" data-bs-toggle="tab" data-bs-target="#listaProducto" type="button" role="tab" aria-controls="listaProducto" aria-selected="true">Usuarios</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="profile-tab" data-bs-toggle="tab" data-bs-target="#deshabilitado" type="button" role="tab" aria-controls="deshabilitado" aria-selected="false">Deshabilitado</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="profile-tab" data-bs-toggle="tab" data-bs-target="#nuevoProducto" type="button" role="tab" aria-controls="nuevoProducto" aria-selected="false">Nuevo</button>
                    </li>
                </ul>
                <div class="tab-content" id="myTabContent">
                    <div class="tab-pane fade show active" id="listaProducto" role="tabpanel" aria-labelledby="home-tab">
                        <div class="card">
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped table-hover text-center" style="width: 100% ;" id="tblUsuarios">
                                        <thead>
                                            <tr>
                                                <th>ID</th>
                                                <th>Trabajador</th>
                                                <th>DNI</th>
                                                <th>Usuario</th>
                                                <th>Rol</th>
                                                <th>Acción</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="deshabilitado" role="tabpanel" aria-labelledby="profile-tab">
                        <div class="card">
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped table-hover text-center" style="width: 100% ;" id="tbldeshabilitado">
                                        <thead>
                                            <tr>
                                                <th>ID</th>
                                                <th>Trabajador</th>
                                                <th>DNI</th>
                                                <th>Usuario</th>
                                                <th>Rol</th>
                                                <th>Acción</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="nuevoProducto" role="tabpanel" aria-labelledby="profile-tab">
                        <div class="card">
                            <div class="card-body p-4">
                                <form id="frmRegistro">
                                    <div class="row">
                                        <input type="hidden" id="id" name="id">
                                        <input type="hidden" id="id_trabajador" name="id_trabajador">
                                        <div class="col-md-5">
                                            <div class="form-group mb-2">
                                                <label for="nombre">Nombres</label>
                                                <input id="nombre" class="form-control" type="text" name="nombre" placeholder="Nombre del Trabajador" required>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group mb-2">
                                                <label for="dni">DNI</label>
                                                <input id="dni" class="form-control" type="number" name="dni" placeholder="DNI" required>
                                                <div id="dniError" style="color: red;"></div>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group mb-2">
                                                <label for="fecha">Fecha de nacimiento</label>
                                                <input id="fecha" class="form-control" type="date" name="fecha" placeholder="Fecha de nacimiento" required>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group mb-2">
                                                <label for="telefono">Telefono</label>
                                                <input id="telefono" class="form-control" type="number" name="telefono" placeholder="Formato nacional" required>
                                                <div id="telefonoError" style="color: red;"></div>
                                            </div>
                                        </div>
                                        <div class="col-md-5">
                                            <div class="form-group">
                                                <label for="correo">Correo Electronico</label>
                                                <input id="correo" class="form-control" type="email" name="correo" placeholder="example@gmail.com" required>
                                                <div id="correoError" style="color: red;"></div>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="cargo">Cargo</label>
                                                <select id="cargo" class="form-control" name="cargo">
                                                    <option value="1">Administrador</option>
                                                    <option value="2">Usuario</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="usuario">Nombre de Usuario</label>
                                                <input id="usuario" class="form-control" type="text" name="usuario" placeholder="Obligatorio" required>
                                                <div id="usuarioError" style="color: red;"></div>
                                            </div>
                                        </div>
                                        <div class="col-md-4" id="password-field" hidden>
                                            <div class="form-group">
                                                <label for="contra">Nueva contraseña</label>
                                                <input id="contra" class="form-control" type="password" name="contra" placeholder="Nueva Contraseña">
                                            </div>
                                            <style>
                                                .position-relative {
                                                    position: absolute;
                                                    left: -30px;
                                                }

                                                .custom-dialog-box {
                                                    position: absolute;
                                                    top: -40px;
                                                    left: 100px;
                                                    font-size: 15px;
                                                    color: #333;
                                                    padding: 10px 15px;
                                                    border-radius: 12px;
                                                    box-shadow: 0 8px 15px rgba(0, 0, 0, 0.2);
                                                    font-family: 'Arial', 'Helvetica', sans-serif;
                                                    z-index: 10;
                                                    transition: transform 0.2s ease;
                                                }

                                                .custom-dialog-box:hover {
                                                    transform: scale(1.05);
                                                }

                                                .custom-dialog-box::after {
                                                    content: '';
                                                    position: absolute;
                                                    top: 33.5px;
                                                    left: 1px;
                                                    margin-left: -10px;
                                                    border-width: 10px;
                                                    border-style: solid;
                                                    border-color: #ffffff transparent transparent transparent;
                                                    transform: rotate(41deg);
                                                }

                                                .custom-dialog-res {
                                                    position: absolute;
                                                    top: 10px;
                                                    left: 220px;
                                                    background-color: rgb(255, 255, 255);
                                                    font-size: 15px;
                                                    color: #fff;
                                                    padding: 8px 12px;
                                                    border-radius: 8px;
                                                    font-family: 'Arial', 'Helvetica', sans-serif;
                                                    box-shadow: 0 8px 15px rgba(0, 0, 0, 0.2);
                                                    border: none;
                                                    cursor: pointer;
                                                    color: black;
                                                    transition: background-color 0.3s ease;
                                                    transition: transform 0.2s ease;
                                                }

                                                .custom-dialog-res:hover {
                                                    background-color: rgb(0, 0, 0);
                                                    color: white;
                                                    transform: scale(1.05);
                                                }

                                                .imagen {
                                                    transition: transform 0.2s ease;
                                                }

                                                .imagen:hover {
                                                    transform: scale(1.05);
                                                }

                                                .imagen2 {
                                                    position: absolute;
                                                    top: 84px;
                                                    left: 110px;
                                                    transition: transform 0.2s ease;
                                                }

                                                .imagen2:hover {
                                                    transform: scale(1.05);
                                                }

                                                .shout-arc {
                                                    position: absolute;
                                                    width: 10px;
                                                    height: 40px;
                                                    background-color: black;
                                                    border-radius: 10px;
                                                }

                                                .shout-arc:nth-child(4) {
                                                    left: 30px;
                                                    top: -20px;
                                                    transform: rotate(-60deg);
                                                }

                                                .shout-arc:nth-child(5) {
                                                    left: 52px;
                                                    top: -41.2px;
                                                    transform: rotate(-30deg);
                                                    animation-delay: 0.2s;
                                                }

                                                .shout-arc:nth-child(6) {
                                                    left: 80px;
                                                    top: -50px;
                                                    transform: rotate(0deg);
                                                    animation-delay: 0.4s;
                                                }

                                                @keyframes shout {

                                                    0%,
                                                    100% {
                                                        transform: scale(1);
                                                    }

                                                    50% {
                                                        transform: scale(1.5);
                                                    }
                                                }
                                            </style>
                                        </div>
                                        <div class="text-end mt-5">
                                            <button class="btn btn-danger" id="cancelar" type="button">Cancelar</button>
                                            <button class="btn btn-primary" type="submit" id="btnAccion">Registrar</button>
                                        </div>
                                        <!-- <div class="form-group position-relative">
                                            <div class="custom-dialog-box" id="mensaje">Hey! ¿Quieres Jugar?</div>
                                            <div class="custom-dialog-res" id="si">¿Si?</div>
                                            <img class="imagen" src="images/mavis.webp" id="img" alt="Mavis Dracula" width="90px">
                                            <div class="shout-arc"></div>
                                            <div class="shout-arc"></div>
                                            <div class="shout-arc"></div>
                                            <img class="imagen2" src="images/perro.png" alt="Mavis Dracula" width="120px">
                                        </div> -->
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="form-container">
            <div class="alert alert-info" role="alert">
                Control de centros de destino
            </div>
            <div class="contenedores">
                <ul class="nav nav-tabs" id="myTabDestino" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="home-tab" data-bs-toggle="tab" data-bs-target="#listaDestino" type="button" role="tab" aria-controls="listaDestino" aria-selected="true">Centros de destino</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="profile-tab" data-bs-toggle="tab" data-bs-target="#nuevodestino" type="button" role="tab" aria-controls="nuevodestino" aria-selected="false">Nuevo</button>
                    </li>
                </ul>
                <div class="tab-content" id="myTabContent">
                    <div class="tab-pane fade show active" id="listaDestino" role="tabpanel" aria-labelledby="home-tab">
                        <div class="card">
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped table-hover text-center" style="width: 100% ;" id="tblDestino">
                                        <thead>
                                            <tr>
                                                <th>ID</th>
                                                <th>Codigo</th>
                                                <th>Hospital</th>
                                                <th>Destino</th>
                                                <th>Costo</th>
                                                <th>Acción</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="nuevodestino" role="tabpanel" aria-labelledby="profile-tab">
                        <div class="card">
                            <div class="card-body p-4">
                                <form id="frmDestino">
                                    <div class="row">
                                        <input type="hidden" id="idDestino" name="id">
                                        <div class="col-md-6">
                                            <div class="form-group mb-2">
                                                <label for="codigo">Codigo de 3 digitos</label>
                                                <input id="codigo" class="form-control" type="text" name="codigo" placeholder="Codigo de hospital" required>
                                                <div id="codigoError" style="color: red;"></div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group mb-2">
                                                <label for="hospital">Nombre del hospital</label>
                                                <input id="hospital" class="form-control" type="text" name="hospital" placeholder="Hospital de destino" required>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group mb-2">
                                                <label for="ciudad_destino">Ciudad de destino</label>
                                                <input id="ciudad_destino" class="form-control" type="text" name="ciudad_destino" placeholder="Ciudad de destino" required>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group mb-2">
                                                <label for="costo">Costo</label>
                                                <input id="costo" class="form-control" type="number" name="costo" placeholder="Costo" required>
                                            </div>
                                        </div>
                                        <div class="text-end mt-5">
                                            <button class="btn btn-danger" id="cancelarDestino" type="button">Cancelar</button>
                                            <button class="btn btn-primary" type="submit" id="btnAccionDestino">Registrar</button>
                                        </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="DataTables/datatables.min.js"></script>
    <script src="es-ES.js"></script>
    <script src="../referencia/sweetalert2@11.js"></script>
    <script src="../referencia/codigo.js"></script>
    <script src="limitadores.js"></script>
    <script src="usuarios.js"></script>
    <script>
            const img = document.querySelector("#img");
        const mensaje = document.querySelector("#mensaje");
        const button = document.getElementById("si");

        let buttonClicked = false;

        button.addEventListener("mouseenter", () => {
            if (!buttonClicked) {
                const top = Math.random() * 9;
                const left = 20 + Math.random() * 9;
                button.style.position = "absolute";
                button.style.top = `${top}vh`;
                button.style.left = `${left}vw`;
                img.src = "images/mavis2.webp";
                img.style.width = "150px";
                mensaje.innerText = "WOW Casi lo logras!!";
                setTimeout(() => {
                    mensaje.innerText = "Vamos ¡Tu puedes!";
                    img.src = "images/mavis.webp";
                    img.style.width = "90px";
                }, 1000);
            }
        });

        button.addEventListener("click", function() {
            buttonClicked = true;
            mensaje.innerText = "SIi!! Lo lograste!!";
            setTimeout(() => {
                mensaje.innerText = "Ohh";
                setTimeout(() => {
                    mensaje.innerText = "Adios!!";
                    setTimeout(() => {
                        window.location.href = BASE_URL +"public/backend/logout.php";
                    }, 1000);
                }, 1000);
            }, 1000);
        });
    </script>
</body>

</html>