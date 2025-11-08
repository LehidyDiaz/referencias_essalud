<div class="d-flex justify-content-start mb-3">
    <div class="filters-container">
        <div class="filter-item mr-3">
            <select id="daySelect" class="filter-select">
                <option value="">Día</option>
            </select>
        </div>
        <div class="col">
            <select id="monthSelect" class="filter-select">
                <option value="">Mes</option>
            </select>
        </div>
        <div class="col">
            <select id="yearSelect" class="filter-select">
                <option value="">Año</option>
            </select>
        </div>
        <div class="col">
            <select id="sede" class="filter-select">
                <option value="">Sede</option>
            </select>
        </div>
    </div>
</div>

<script>
    const currentYear = new Date().getFullYear();
    const months = [{
        value: 1,
        name: 'Enero'
    }, {
        value: 2,
        name: 'Febrero'
    }, {
        value: 3,
        name: 'Marzo'
    }, {
        value: 4,
        name: 'Abril'
    }, {
        value: 5,
        name: 'Mayo'
    }, {
        value: 6,
        name: 'Junio'
    }, {
        value: 7,
        name: 'Julio'
    }, {
        value: 8,
        name: 'Agosto'
    }, {
        value: 9,
        name: 'Septiembre'
    }, {
        value: 10,
        name: 'Octubre'
    }, {
        value: 11,
        name: 'Noviembre'
    }, {
        value: 12,
        name: 'Diciembre'
    }];

    // Nuevo mapeo de hospitales por sede
    const hospitalPorSede = {
        'ICA': [
            'HOSP. I FELIX TORREALVA GUTIERREZ',
            'HOSP. IV AUGUSTO HERNANDEZ MENDOZA'
        ],
        'LIMA': [
            'H. N. EDGARDO REBAGLIATI MARTINS',
            'H. N. GUILLERMO ALMENARA IRIGOYEN',
            'H. N. ALBERTO SABOGAL SOLOGUREN',
            'HOSP II ANGAMOS',
            'INST. NACIONAL DEL CORAZON - INCOR',
            'CENTROS DE HEMODIALISIS',
            'HOSP II EMERGENCIAS GRAU'
        ]
    };

    const daySelect = document.getElementById('daySelect');
    const monthSelect = document.getElementById('monthSelect');
    const yearSelect = document.getElementById('yearSelect');
    const sedeSelect = document.getElementById('sede');

    function isLeapYear(year) {
        return (year % 4 === 0 && year % 100 !== 0) || (year % 400 === 0);
    }

    function getDaysInMonth(month, year) {
        if (!month || !year) return 0;
        if (month === 2) {
            return isLeapYear(year) ? 29 : 28;
        }
        return [31, 28, 31, 30, 31, 30, 31, 31, 30, 31, 30, 31][month - 1];
    }

    function convertDateFormat(dateStr) {
        if (!dateStr) return null;
        const [day, month, year] = dateStr.split('/');
        return `${year}-${month}-${day}`;
    }

    function updateDays() {
        const selectedMonth = parseInt(monthSelect.value) || (new Date().getMonth() + 1);
        const selectedYear = parseInt(yearSelect.value) || currentYear;
        const selectedDay = daySelect.value;

        daySelect.innerHTML = '<option value="">Día</option>';
        const numberOfDays = getDaysInMonth(selectedMonth, selectedYear);

        for (let i = 1; i <= numberOfDays; i++) {
            const option = document.createElement('option');
            option.value = i;
            option.textContent = i.toString().padStart(2, '0');
            if (i === parseInt(selectedDay)) {
                option.selected = true;
            }
            daySelect.appendChild(option);
        }
    }

    // Función para inicializar el select de sede
    function initializeSedeSelect() {
        sedeSelect.innerHTML = '<option value="">Sede</option>';
        Object.keys(hospitalPorSede).forEach(sede => {
            const option = document.createElement('option');
            option.value = sede;
            option.textContent = sede;
            sedeSelect.appendChild(option);
        });
    }

    function initializeSelects() {
        monthSelect.innerHTML = '<option value="">Mes</option>';
        months.forEach(month => {
            const option = document.createElement('option');
            option.value = month.value;
            option.textContent = month.name;
            monthSelect.appendChild(option);
        });

        yearSelect.innerHTML = '<option value="">Año</option>';
        for (let year = 2020; year <= currentYear + 6; year++) {
            const option = document.createElement('option');
            option.value = year;
            option.textContent = year;
            if (year === currentYear) {
                option.selected = true;
            }
            yearSelect.appendChild(option);
        }

        updateDays();
        initializeSedeSelect();
    }


    function filterTables() {
        const selectedDay = daySelect.value;
        const selectedMonth = monthSelect.value;
        const selectedYear = yearSelect.value || currentYear;
        const selectedSede = sedeSelect.value;

        const tablas = document.querySelectorAll('.table');

        tablas.forEach(tabla => {
            const filas = tabla.getElementsByTagName('tr');

            for (let i = 1; i < filas.length; i++) {
                const fila = filas[i];
                const fechaEmisionCell = fila.cells[1];
                const hospitalCell = fila.cells[4];
                if (fechaEmisionCell && hospitalCell) {
                    const fechaEmision = convertDateFormat(fechaEmisionCell.textContent.trim());
                    const hospitalNombre = hospitalCell.textContent.trim();

                    if (!fechaEmision) continue;

                    const [yearEmision, monthEmision, dayEmision] = fechaEmision.split('-');
                    let mostrarFila = true;

                    // Filtro por fecha
                    if (selectedDay && parseInt(dayEmision) !== parseInt(selectedDay)) {
                        mostrarFila = false;
                    }
                    if (selectedMonth && parseInt(monthEmision) !== parseInt(selectedMonth)) {
                        mostrarFila = false;
                    }
                    if (parseInt(yearEmision) !== parseInt(selectedYear)) {
                        mostrarFila = false;
                    }

                    // Filtro por sede
                    if (selectedSede && hospitalNombre) {
                        const hospitalesDeSede = hospitalPorSede[selectedSede];
                        if (!hospitalesDeSede.includes(hospitalNombre)) {
                            mostrarFila = false;
                        }
                    }

                    fila.style.display = mostrarFila ? '' : 'none';
                }
            }
        });
    }

    monthSelect.addEventListener('change', () => {
        updateDays();
        filterTables();
    });

    yearSelect.addEventListener('change', () => {
        updateDays();
        filterTables();
    });

    daySelect.addEventListener('change', filterTables);
    sedeSelect.addEventListener('change', filterTables);

    // Botón de reset
    const resetButton = document.createElement('button');
    resetButton.textContent = 'Mostrar Todo';
    resetButton.className = 'butn-report';
    resetButton.onclick = function() {
        daySelect.value = '';
        monthSelect.value = '';
        sedeSelect.value = ''; // Reseteamos también la sede
        const currentYearOption = Array.from(yearSelect.options).find(option =>
            parseInt(option.value) === currentYear
        );
        if (currentYearOption) {
            currentYearOption.selected = true;
        }

        const tablas = document.querySelectorAll('.table');
        tablas.forEach(tabla => {
            const filas = tabla.getElementsByTagName('tr');
            for (let i = 1; i < filas.length; i++) {
                filas[i].style.display = '';
            }
        });
        filterTables();
    };

    document.querySelector('.filters-container').appendChild(resetButton);
    initializeSelects();
    filterTables();
</script>