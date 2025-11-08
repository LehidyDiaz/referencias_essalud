<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="shortcut icon" href="../images/icon.png" type="image/x-icon">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <title>Agrupar Vales - EsSalud</title>
    <link rel="stylesheet" href="../css/estilos.css">
    <style>
        .nav-sidebar {
            animation: none !important;
            height: 110% !important;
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
        <div class="container mt-4 mb-5 conten_form">
            <div class=" form-container">
                <div class="form-header mb-3">
                    <h2 class="form-title text-start">AGRUPAR VALES</h2>
                </div>
                <form class="container my-4 form_container">
                    <div class="row mb-3">
                        <div class="col-md-8">

                            <input type="hidden" id="id_cita" name="id_cita" value="">
                            <input type="hidden" id="agrupado" name="agrupado" value="">
                            <!-- Nº de DNI -->
                            <label for="n_pasaje" class="form-label">Nº Pasajes</label>
                            <input type="number" name="n_pasaje" class="form-control mb-2" id="n_pasaje" min="0">

                            <div class="row">
                                <div class="col-md-2">
                                    <label for="mes" class="form-label">Nº Relación</label>
                                    <input type="number" class="form-control mb-2" id="mes" min="0" max="12">
                                </div>
                                <div class="col-md-3">
                                    <input type="text" class="form-control mb-2" id="nombre_mes" disabled>
                                </div>
                                <div class="col-md-4">

                                    <input type="text" class="form-control mb-2" id="anio_relacion" name="anio">
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4 d-flex justify-content-center align-items-center">
                            <img src="../images/logoMain.png" alt="EsSalud Logo" class="img-fluid"
                                style="max-width: 190px;">
                        </div>
                    </div>

                    <!-- Campo de Apellidos y Nombres -->
                    <div class="row mb-3">
                        <div class="col-12">
                            <label for="nombre_paciente" class="form-label">Nombres del Paciente</label>
                            <input type="text" class="form-control mb-2" id="nombre_paciente" disabled>
                            <!-- <input type="hidden" id="id_paciente"> -->
                        </div>
                    </div>

                    <!-- Fecha de nacimiento y Teléfono -->
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label for="h_clinica" class="form-label">H. Clinica</label>
                            <input type="number" class="form-control mb-2" id="h_clinica" disabled>
                        </div>
                        <div class="col-md-4">
                            <label for="t_documento" class="form-label">Tipo Documento</label>
                            <input type="text" class="form-control mb-2" id="t_documento" disabled>
                        </div>
                        <div class="col-md-4">
                            <label for="n_documento" class="form-label">Nº Documento</label>
                            <input type="number" class="form-control mb-2" id="n_documento" disabled>
                        </div>
                    </div>

                    <!-- destino -->
                    <div class="row mb-3">
                        <div class="col-md-1">
                            <label for="id_destino" class="form-label">Destino</label>
                            <input type="number" class="form-control mb-2" id="id_destino" min="0" disabled>
                        </div>
                        <div class="col-md-6">
                            <input type="text" class="form-control mb-2" id="nombre_destino" disabled>
                        </div>
                        <div class="col-md-5">
                            <input type="text" class="form-control mb-2" id="ubicacion" disabled>
                        </div>
                    </div>
                    <!-- servicio -->
                    <div class="row mb-3">
                        <div class="col-md-1">
                            <label for="n_servicioDes" class="form-label">Servicio</label>
                            <input type="text" class="form-control mb-2" id="n_servicioDes" min="0" disabled>
                        </div>
                        <div class="col-md-11">
                            <input type="text" class="form-control mb-2" id="nombre_servicioDes" disabled>
                        </div>
                    </div>

                    <!-- Dirección y Referencia -->
                    <div class="row mb-3">
                        <div class="col-4">
                            <label for="n_referencia" class="form-label">Nº Referencia</label>
                            <input type="text" class="form-control mb-2" id="n_referencia" disabled>
                        </div>
                        <div class="col-4">
                            <label for="f_referencia" class="form-label">Fecha Referencia</label>
                            <input type="text" class="form-control mb-2" id="f_referencia" disabled>
                        </div>
                        <div class="col-4">
                            <label for="precio" class="form-label">Precio</label>
                            <div class="d-flex align-items-center">
                                <p class="mb-0">S/.</p>
                                <input type="text" class="form-control ms-2" id="precio" disabled>
                            </div>
                        </div>
                    </div>
                    <!-- observacion -->
                    <div class="row mb-3">
                        <!-- Input de Observación -->
                        <div class="col-10">
                            <label for="observacion" class="form-label">Observación</label>
                            <input type="text" class="form-control mb-2" id="observacion" disabled>

                            <!-- Inputs adicionales -->
                            <div class="row">
                                <div class="col-6">
                                    <label for="f_atencion" class="form-label">Fecha Atención</label>
                                    <input type="text" class="form-control" id="f_atencion" disabled>
                                </div>
                                <div class="col-6">
                                    <label for="h_atencion" class="form-label">Hora Atención</label>
                                    <input type="text" class="form-control" id="h_atencion" disabled>
                                </div>
                            </div>
                        </div>

                        <!-- Cant. Pasajes ocupa las 2 filas -->
                        <div class="col-md-2">
                            <label for="can_pasajes" class="form-label">Cant. Pasajes</label>
                            <input type="text" class="form-control mb-2 py-5" id="can_pasajes" disabled>
                        </div>
                    </div>

                    <!-- Procesos Creo xd-->
                    <div class="row mb-3">
                        <!-- <div class="col-md-4">
                            <label for="distrito" class="form-label">Usuario</label>
                            <input type="text" class="form-control mb-2" id="s">
                        </div> -->
                        <!-- <div class="col-md-5">
                            <label for="provincia" class="form-label">Fecha de proceso</label>
                            <input type="date" class="form-control mb-2" id="f_proceso" disabled>
                        </div>
                        <div class="col-md-5">
                            <label for="provincia" class="form-label">Hora de proceso</label>
                            <input type="time" class="form-control mb-2" id="h_proceso" disabled>
                        </div> -->
                    </div>

                    <!-- Botones de acción -->
                    <div class="d-flex justify-content-between mt-4">
                        <button type="button" class="btn_b" id="agrupar">Agrupar</button>
                        <!-- <button type="button" class="btn_b" id="desagrupar">Desagrupar</button> -->
                        <button type="button" class="btn_b" id="limpiar">Limpiar</button>
                        <button type="button" class="btn_b" id="regresar">Regresar</button>
                    </div>
                </form>

            </div>
        </div>
    </main>





    </main>
    <script src="../js/console-alert.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- CDN de SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script src="../js/agruparVales.js"></script>
    <script src="../js/codigo.js"></script>
</body>

</html>