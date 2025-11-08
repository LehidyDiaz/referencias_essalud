<?php
//include($_SERVER['DOCUMENT_ROOT'] . '/Essalud/config/config.php');
// URL_SITE = "http://localhost/Essalud/";
// include($_SERVER['DOCUMENT_ROOT'] . '/Essalud/public/backend/validacion.php');
require_once __DIR__ . '/../public/backend/validacion.php';

?>

<head>
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.5.0/fonts/remixicon.css" rel="stylesheet" />
    <style>
        i {
            font-size: 20px;
            margin-right: 10px;
        }
    </style>
</head>

<div class="conten" id="content_link">
    <nav class="nav-sidebar">

        <br>
        <div class="nav-title">NAVEGACIÓN</div>
        <br>


        <ul class="nav-menu list-unstyled ps-0">
            <li class="nav-item">
                <a href="<?php echo URL_SITE . 'public/index.php' ?>" class="link"><i class="ri-home-3-line"></i>Inicio</a>
            </li>
            <li class="nav-item">
                <a href="<?php echo URL_SITE . 'public/modules/usuarios_general.php' ?>" class="link"><i
                        class="ri-file-edit-line"></i>Registro de personas naturales</a>
            </li>
            <li class="nav-item">
                <a href="<?php echo URL_SITE . 'public/modules/referencia/index.php' ?>" class="link"><i
                        class="ri-stack-line"></i>Referencias</a>
            </li>

            <li class="mb-1 nav-item">
                <button class="btn-despegable btn btn-toggle align-items-center rounded collapsed nav-item"
                    data-bs-toggle="collapse" data-bs-target="#home-collapseGenerarCita" aria-expanded="true">
                    <i class="ri-building-line"></i>Cita de emisión de pasajes/vales
                </button>
                <div class="collapse conten_link" id="home-collapseGenerarCita">
                    <ul class="btn-toggle-nav list-unstyled fw-normal pb-1 small fondo_link">
                        <li><a href="<?php echo URL_SITE . 'public/modules/citas_emicion.php' ?>"
                                class="link-dark sub_menu link"><i class="ri-edit-line"></i>Generar cita/vale</a></li>
                        <li><a href="<?php echo URL_SITE . 'public/modules/registros_citas.php' ?>"
                                class="link-dark sub_menu link"><i class="ri-file-text-line"></i> Ver registros de vales</a>
                        </li>
                    </ul>
                </div>
            </li>

            <li class="mb-1 nav-item">
                <button class="btn-despegable btn btn-toggle align-items-center rounded collapsed nav-item"
                    data-bs-toggle="collapse" data-bs-target="#home-collapse" aria-expanded="true">
                    <i class="ri-links-line"></i>Agrupación de Vales
                </button>
                <div class="collapse conten_link" id="home-collapse">
                    <ul class="btn-toggle-nav list-unstyled fw-normal pb-1 small fondo_link">


                        <li><a href="<?php echo URL_SITE . 'public/modules/agruparVales.php' ?>"
                                class="link-dark sub_menu link">Agrupal Vales</a></li>

                        <li><a href="<?php echo URL_SITE . 'public/modules/desagruparVales.php' ?>"
                                class="link-dark sub_menu link">Desagrupar Vales</a></li>

                        <li><a href="<?php echo URL_SITE . 'public/modules/cierreMensual.php' ?>"
                                class="link-dark sub_menu link">Cierre Consilación Mensual</a></li>
                        <li><a href="<?php echo URL_SITE . 'public/modules/verloLosValesAgrupados.php' ?>"
                                class="link-dark sub_menu link">Ver Vales Agrupados</a></li>
                        <li><a href="<?php echo URL_SITE . 'public/modules/verlosLosValesDesagrupados.php' ?>"
                                class="link-dark sub_menu link">Ver Vales Desagrupados</a></li>
                    </ul>
                </div>
            </li>

            <?php if ($_SESSION['id_roles'] == 1): ?>
                <li class="nav-item">
                    <a href="<?php echo URL_SITE . 'public/modules/autorizaciones.php' ?>" class="link"><i
                            class="ri-file-text-line"></i>Autorizaciones</a>
                </li>
            <?php endif; ?>
            <!-- <li class="nav-item">
                <a href="<?php echo URL_SITE . 'public/modules/citas_emicion.php' ?>">Cita de emisión de pasajes</a>
            </li> -->
            

            <li class="mb-1 nav-item">
                <button class="btn-despegable btn btn-toggle align-items-center rounded collapsed nav-item"
                    data-bs-toggle="collapse" data-bs-target="#home-collapseRE" aria-expanded="true">
                    <i class="ri-links-line"></i>Reportes
                </button>
                <div class="collapse conten_link" id="home-collapseRE">
                    <ul class="btn-toggle-nav list-unstyled fw-normal pb-1 small fondo_link">


                        <li><a href="<?php echo URL_SITE . 'public/modules/reportes/views/reporte_gen.php'?>"
                                class="link-dark sub_menu link">Reporte General</a></li>

                        <li><a href="<?php echo URL_SITE . 'public/modules/reportes/views/reporte_det.php'?>"
                                class="link-dark sub_menu link">Reporte Detallado</a></li>
                                <li><a href="<?php echo URL_SITE . 'public/modules/reportes/views/subir_archivo.php'?>"
                                class="link-dark sub_menu link">Subir Archivo</a></li>
                    </ul>
                </div>
            </li>
            <!-- <li class="nav-item">
                <a href="<?php echo URL_SITE . 'public/modules/reportes/views/reporte_gen.php' ?>"><i
                        class="ri-sticky-note-add-line"></i>Reportes</a>
            </li> -->
            <?php if ($_SESSION['id_roles'] == 1): ?>
                <li class="nav-item">
                    <a href="<?php echo URL_SITE . 'public/modules/usuarios/index.php' ?>" class="link">
                    <i class="bi bi-gear-fill"></i>
                    </i>Centro de Administración</a>
                </li>
            <?php endif; ?>


        </ul>

    </nav>
</div>
<div class="content_logout">
    <a class="logout link" href="<?php echo URL_SITE . 'public/backend/logout.php' ?>">
        <i class="bi bi-box-arrow-left fs-1"></i>Salir</a>
</div>
<!-- pasar el BASE URL en una constante a js -->
<script>
        const BASE_URL = "<?php echo URL_SITE; ?>";
</script>
