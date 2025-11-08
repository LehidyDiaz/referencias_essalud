<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Emisión de Citas/Vales</title>
    
    <!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet"> -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="shortcut icon" href="../images/icon.png" type="image/x-icon">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- jQuery debe ser cargado primero -->
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>

    <!-- DataTables CSS -->
    <!-- <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.24/css/jquery.dataTables.css"> -->
     <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="../css/citas_.css">
    <link rel="stylesheet" href="../css/estilos.css">
    <style>
        .nav-sidebar {
            animation: none !important;
            height: 100% !important;
        }

        #ImagenReferencia {
            cursor: pointer;
        }

        .conttabla {
            width: fit-content;
            justify-content: flex-start;
            margin-top: 10px;
        }

        .conttabla img {
            width: 40px;
            opacity: 0.6;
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

        <div class="container mt-5 content_citas">
            <!-- Encabezado -->
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h6 class="title">EMISIÓN DE VALES DE PASAJES A PACIENTES REFERIDOS - POR NÚMERO DE REFERENCIA</h6>
                <!-- <span class="fecha"><?php echo date("l d F Y"); ?></span> -->
            </div>

            <!-- Formulario Principal -->
            <form method="POST" action="">
                <!-- Primera Fila: Nº Referencia y Fecha de Emisión -->
                <div class="row mb-2">

                    <div class="col-md-6">
                        <input type="hidden" id="id_referencias" name="id_referencias" value="">
                        <input type="hidden" id="id_paciente">
                        <input type="hidden" id="id_autorizacion">
                        <!-- <input type="text" id="id_aconpanante"> -->
                        <input type="hidden" id="costo">
                        <!-- id_paciente e referencia -->
                        <label for="nReferencia" class="form-label">Nº Referencia</label>
                        <input type="text" class="form-control no-rounded" id="nReferencia" name="nReferencia"
                            placeholder="Ingrese Nº de Referencia">
                    </div>
                    <div class="col-md-1">
                        <div class="conttabla mt-4">
                            <img src="referencia/images/tabla.png" alt="" id="ImagenReferencia">
                        </div>
                    </div>
                    <div class="col-md-5 d-flex justify-content-end align-items-end">
                        <div>
                            <label for="modoCita" class="form-label text-modo">MODO DE CITA:</label>
                            <select id="modoCita" class="form-select w-auto">
                                <option value="1" selected>Cita Única</option>
                                <option value="2">Cita Múltiple</option>
                            </select> 
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label for="fechaEmisionCita" class="form-label">Fecha de emisión</label>
                        <input type="text" class="form-control no-rounded" id="fechaEmisionCita" name="fechaEmision"
                            value="<?php date_default_timezone_set('America/Lima');
                            echo date('Y-m-d'); ?>" readonly disabled>
                    </div>
                </div>
                <div class="row mb-2">
                    <div class="col-md-9">
                        <label for="titular" class="form-label">Titular</label>
                        <input type="text" class="form-control no-rounded" id="titular" name="titular" disabled>
                    </div>
                </div>
                <div class="row mb-2">
                    <div class="col-md-9">
                        <label for="paciente" class="form-label">Paciente</label>
                        <input type="text" class="form-control no-rounded" id="paciente" name="paciente" disabled>
                    </div>
                    <div class="col-md-3">
                        <label for="numDocumento" class="form-label">Nº Documento</label>
                        <input type="text" class="form-control no-rounded" id="numDocumento" name="numDocumento"
                            disabled>
                    </div>
                </div>

                <div class="row mb-12">

                    <div class="col-md-4">
                        <label for="tipoSeguro" class="form-label">Tipo de Seguro</label>
                        <input type="text" class="form-control no-rounded" id="tipoSeguro" name="tipoSeguro" disabled>
                    </div>
                    <div class="col-md-4">
                        <label for="fechaNacimiento" class="form-label">Fecha de nacimiento</label>
                        <input type="date" class="form-control no-rounded" id="fechaNacimiento" name="fechaNacimiento"
                            disabled>
                    </div>
                    <div class="col-md-4">
                        <label for="edad" class="form-label">Edad</label>
                        <input type="number" class="form-control no-rounded" id="edad" name="edad" value="" disabled>
                    </div>
                </div>
                <!-- Línea divisoria -->
                <!-- <hr class="linea-divisoria"> -->
                <!-- Segundo Bloque -->
                <div class="row mb-2">
                    <div class="col-md-3">
                        <label for="hospitalDestino" class="form-label">ID Hospital destino</label>
                        <input type="text" class="form-control no-rounded" id="hospitalDestino" name="hospitalDestino"
                            disabled>
                    </div>
                    <div class="col-md-3">
                        <label for="detalleHospital" class="form-label">Detalle del Hospital</label>
                        <input type="text" class="form-control no-rounded" id="detalleHospital" name="detalleHospital"
                            disabled>
                    </div>
                    <div class="col-md-6">
                        <label for="detalleHospital2" class="form-label">Ubicacion del Hospital</label>
                        <input type="text" class="form-control no-rounded" id="detalleHospital2" name="detalleHospital"
                            disabled>
                    </div>
                </div>

                <div class="row mb-2">
                    <div class="col-md-1">
                        <label for="servicioOrigen" class="form-label">ID S.O</label>
                        <input type="text" class="form-control no-rounded" id="servicioOrigen" name="servicioOrigen"
                            disabled>
                    </div>
                    <div class="col-md-5">
                        <label for="detalleServicio" class="form-label">Detalle del Servicio Origen</label>
                        <input type="text" class="form-control no-rounded" id="detalleServicio" name="detalleServicio"
                            disabled>
                    </div>
                    <div class="col-md-1">
                        <label for="destino" class="form-label">ID S.D</label>
                        <input type="text" class="form-control no-rounded" id="destino" name="destino" disabled>
                    </div>
                    <div class="col-md-5">
                        <label for="destino" class="form-label">Detalle del Servicio Destino</label>
                        <input type="text" class="form-control no-rounded" id="detalleSD" name="destino" disabled>
                    </div>
                </div>

                <div class="row mb-2">
                    <div class="col-md-3">
                        <label for="tipoDocumento" class="form-label">Tipo de documento</label>
                        <input type="text" class="form-control no-rounded" id="tipoDocumento" name="tipoDocumento"
                            disabled>
                    </div>
                    <div class="col-md-6">
                        <label for="detalleDocumento" class="form-label">Detalle del Documento</label>
                        <input type="text" class="form-control no-rounded" id="detalleDocumento" name="detalleDocumento"
                            disabled>
                    </div>
                    <div class="col-md-3">
                        <label for="numDocumento2" class="form-label">Nº de Documento</label>
                        <input type="text" class="form-control no-rounded" id="numDocumento2" name="numDocumento2"
                            disabled>
                    </div>
                </div>

                <div class="row mb-5">
                    <div class="col-md-3">
                        <label for="motivoReferencia" class="form-label">Motivo de Referencia</label>
                        <input type="text" class="form-control no-rounded" id="motivoReferencia" name="motivoReferencia"
                            disabled>
                    </div>
                    <div class="col-md-3">
                        <label for="detalleMotivo" class="form-label">Detalle del Motivo</label>
                        <input type="text" class="form-control no-rounded" id="detalleMotivo" name="detalleMotivo"
                            disabled>
                    </div>
                    <div class="col-md-3">
                        <label for="nReferencia2" class="form-label">Nº de Referencia</label>
                        <input type="text" class="form-control no-rounded" id="nReferencia2" name="nReferencia2"
                            disabled>
                    </div>
                    <div class="col-md-3 ">
                        <label for="fechaReferencia" class="form-label">Fecha de referencia</label>
                        <input type="date" class="form-control no-rounded" id="fechaReferencia" name="fechaReferencia"
                            disabled>
                    </div>
                </div>
                <div class="content-add-num d-flex align-items-center">
                    <button type="button" id="agregarCitaBloque" class="btn_b_add"><i class="ri-function-add-fill"></i>Agregar Cita</button><span id="contadorCitas" class="ms-2 fw-bold">TOTAL: 1</span>
                </div>
                <!-- <div class="mb-3">
                    <label for="modoCita" class="form-label fw-bold">Modo de Cita:</label>
                    <select id="modoCita" class="form-select w-auto">
                        <option value="1" selected>Cita Única</option>
                        <option value="2">Cita Múltiple</option>
                    </select>
                </div> -->

                <hr class="linea-divisoria">  

                

            
                <div class="bloque-cita" data-index="0" data-cita-numero="1">


<!-- Nuestro modal para las referencias -->
    <div class="modal fade" id="refe" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Referencias Registradas</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" style="width: 100%;">
                    <!-- Tabla -->
                    <table class="table table-striped align-middle pt-3" id="tablaReferencias" style="width: 100%;">
                        <thead>
                            <tr>
                                <th scope="col">N° Referencia</th>
                                <th scope="col">Nombre</th>
                                <th scope="col">Fecha Referencia</th>
                                <th scope="col">Fecha Nacimiento</th>
                                <th scope="col">Edad Paciente</th>
                                <th scope="col">Documento</th>
                                <th scope="col" style="width: 120px;">Acción</th>
                            </tr>
                        </thead>
                        <tbody>

                        </tbody>
                    </table>
                </div>
                <div class="modal-footer d-flex mr-4">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>


<div class="modal fade" id="modalAconpanante" tabindex="-1" aria-labelledby="modalAconpanante"
            aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Seleccionar Acompañante</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <!-- Contenido del modal -->
                        <div class="contenedores">
                            <ul class="nav nav-tabs" id="myTab" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link active" id="home-tab" data-bs-toggle="tab"
                                        data-bs-target="#listaProducto" type="button" role="tab"
                                        aria-controls="listaProducto" aria-selected="true">Acompañantes</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="profile-tab2" data-bs-toggle="tab"
                                        data-bs-target="#nuevoProducto" type="button" role="tab"
                                        aria-controls="nuevoProducto" aria-selected="false">Nuevo</button>
                                </li>
                            </ul>
                            <div class="tab-content" id="myTabContent">
                                <div class="tab-pane fade show active" id="listaProducto" role="tabpanel"
                                    aria-labelledby="home-tab">
                                    <div class="card">
                                        <div class="card-body">
                                            <div class="table-responsive">
                                                <table
                                                    class="table table-bordered table-striped table-hover text-center"
                                                    style="width: 100%;" id="tblUsuarios">
                                                    <thead>
                                                        <tr>
                                                            <th>DNI</th>
                                                            <th>NOMBRES</th>
                                                            <th>F. Nacimiento</th>
                                                            <th>Opción</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php
                                                        include 'referencia/conexion.php';
                                                        $sql = "SELECT * FROM aconpanante";
                                                        $result = $conn->query($sql);
                                                        if ($result->num_rows > 0) {
                                                            while ($row = $result->fetch_assoc()) {
                                                                echo "<tr>";
                                                                echo "<td>" . htmlspecialchars($row['n_documento']) . "</td>";
                                                                echo "<td>" . htmlspecialchars($row['nombre']) . "</td>";
                                                                echo "<td>" . htmlspecialchars($row['f_nacimiento']) . "</td>";
                                                                echo '<td> 
                                                                <button type="button" class="btn-select-aconpanante btn btn-sm btn-success btn-select" data-id="' . htmlspecialchars($row['id_aconpanante']) . '"> 
                                                                    <i class="fas fa-check"></i> Seleccionar 
                                                                </button> 
                                                                </td>';
                                                                echo "</tr>";
                                                            }
                                                        } else {
                                                            echo "<tr><td colspan='3' class='text-center'>No hay servicios disponibles</td></tr>";
                                                        }
                                                        $conn->close();
                                                        ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="nuevoProducto" role="tabpanel"
                                    aria-labelledby="profile-tab2">
                                    <div class="card">
                                        <div class="card-body p-4">
                                            <form id="frmRegistro">
                                                <div class="row">

                                                    <div class="row mb-3">
                                                        <div class="col-md-12">
                                                            <div class="row">
                                                                <div class="col-md-4">
                                                                    <div class="form-group mb-2">
                                                                        <label for="n_documento">Nº
                                                                            Documento</label>
                                                                        <input id="n_documento" class="form-control"
                                                                            type="text" name="n_documento">
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-8">
                                                                    <div class="form-group mb-2">
                                                                        <label for="nombre">NOMBRES</label>
                                                                        <input id="nombre" class="form-control"
                                                                            type="text" name="nombre">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="row mb-3">
                                                        <div class="col-md-12">
                                                            <div class="row">
                                                                <div class="col-md-4">
                                                                    <div class="form-group mb-2">
                                                                        <label for="fecha_nacimiento">Fecha de
                                                                            nacimiento</label>
                                                                        <input id="fecha_nacimiento"
                                                                            class="form-control" type="date"
                                                                            name="fecha_nacimiento" required>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <div class="form-group">
                                                                        <label for="sexo">SEXO</label>
                                                                        <select name="sexo" id="sexo"
                                                                            class="form-select">
                                                                            <option value="MASCULINO">MASCULINO
                                                                            </option>
                                                                            <option value="FEMENINI">FEMENINO
                                                                            </option>
                                                                        </select>
                                                                        <div id="sexoError" style="color: red;">
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <div class="form-group mb-2">
                                                                        <label for="telefono">Telefono</label>
                                                                        <input id="telefono" class="form-control"
                                                                            type="number" name="telefono" required>
                                                                        <div id="telefonoError" style="color: red;">
                                                                        </div>
                                                                    </div>
                                                                </div>

                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="row mb-3">
                                                        <div class="col-md-12">
                                                            <div class="row">
                                                                <div class="col-md-12">
                                                                    <div class="form-group">
                                                                        <label for="direccion">Dirección</label>
                                                                        <input type="text" class="form-control"
                                                                            name="dirección" id="direccion" required>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="row mb-3">
                                                        <div class="col-md-12">
                                                            <div class="row">
                                                                <div class="col-md-12">
                                                                    <div class="form-group">
                                                                        <label for="r_direccion">Referencia
                                                                            Direccion</label>
                                                                        <input id="r_direccion" class="form-control"
                                                                            type="text" name="r_direccion">
                                                                        <!-- <div id="usuarioError" style="color: red;"></div> -->
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="row mb-3">
                                                        <div class="col-md-12">
                                                            <div class="row">
                                                                <div class="col-md-12">
                                                                    <div class="row">
                                                                        <div class="col-md-2">
                                                                            <label for="condicion"
                                                                                class="form-label">Condición</label>
                                                                            <input type="number"
                                                                                class="form-control mb-2"
                                                                                id="codigo_condicion" min="0">
                                                                            <input type="hidden" id="id_condicion">
                                                                        </div>
                                                                        <div class="col-md-1 img_tabla mAconpanante">
                                                                            <img src="referencia/images/tabla.png"
                                                                                alt="" id="ImagenServices1Condicion">
                                                                        </div>
                                                                        <div class="col-md-9">
                                                                            <input type="text"
                                                                                class="form-control mb-2 condicionAconpanante"
                                                                                id="nombre_condicion" disabled>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="row mb-3">
                                                        <div class="col-md-12">
                                                            <div class="row">
                                                                <div class="col-md-2">
                                                                    <input type="hidden" id="ubicacion_id">
                                                                    <label for="ubigeo"
                                                                        class="form-label">UBIGEO</label>
                                                                    <input type="text" class="form-control mb-2"
                                                                        id="ubigeo" maxlength="6">
                                                                </div>
                                                                <div class="col-md-1 img_tabla mAconpanante">
                                                                    <img src="referencia/images/tabla.png" alt=""
                                                                        id="ImagenServices1UBIGEO">
                                                                </div>
                                                                <div class="col-md-9">
                                                                    <input type="text"
                                                                        class="form-control mb-2 aconpananteUbigeo"
                                                                        id="Nubigeo_completo" disabled>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-12">
                                                        <button class="btn_b" id="guardarAcompanante">Guardar</button>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                    </div>
                </div>
            </div>
        </div>




                    <div class="row align-items-center mb-2">
                        <h5 class="mb-3 text-title-cita-content fs-4 d-flex align-items-center gap-1">
                            <i class="ri-sticky-note-add-fill"></i>
                            <span class="fw-bold">CITA Nº1</span>
                        </h5>

                        <div class="col-md-3">
                            <label class="form-label">Nº Pasajes</label>
                            <select name="m_pasajes" class="form-select n_pasajes">
                                <option value="1" selected>1</option>
                                <option value="2">2</option>
                            </select>
                        </div>
                        <div class="col-md-9 detalle-autorizacion" style="display: none;">
                            <label class="form-label">Detalles de la autorización</label>
                            <input type="text" name="detallesAutorizacion" class="form-control detallesAutorizacion"
                                disabled>
                        </div>
                    </div>

                    <div class="row mb-2">
                        <div class="col-md-4">
                            <input type="hidden" class="id_aconpanante">
                            <label class="form-label">DNI del Acompañante</label>
                            <input type="text" class="form-control detalleAcompanante" disabled>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Nombre Acompañante</label>
                            <input type="text" class="form-control acompanante" disabled>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">F. Nacimiento</label>
                            <input type="text" class="form-control f_nacimiento" disabled>
                        </div>
                        <div class="col-md-1">
                            <label class="form-label">Edad</label>
                            <input type="text" class="form-control edadAcompanante" disabled>
                        </div>
                        <div class="col-md-1 img_tabla">
                            <img class="btn_aconpananteSelect" src="referencia/images/tabla.png" alt="" data-bs-toggle="modal" data-bs-target="#modalAconpanante">
                        </div>
                    </div>

                    <div class="row mb-2">
                        <div class="col-md-4">
                            <label class="form-label">Fecha Cita</label>
                            <input type="date" class="form-control fechaCita datepicker">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Hora Cita</label>
                            <input type="time" class="form-control horaCita">
                        </div>
                    </div>

                    <div class="row mb-2">
                        <div class="col-12">
                            <label class="form-label">Observaciones</label>
                            <textarea class="form-control observaciones"></textarea>
                        </div>
                    </div>

                </div>

                <hr class="linea-divisoria">
                <div id="contenedorCitas"></div>

                <!-- <div class="row mb-2">
                    <div class="col-md-1 d-flex justify-content-center align-items-center">
                        <div class="content-plus d-flex justify-content-center align-items-center">
                            <i class="bi bi-plus fs-1 text-white m-0"></i>
                        </div>
                    </div>
                </div> -->

                <div class="d-flex justify-content-between mt-4 content_button">
                    <button type="button" class="btn_b" id="agregar">Agregar</button>
                    <button type="button" class="btn_b" id="actualizar">Actualizar</button>
                    <button type="button" class="btn_b" id="eliminar">Eliminar</button>
                    <button type="reset" class="btn_b">Limpiar</button>
                    <button type="button" class="btn_b" id="regresar">Regresar</button>
                </div>
            </form>
        </div>
       
        <!-- Nuestro modal para buscar ubigeo -->
        <div class="modal fade" id="exampleModalUBIGEO" tabindex="-1" aria-labelledby="exampleModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-lg ">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">UBIGEO</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body overflow-auto" style="max-height: 400px;">
                        <!-- Tabla -->
                        <table class="table table-striped align-middle" id="tablaServicios1">
                            <thead>
                                <tr>
                                    <th scope="col">Código</th>
                                    <th scope="col">Departamento</th>
                                    <th scope="col">Provincia</th>
                                    <th scope="col">Distrito</th>
                                    <th scope="col" style="width: 120px;">Acción</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                include 'referencia/conexion.php';
                                $sql = "SELECT * FROM ubicaciones";
                                $result = $conn->query($sql);
                                if ($result->num_rows > 0) {
                                    while ($row = $result->fetch_assoc()) {
                                        echo "<tr>";
                                        echo "<td>" . htmlspecialchars($row['ubigeo']) . "</td>";
                                        echo "<td>" . htmlspecialchars($row['departamento']) . "</td>";
                                        echo "<td>" . htmlspecialchars($row['provincia']) . "</td>";
                                        echo "<td>" . htmlspecialchars($row['distrito']) . "</td>";

                                        echo '<td> 
                                        <button class="btn btn-sm btn-success btn-select" onclick="seleccionarubigeo(\''
                                            . htmlspecialchars($row['ubigeo']) . '\', \''
                                            . htmlspecialchars($row['departamento']) . '\', \''
                                            . htmlspecialchars($row['provincia']) . '\', \''
                                            . htmlspecialchars($row['distrito']) . '\', \''
                                            . htmlspecialchars($row['id']) . '\')"> 
                                            <i class="fas fa-check"></i> Seleccionar 
                                        </button> 
                                        </td>';
                                        echo "</tr>";
                                    }
                                } else {
                                    echo "<tr><td colspan='3' class='text-center'>No hay servicios disponibles</td></tr>";
                                }
                                $conn->close();
                                ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="modal-footer d-flex justify-content-between">
                        <input type="text" id="buscador1" class="form-control w-50" placeholder="Buscar..."
                            onkeyup="filtrarTabla('tablaServicios1', 'buscador1')" />
                        <button type="button" class="btn btn-secondary btn-cancel"
                            data-bs-dismiss="modal">Cerrar</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal fade" id="exampleModalCondicion" tabindex="-1" aria-labelledby="exampleModalCondicionLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalCondicionLabel">Condición</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body overflow-auto" style="max-height: 400px;">
                        <!-- Tabla -->
                        <table class="table table-striped align-middle" id="tablaCondicion">
                            <thead>
                                <tr>
                                    <th scope="col">Código</th>
                                    <th scope="col">Nombre</th>
                                    <th scope="col" style="width: 120px;">Acción</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                // Conexión a la base de datos
                                include 'referencia/conexion.php';
                                $sql = "SELECT * FROM condicion ORDER BY codigo ASC";
                                $result = $conn->query($sql);
                                if ($result->num_rows > 0) {
                                    while ($row = $result->fetch_assoc()) {
                                        echo "<tr>";
                                        echo "<td>" . htmlspecialchars($row['codigo']) . "</td>";
                                        echo "<td>" . htmlspecialchars($row['nombre_condicion']) . "</td>";
                                        echo '<td> 
            <button class="btn btn-sm btn-success btn-select" onclick="seleccionarCondicion(\''
                                            . htmlspecialchars($row['codigo']) . '\', \''
                                            . htmlspecialchars($row['nombre_condicion']) . '\', \''
                                            . htmlspecialchars($row['id_condicion']) . '\')"> 
                <i class="fas fa-check"></i> Seleccionar 
            </button> 
        </td>';
                                        echo "</tr>";
                                    }
                                } else {
                                    echo "<tr><td colspan='3' class='text-center'>No hay condiciones disponibles</td></tr>";
                                }
                                $conn->close();
                                ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="modal-footer d-flex justify-content-between">
                        <input type="text" id="buscadorCondicion" class="form-control w-50" placeholder="Buscar..."
                            onkeyup="filtrarTabla('tablaCondicion', 'buscadorCondicion')" />
                        <button type="button" class="btn btn-secondary btn-cancel"
                            data-bs-dismiss="modal">Cerrar</button>
                    </div>
                </div>
            </div>
        </div>
    </main>
    <!-- Nuestro modal para las referencias -->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Cargar jQuery solo una vez -->
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>

    <!-- Cargar DataTables -->
    <!-- <script type="text/javascript" charset="utf8"
        src="https://cdn.datatables.net/1.10.24/js/jquery.dataTables.js"></script> -->
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

    <!-- Cargar otros scripts -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- <script src="../js/citasEmicion.js"></script>
    <script src="../js/citas.js"></script>
    <script src="../js/codigo.js"></script> -->
    <span> </span>

    <!-- script esclusivo para el databable -->
    <script>
        $(document).ready(function () {
            $('#tblUsuarios').DataTable({
                "paging": true,
                "lengthChange": true,
                "searching": true,
                "ordering": true,
                "info": true,
                "autoWidth": false,
                "language": {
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
                }
            });
        });
    </script>
    <script>
        const contenedorCitas = document.getElementById("contenedorCitas");
        const agregarCitaBloque = document.getElementById("agregarCitaBloque");
        let bloqueActivo = null;
        let indexCita = 0;
        let totalCitas = 1;
        const selectorModo = document.getElementById("modoCita");
        agregarCitaBloque.disabled = true;

        selectorModo.addEventListener("change", function () {
            const valorSeleccionado = this.value;

            if (valorSeleccionado === "2") {
                // CONFIRMAR cambio a MÚLTIPLE que es el value=2
                Swal.fire({
                    title: '¿Activar modo múltiple?',
                    text: 'Esto te permitirá agregar más de una cita para el mismo paciente.',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Sí, activar',
                    cancelButtonText: 'Cancelar',
                    customClass: {
                        confirmButton: 'button-confirm',
                        cancelButton: 'button-cancel'
                    },
                    buttonsStyling: false
                }).then((result) => {
                    if (result.isConfirmed) {
                        // console.log("Modo múltiple activado"+ agregarCitaBloque);
                        agregarCitaBloque.disabled = false;
                    } else {
                        selectorModo.value = "1"; // Revertir si cancela
                    }
                });
            } else if (valorSeleccionado === "1") {
                // CONFIRMAR cambio a ÚNICA y un aviso que se eliminarán bloques para que se entiendaaa
                Swal.fire({
                    title: '¿Volver a cita única?',
                    text: 'Se eliminarán todas las citas múltiples registradas.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Sí, continuar',
                    cancelButtonText: 'Cancelar',
                    customClass: {
                        confirmButton: 'button-confirm',
                        cancelButton: 'button-cancel'
                    },
                    buttonsStyling: false
                }).then((result) => {
                    if (result.isConfirmed) {
                        agregarCitaBloque.disabled = true;

                        document.querySelectorAll(".bloque-cita").forEach((bloque, i) => {
                            if (i !== 0) {
                                bloque.remove();
                            } else {
                                bloque.querySelectorAll("input, select, textarea").forEach(el => {
                                    if (el.type !== "hidden") el.value = "";
                                });

                                bloque.setAttribute("data-index", Date.now());
                                bloque.setAttribute("data-cita-numero", "1");

                                const titulo = bloque.querySelector("h5");
                                if (titulo) {
                                    titulo.innerHTML = `
                                        <i class="ri-sticky-note-add-fill"></i>
                                        <span class="fw-bold">CITA Nº1</span>
                                    `;
                                }
                            }
                        });

                        reordenarBloques();
                        actualizarContador();
                    } else {
                        selectorModo.value = "2"; // Revertir si cancela
                    }
                });
            }
        });


        agregarCitaBloque.addEventListener("click", function () {
            agregarNuevoBloqueCita();
        });


        // agregarCitaBloque.addEventListener("click", () => {
        //     const plantilla = document.querySelector(".bloque-cita").cloneNode(true);
        //     plantilla.setAttribute("data-index", indexCita++);
        //     contenedorCitas.appendChild(plantilla);
        // });
        function agregarNuevoBloqueCita() {
            event.preventDefault();

            const totalActual = document.querySelectorAll(".bloque-cita").length;

            if (totalActual >= 10) {
                Swal.fire({
                    icon: 'info',
                    title: 'Límite alcanzado',
                    text: 'Solo se permiten hasta maximo 10 citas.',
                    confirmButtonText: 'Entendido',
                    customClass: {
                        confirmButton: 'button-confirm'
                    },
                    buttonsStyling: false
                });
                return;
            }

            totalCitas++;
            actualizarContador();

            const contenedor = document.getElementById("contenedorCitas");
            const index = Date.now(); // identificador único

            // Crear contenedor completo del bloque
            const bloqueCompleto = document.createElement("div");
            bloqueCompleto.classList.add("bloque-cita");
            bloqueCompleto.setAttribute("data-index", index);
            bloqueCompleto.setAttribute("data-cita-numero", totalCitas);

            bloqueCompleto.innerHTML = `
                
                <div class="contenido-bloque">
                    <div class="row align-items-center mb-2">
                        <h5 class="mb-3 text-title-cita-content fs-4 d-flex align-items-center gap-1">
                            <i class="ri-sticky-note-add-fill"></i>
                            <span class="fw-bold">CITA Nº${totalCitas}</span>
                        </h5>
                        
                        <div class="col-md-3">
                            <label class="form-label">Nº Pasajes</label>
                            <select class="form-select n_pasajes">
                                <option value="1" selected>1</option>
                                <option value="2">2</option>
                            </select>
                        </div>
                        <div class="col-md-9 detalle-autorizacion" style="display: none;" >
                            <label class="form-label">Detalles de la autorización</label>
                            <input type="text" class="form-control detallesAutorizacion" disabled>
                        </div>
                    </div>

                    <div class="row mb-2">
                        <div class="col-md-4">
                            <input type="hidden" class="id_aconpanante">
                            <label class="form-label">DNI del Acompañante</label>
                            <input type="text" class="form-control no-rounded detalleAcompanante" disabled>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Nombre Acompañante</label>
                            <input type="text" class="form-control no-rounded acompanante" disabled>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">F. Nacimiento</label>
                            <input type="text" class="form-control no-rounded f_nacimiento" disabled>
                        </div>
                        <div class="col-md-1">
                            <label class="form-label">Edad</label>
                            <input type="text" class="form-control no-rounded edadAcompanante" disabled>
                        </div>
                        <div class="col-md-1 img_tabla">
                            <img class="btn_aconpananteSelect" src="referencia/images/tabla.png" alt="" data-bs-toggle="modal" data-bs-target="#modalAconpanante">
                        </div>
                    </div>

                    <div class="row mb-2">
                        <div class="col-md-4">
                            <label class="form-label">Fecha Cita</label>
                            <input type="date" class="form-control no-rounded fechaCita datepicker">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Hora Cita</label>
                            <input type="time" class="form-control no-rounded horaCita">
                        </div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-12">
                            <label class="form-label">Observaciones</label>
                            <textarea class="form-control no-rounded observaciones"></textarea>
                        </div>
                    </div>

                    <button class="btn btn-danger btn-sm eliminar-bloque">Eliminar este bloque</button>
                </div>
                <hr class="linea-divisoria">
            `;
            contenedor.appendChild(bloqueCompleto);
            ajustarPasajesPorEdad(bloqueCompleto);
        };

        // document.getElementById("contenedorCitas").addEventListener("click", function (e) {
        //     if (e.target.classList.contains("eliminar-bloque")) {
        //         const bloque = e.target.closest(".bloque-cita");
        //         bloque.remove();
        //         reordenarBloques(); 
        //         actualizarContador();
            
        //     }
        // });
        document.getElementById("contenedorCitas").addEventListener("click", function (e) {
            if (e.target.classList.contains("eliminar-bloque")) {
                const bloque = e.target.closest(".bloque-cita");

                Swal.fire({
                    title: '¿Eliminar este bloque?',
                    text: 'Esta acción no se puede deshacer.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Sí, eliminar',
                    cancelButtonText: 'Cancelar',
                    customClass: {
                        confirmButton: 'button-confirm',
                        cancelButton: 'button-cancel'
                    },
                    buttonsStyling: false
                }).then((result) => {
                    if (result.isConfirmed) {
                        bloque.remove();
                        reordenarBloques();
                        actualizarContador();
                    }
                });
            }
        });

        
        function actualizarContador() {
            document.getElementById("contadorCitas").textContent = `TOTAL: ${totalCitas}`;
        }
        

        function reordenarBloques() {
            const bloques = document.querySelectorAll(".bloque-cita");
            
            bloques.forEach((bloque, index) => {
                const nuevoNumero = index + 1;
                
                // Actualizar visualmente
                bloque.setAttribute("data-cita-numero", nuevoNumero);
                
                const titulo = bloque.querySelector("h5");
                if (titulo) {
                    titulo.innerHTML = `<i class="ri-sticky-note-add-fill"></i>
                            <span class="fw-bold">CITA Nº${nuevoNumero}</span>`;
                }
            });
            
            // Recalcular el total real
            totalCitas = bloques.length;
        }
        
        
        window.addEventListener("DOMContentLoaded", () => {
            const primerBloque = document.querySelector(".bloque-cita[data-index='0']");
            if (primerBloque) {
                primerBloque.setAttribute("data-index", Date.now()); // le da su data-index único para los modales
            }
        });
        //bloque para limitar la eleccion de fechas
        const hoy = new Date();
        const yyyy = hoy.getFullYear();
        const mm = String(hoy.getMonth() + 1).padStart(2, '0');
        const dd = String(hoy.getDate()).padStart(2, '0');
        const fechaMinima = `${yyyy}-${mm}-${dd}`;

        document.querySelectorAll('.fechaCita').forEach(input => {
            input.min = fechaMinima;

            input.addEventListener('input', () => {
            // Solo ejecutar si el valor del input es una fecha válida completa
            if (input.value && input.checkValidity()) {
                if (input.value < fechaMinima) {
                Swal.fire({
                    title: "Fecha inválida",
                    text: "No puedes seleccionar una fecha anterior a hoy.",
                    icon: "warning",
                    timer: 3000,
                    timerProgressBar: true,
                    confirmButtonText: "Aceptar",
                    customClass: {
                        popup: "content-modal-bt",
                        title: "titulo-modal",
                        content: "my-swal-content",
                        confirmButton: "button-modal-bt",
                    }
                });

                input.value = "";
                input.classList.add("invalido");
                } else {
                input.classList.remove("invalido");
                }
            }
            });
        });

        </script>
             <script src="../js/console-alert.js"></script>           
             <script src="../js/citasEmicion.js"></script>
             <script src="../js/citas.js"></script>
             <script src="../js/codigo.js"></script>
            </body>
            
            </html>
        </body>
        
        </html>