<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Autorizaciones</title>
    <link rel="shortcut icon" href="../images/icon.png" type="image/x-icon">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <!-- <link rel="stylesheet" href="styles/autorizaciones.css"> -->
    <link rel="stylesheet" href="../css/estilos.css">
    <style>
        .nav-sidebar{
            animation:none !important;
            height: 100% !important;
        }
        .form-label {
            min-width: 78px !important;
        }
        .container{
            max-width: 1452px !important;
        }
        form{
            margin-bottom: 3rem;
        }
        .modal-body {
            max-height: 400px !important;
            overflow-y: auto !important;
        }
    </style>
</head>

<body>
        <?php
            include_once "../../template/header.php";
        ?>
        <main class="main-content">
        <?php
            include_once "../../template/menu.php";
           ?>

            <div class="container mt-5">
                <h2 class="mb-4">EMISIÓN DE VALES DE PASAJES A PACIENTES REFERIDOS - POR NÚMERO DE REFERENCIA</h2>
                <!-- Lista de Autorizaciones -->
                <div class="d-flex justify-content-between mb-3">
                    <div></div>
                    <button type="button" class="btn btn-primary" onclick="window.location.href='lista_autorizaciones.php';">
                        Lista Autorizaciones
                        <i class="bi bi-search"></i>
                    </button>
                </div>
        
                <form action="generar_pdf.php" method="POST">
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label for="documento-prin" class="form-label">N° Documento</label>
                            <div class="input-group">
                                <input type="text" class="form-control" id="documento-prin">
                                <!-- Botón para abrir el modal -->
                                <button class="btn btn-outline-secondary" type="button" id="button-addon1" data-bs-toggle="modal" data-bs-target="#exampleModal">
                                    <i class="bi bi-person-fill-gear"></i>
                                </button>
        
                                <!-- Modal -->
                                <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="exampleModalLabel">Datos de los Pacientes</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <input type="text" id="search-input" class="form-control mb-3" placeholder="Buscar por nombre o documento">
                                                <!-- Tabla para mostrar los datos -->
                                                <table class="table table-striped">
                                                    <thead>
                                                        <tr>
                                                            <th scope="col">ID Paciente</th>
                                                            <th scope="col">Nombre</th>
                                                            <th scope="col">Documento</th>
                                                            <th scope="col">Acción</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="modal-data">
                                                        <!-- Los datos se insertarán aquí mediante AJAX -->
                                                    </tbody>
                                                </table>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <input type="hidden" id="id-paciente">
                        <div class="col-md-3 offset-md-1">
                            <label for="emision" class="form-label">Fecha de Emisión</label>
                            <input disabled type="text" class="form-control" id="emision">
                        </div>
                    </div>
    

        
                    <div class="row g-3 mt-3">
                        <div class="col-md-9">
                            <label for="titular" class="form-label">Titular</label>
                            <input type="text" class="form-control" id="titular" disabled>
                        </div>
                        <div class="col-md-3">
                            <label for="autogenerado" class="form-label">Autogenerado</label>
                            <input disabled type="text" class="form-control" id="autogenerado">
                        </div>
                    </div>
        
                    <div class="row g-3 mt-3">
                        <div class="col-md-4">
                            <label for="paciente" class="form-label">Paciente</label>
                            <input disabled type="text"class="form-control" id="paciente">
                        </div>
                        <div class="col-md-4">
                            <label for="documento" class="form-label">Documento</label>
                            <div class="input-group">
                                <input disabled type="text" class="form-control" style="max-width: 50px; margin-right: 10px;" id="documento-small">
                                <input disabled type="text" class="form-control"  id="documento">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label for="n-autorizacion" class="form-label">N° Autorización</label>
                            <input disabled type="text"  class="form-control" id="n-autorizacion">
                        </div>
        
                    </div>
        
                    <div class="row g-3 mt-3">
                        <div class="col-md-4">
                            <label for="fecha-nacimiento" class="form-label">Fecha Nacimiento</label>
                            <input disabled type="text"  class="form-control" id="fecha-nacimiento">
                        </div>
                        <div class="col-md-2">
                            <label for="edad" class="form-label">Edad</label>
                            <input disabled type="text"class="form-control" id="edad">
                        </div>
                        <div class="col-md-6">
                            <label for="direccion" class="form-label">Dirección</label>
                            <input disabled type="text" class="form-control" id="direccion">
                        </div>
                    </div>
        
                    <div class="row g-3 mt-3">
                        <div class="col-md-5">
                            <input type="hidden" id="id_cie">
                            <label for="condicion" class="form-label">Condición</label>
                            <div class="input-group">
                                <input disabled type="text" class="form-control" style="max-width: 50px; margin-right: 10px;" id="condicion-small">
                                <input disabled type="text" class="form-control" id="condicion">
                            </div>
                        </div>
                        <div class="col-md-5">
                            <label for="tipo-seguro" class="form-label">Tipo Seguro</label>
                            <div class="input-group">
                                <input disabled type="text" class="form-control" style="max-width: 50px; margin-right: 10px" id="tipo-seguro-small">
                                <input disabled type="text" class="form-control" id="tipo-seguro">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <label for="ubigeo" class="form-label">Ubigeo</label>
                            <input disabled type="text"  class="form-control" id="ubigeo">
                        </div>
                    </div>
        
                    <div class="blue-line"></div>
        
                    <div class="row g-3 mt-3">
                        <div class="col-md-3 d-flex align-items-center">
                            <label for="fecha_inicio_1" class="form-label me-3 text-nowrap">Fecha Inicio</label>
                            <input type="date" style="text-align: center;" class="form-control" id="fecha_inicio_1">
                        </div>
                        <div class="col-md-3 d-flex align-items-center">
                            <input disabled type="text"  class=" form-control" id="fecha_inicio_2">
                        </div>
                        <div class="col-md-3 d-flex align-items-center">
                            <label for="fecha_final_1" class="form-label me-3 text-nowrap">Fecha Final</label>
                            <input type="date" style="text-align: center;" class="form-control" id="fecha_final_1">
                        </div>
                        <div class="col-md-3 d-flex align-items-center">
                            <input disabled type="text" class=" form-control" id="fecha_final_2">
                        </div>
                    </div>
        
                    <div class="container mt-5">
                        <div class="row g-3 mt-3 justify-content-center">
                            <div class="col-md-7 d-flex align-items-center position-relative">
                                <label for="input1" class="form-label me-3 text-nowrap">1° CIE.10</label>
                                <div class="d-flex w-100">
                                    <input type="text" class="form-control" style="max-width: 70px; margin-right: 10px" id="smallInput1">
                                    <button class="btn btn-outline-secondary open-modal" style="margin-right: 10px" type="button" data-group="1">
                                        <i class="bi bi-calendar-plus"></i>
                                    </button>
                                    <input disabled type="text" class="form-control w-100" id="input1">
                                </div>
                                <div id="smallInput1-error" style="color: red; display: none; position: absolute; top: 100%; left: 50%; transform: translateX(-50%); margin-top: 5px; white-space: nowrap;">
                                    Este campo es obligatorio.
                                </div>
                            </div>
                        </div>
                    </div>
        
                    <div class="container mt-5">
                        <div class="row g-3 mt-3 justify-content-center">
                            <div class="col-md-9">
                                <label for="motivo" class="form-label text-nowrap">Motivo</label>
                                <input type="text" class="form-control w-100" id="motivo">
                            </div>
                        </div>
                        <div class="row g-3 mt-3 justify-content-center">
                            <div class="col-md-9">
                                <label for="observaciones" class="form-label text-nowrap">Observaciones</label>
                                <input type="text" class="form-control w-100" id="observaciones">
                            </div>
                        </div>
                    </div>
        
                    <div class="container mt-4">
                        <div class="row g-3 mt-3 justify-content-center">
                            <div class="col-md-2">
                                <button type="button" class="btn_b" onclick="generatePDF()">Agregar</button>
                            </div>
                            <div class="col-md-2">
                                <button type="button" class="btn_b">Salir</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        
            <!-- Modal -->
            <div class="modal fade" id="diagnosticoModal" tabindex="-1" aria-labelledby="diagnosticoModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="diagnosticoModalLabel">Diagnósticos</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <input type="text" id="searchInput" class="form-control mb-3" placeholder="Buscar por clave o descripción">
        
                            <table class="table-no-border" id="tablaAutorizaciones">
                                <thead>
                                    <tr>
                                        <th>Clave</th>
                                        <th>Descripción</th>
                                        <th>Accion</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- Los datos de la tabla se cargarán aquí -->
                                </tbody>
                            </table>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                        </div>
                    </div>
                </div>
            </div>
        </main>
        <script src="../js/console-alert.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="usuarios/DataTables/datatables.min.js"></script>
    <script src="usuarios/es-ES.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="../js/autorizaciones.js"></script>
    <script src="../js/generarPDFAutorizacion.js"></script>
    
    
</body>

</html>