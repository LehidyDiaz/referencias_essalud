<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="shortcut icon" href="images/icon.png" type="image/x-icon">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <!-- <link href="/docs/5.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous"> -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- del calendario interaccctivooooooo -->
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.css" rel="stylesheet">
    
    <title>Sistema de Control de Pasajes - EsSalud</title>
    <!-- Custom styles for this template -->
    <link rel="stylesheet" href="css/estilos.css">
    <style>
        .conten_form{
            animation: fadeIn 2s ease-out;
        }
        @keyframes fadeIn {
            0% {
                opacity: 0;
            }
            100% {
                opacity: 1;
            }
        }
    </style>
</head>
<body>
        <?php
            include_once "../template/header.php";
        ?>

    <main class="main-content">
        
           <?php
            include_once "../template/menu.php";
           ?>
        
        <!-- <div class="container mt-4 mb-5 conten_form">
            <img class="img_center" src="images/logoMain.png" alt="">
        </div>
        <div class="fondo_index">
            <img src="images/fondo_d.png" alt="">
        </div> -->

        
        <!-- contenedor de los caledarios -->
        <!-- <div class="container-fluid my-4">
            <div class="card shadow">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0 text-center"><i class="ri-calendar-2-line me-2"></i> CALENDARIO DE CITAS AGENDADAS</h5>
                </div>
                <div class="card-body">
                <div id="calendarioCitas"></div>
                </div>
            </div>
        </div>
        <div class="card mt-4">
            <div class="card-body">
                <h5 class="card-title">Gráfico de Citas por Mes</h5>
                <div id="graficoCitasMes"></div>
            </div>
        </div> -->
<div class="container-fluid my-4">
    <!-- Calendario de Citas -->
    <div class="card shadow mb-4">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0 text-center">
                <i class="ri-calendar-2-line me-2"></i> CALENDARIO DE CITAS AGENDADAS
            </h5>
        </div>
        <div class="card-body">
            <div id="calendarioCitas"></div>
        </div>
    </div>

    <!-- Gráfico de Citas por Mes -->
    <div class="card shadow">
        <div class="card-body">
            <h5 class="card-title mb-3">
                <i class="ri-line-chart-line me-2"></i> Gráfico de Citas por Mes
            </h5>
            <div id="graficoCitasMes" style="min-height: 350px;"></div>
        </div>
    </div>
</div>

        <!-- fin contenedor de los caledarios -->
    </main>
    <!-- para los graficos -->
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <!-- FullCalendar JS -->
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script src="js/console-alert.js"></script>
    <script src="js/codigo.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script>
        const base_url = BASE_URL +"public/backend/";

        document.addEventListener('DOMContentLoaded', function() {
            const calendarEl = document.getElementById('calendarioCitas');

            const calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'dayGridMonth', // o 'timeGridWeek', 'listWeek'
                locale: 'es', // en español
                height: 'auto',
                headerToolbar: {
                    left: 'prev,next hoy',
                    center: 'title',
                    right: 'dayGridMonth,timeGridWeek,listWeek'
                },
                customButtons: {
                    hoy: {
                        text: 'Hoy',
                        click: function () {
                            calendar.today();
                        }
                    }
                },
                buttonText: {
                    dayGridMonth: 'Mes',
                    timeGridWeek: 'Semana',
                    listWeek: 'Lista'
                },
                events: {
                    url: base_url + 'eventos.php', // tu archivo PHP que devuelve JSON
                    method: 'GET',
                    failure: () => {
                        Swal.fire('Error', 'No se pudieron cargar las citas.', 'error');
                    }
                },
                eventClick: function(info) {
                    const props = info.event.extendedProps;
                    Swal.fire({
                        title: info.event.title,
                        html: `
                            <div style="text-align: left">
                                <b class="title_modal_calendar mb-2">HORA:</b> ${new Date(info.event.start).toLocaleTimeString()}<br>
                                <b class="title_modal_calendar mb-2">PACIENTE:</b> ${props.paciente || '-'}<br>
                                <b class="title_modal_calendar mb-2">TRABAJADOR:</b> ${props.trabajador || '-'}<br>
                                <b class="title_modal_calendar mb-2">OBSERVACIÓN:</b> ${props.observacion || '-'}<br>
                                <b class="title_modal_calendar mb-2">SERVICIO DE ORIGEN:</b> ${props.codigoServicioOrigen || '-'} - ${props.descripcionServicioOrigen || '-'}<br>
                                <b class="title_modal_calendar mb-2">SERVICIO DE DESTINO:</b> ${props.codigoServicioDestino || '-'} - ${props.descripcionServicioDestino || '-'}<br>
                                <b class="title_modal_calendar mb-2">CENTRO DE DESTINO:</b> ${props.descripcionCentroDestino || '-'}<br>
                                <b class="title_modal_calendar mb-2">COSTO:</b> S/. ${props.costo || '0.00'}
                            </div>
                        `,
                        icon: 'info',
                        customClass: {
                            confirmButton: 'button-confirm',
                            cancelButton: 'button-cancel'
                        }
                    });

                }
            });

            calendar.render();
        });
    </script>
    <script>
        function formatearMes(yyyymm) {
            const [anio, mes] = yyyymm.split("-");
            const nombresMeses = [
                "Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio",
                "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre"
            ];
            return `${nombresMeses[parseInt(mes, 10) - 1]} ${anio}`;
        }

        fetch(base_url + 'getCitasPorMes.php')
        .then(res => res.json())
        .then(datos => {
        const options = {
            series: [{
                name: "Citas registradas",
                data: datos.map(d => d.total)
            }],
            chart: {
                type: 'area',
                height: 350,
                zoom: { enabled: false }
            },
            dataLabels: { enabled: false },
            stroke: { curve: 'smooth' },
            title: {
            // text: 'Citas registradas por mes',
                align: 'left'
            },
            xaxis: {
                categories: datos.map(d => formatearMes(d.mes)),
                title: { text: 'Meses' }
            },
            yaxis: {
                title: { text: 'Cantidad de Citas' }
            },
            tooltip: {
            x: {
                format: 'yyyy-MM'
            }
            },
            legend: {
                horizontalAlign: 'left'
            }
        };

        const chart = new ApexCharts(document.querySelector("#graficoCitasMes"), options);
        chart.render();
        })
        .catch(err => {
        console.error("Error al cargar los datos de citas por mes:", err);
        Swal.fire("Error", "No se pudo cargar el gráfico de citas.", "error");
        });
    </script>
</body>
</html>