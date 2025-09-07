export function generateTableCSS(tableId, columnWidths) {
  let css = '';
  columnWidths.forEach((width, index) => {
    const columnIndex = index + 1;
    css += `
        #${tableId}_wrapper th:nth-child(${columnIndex}),
        #${tableId}_wrapper td:nth-child(${columnIndex}) { 
            width: ${width} !important; 
            min-width: ${width} !important; 
            max-width: ${width} !important; 
        }`;
  });
  return css;
}

// Modified to accept config as parameter
export function injectDataTableCSS(tableConfigs = {}) {
  
  let allCSS = `
    /* Common DataTable fixes */
    .dataTables_wrapper .dataTables_scrollHead table,
    .dataTables_wrapper .dataTables_scrollBody table {
        table-layout: fixed !important;
        width: 100% !important;
    }
    `;

  Object.keys(tableConfigs).forEach(tableId => {
    allCSS += generateTableCSS(tableId, tableConfigs[tableId]);
  });

  // Inject CSS
  const style = document.createElement('style');
  style.textContent = allCSS;
  document.head.appendChild(style);
}
