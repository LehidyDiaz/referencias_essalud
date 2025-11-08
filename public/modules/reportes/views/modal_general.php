<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">REPORTES POR FILTRO</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <form id="formularioreportes" method="POST">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="fechaDesde" class="form-label">Fecha Desde:</label>
                        <input type="date" class="form-control" id="fechaDesde" name="fechaDesde" 
                        value="<?php echo htmlspecialchars(isset($_POST['fechaDesde']) ? $_POST['fechaDesde'] : ''); ?>">
                    </div>
                        
                    <div class="mb-3">
                        <label class="form-label" for="fechaHasta">Fecha Hasta:</label>
                        <input class="form-control" type="date" id="fechaHasta" name="fechaHasta" 
                            value="<?php echo htmlspecialchars(isset($_POST['fechaHasta']) ? $_POST['fechaHasta'] : ''); ?>">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label" for="sede">Sede:</label>
                        <select class="form-select" name="sede" id="sede">
                            <option value="">Seleccione una sede</option>
                            <option value="LIMA">LIMA</option>
                            <option value="ICA">ICA</option>
                        </select>
                    </div>

                    <section class="d-flex gap-3">
                        <button type="button" class="btn btn-info btn-danger" id="btnPDF">
                            <i class='bi bi-file-earmark-pdf'></i>
                        </button>
                        <button type="button" class="btn btn-success" id="btnExcel">
                            <i class='bi bi-file-earmark-excel'></i>
                        </button>
                    </section>
                </div>
            </form>

            <script>
                document.addEventListener('DOMContentLoaded', function() {
                const form = document.getElementById('formularioreportes');
                const btnPDF = document.getElementById('btnPDF');
                const btnExcel = document.getElementById('btnExcel');
                const sedeSelect = document.getElementById('sede');

                btnPDF.addEventListener('click', function() {
                    if (validarFormulario()) {
                        form.action = '../reportesPDF/Reporte_General.php';
                        form.submit();
                    }
                });

                btnExcel.addEventListener('click', function() {
                    if (validarFormulario()) {
                        form.action = '../reportesEXCEL/Reporte_General.php';
                        form.submit();
                    }
                });

                function validarFormulario() {
                    const fechaDesde = document.getElementById('fechaDesde').value;
                    const fechaHasta = document.getElementById('fechaHasta').value;
                    const sede = sedeSelect.value;
                    
                    console.log('Sede seleccionada:', sede);
                    console.log('Fecha Desde:', fechaDesde);
                    console.log('Fecha Hasta:', fechaHasta);

                    if (sede !== "" && sede !== null) {
                        return true;
                    }

                    if (fechaDesde || fechaHasta) {
                        if (fechaDesde && fechaHasta && new Date(fechaDesde) > new Date(fechaHasta)) {
                            alert('La fecha desde no puede ser mayor que la fecha hasta');
                            return false;
                        }
                        return true;
                    }

                    // Si llegamos aquí es porque no hay sede ni fechas seleccionadas
                    alert('Por favor, complete al menos una fecha para realizar la búsqueda');
                    return false;
                }
            });
            </script>

            <form id="reportFormGENERAL" method="POST" enctype="multipart/form-data">
                <main class="modal-body">
                    <section class="d-flex gap-3 mb-3">
                        <div class="w-75">
                            <input type="hidden" name="id_trabajador" value="<?php echo $id_trabajador; ?>">

                            <label class="form-label" for="produccionTema">Imprimir todos los reportes</label><br>

                            <!-- Botón para generar el reporte en PDF -->
                            <button type="button" class="btn btn-info btn-danger" onclick="submitForm('../reportePDF/Reporte_General.php')">
                                <i class='bi bi-file-earmark-pdf'></i> PDF
                            </button>

                            <!-- Botón de Excel (sin cambios) -->
                            <button type="button" class="btn btn-success" onclick="submitForm('../reportesEXCEL/Reporte_General.php')">
                                <i class='bi bi-file-earmark-excel'></i> Excel
                            </button>
                        </div>
                    </section>
                </main>
            </form>

            <script>
                function submitForm(actionUrl) {
                    const form = document.getElementById('reportFormGENERAL');
                    if (actionUrl.includes('PDF')) {
                        form.action = '../reportesPDF/Reporte_General.php';
                    } else {
                        form.action = '../reportesEXCEL/Reporte_General.php';
                    }
                    form.submit();
                }
            </script>
        </div>
    </div>
</div>