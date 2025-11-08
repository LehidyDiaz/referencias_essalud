function implementarPaginacion(tabla, contenedorId) {
  const rowsPerPage = 10;
  const rows = tabla.querySelectorAll('tbody tr');
  const pageCount = Math.ceil(rows.length / rowsPerPage);
  let currentPage = 1;

  // Crear contenedor de paginación
  const paginationContainer = document.createElement('div');
  paginationContainer.className = 'pagination';
  document.getElementById(contenedorId).appendChild(paginationContainer);

  function showPage(page) {
    const start = (page - 1) * rowsPerPage;
    const end = start + rowsPerPage;

    rows.forEach((row, index) => {
      row.style.display = (index >= start && index < end) ? '' : 'none';
    });

    updatePaginationButtons();
  }

  function createPageButton(pageNum, text = pageNum.toString()) {
    const button = document.createElement('button');
    button.textContent = text;
    button.className = pageNum === currentPage ? 'active' : '';
    button.onclick = () => {
      currentPage = pageNum;
      showPage(currentPage);
    };
    return button;
  }

  function createDots() {
    const span = document.createElement('span');
    span.className = 'dots';
    span.textContent = '...';
    return span;
  }

  function updatePaginationButtons() {
    paginationContainer.innerHTML = '';
    
    // Botón Anterior
    if (currentPage > 1) {
      const prevButton = document.createElement('button');
      prevButton.textContent = 'Anterior';
      prevButton.onclick = () => {
        currentPage--;
        showPage(currentPage);
      };
      paginationContainer.appendChild(prevButton);
    }

    // Primera página
    paginationContainer.appendChild(createPageButton(1));

    // Lógica para mostrar páginas
    if (pageCount > 7) {
      if (currentPage > 3) {
        paginationContainer.appendChild(createDots());
      }

      // Páginas alrededor de la página actual
      for (let i = Math.max(2, currentPage - 1); i <= Math.min(currentPage + 1, pageCount - 1); i++) {
        if (i <= pageCount - 1) {
          paginationContainer.appendChild(createPageButton(i));
        }
      }

      if (currentPage < pageCount - 2) {
        paginationContainer.appendChild(createDots());
      }
    } else {
      // Si hay pocas páginas, mostrar todas
      for (let i = 2; i < pageCount; i++) {
        paginationContainer.appendChild(createPageButton(i));
      }
    }

    // Última página
    if (pageCount > 1) {
      paginationContainer.appendChild(createPageButton(pageCount));
    }

    // Botón Siguiente
    if (currentPage < pageCount) {
      const nextButton = document.createElement('button');
      nextButton.textContent = 'Siguiente';
      nextButton.onclick = () => {
        currentPage++;
        showPage(currentPage);
      };
      paginationContainer.appendChild(nextButton);
    }
  }

  // Inicializar paginación
  showPage(1);
}

// Implementar paginación cuando el DOM esté cargado
document.addEventListener('DOMContentLoaded', function() {
  const tablaGeneral = document.querySelector('#reporte-general-contenedor .table');
  const tablaDetallada = document.querySelector('#reporte-detallado-contenedor .table');
  
  if (tablaGeneral) {
    implementarPaginacion(tablaGeneral, 'reporte-general-contenedor');
  }
  
  if (tablaDetallada) {
    implementarPaginacion(tablaDetallada, 'reporte-detallado-contenedor');
  }
});