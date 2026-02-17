import { injectDataTableCSS } from '../utilities/data-table';
import { formatIndianNumber, initializeSelect2Fields, formatDateToDMY } from '../utilities/index.js';

document.addEventListener('DOMContentLoaded', function () {
  //Data Table
  //Load Local Storage
  const savedFilters = JSON.parse(localStorage.getItem(`purchaseOrderFilters_company_${ACTIVE_COMPANY_UUID}`) || '{}');

  if (savedFilters) {
    $('#po_id').val(savedFilters.po_id || '');
    $('#account_id')
      .val(savedFilters.account_id || '')
      .trigger('change');
    $('#broker_id')
      .val(savedFilters.broker_id || '')
      .trigger('change');
    $('#item_id')
      .val(savedFilters.item_id || '')
      .trigger('change');
    $('#destination_id')
      .val(savedFilters.destination_id || '')
      .trigger('change');
    $('#startDate').val(savedFilters.start_date || '').trigger('change');
    $('#endDate').val(savedFilters.end_date || '').trigger('change');
    $('#status').val(savedFilters.status || '').trigger('change');
  }

  // const purchaseOrderTable = $('#purchase_order_table').DataTable({
  //   processing: true,
  //   serverSide: true,
  //   scrollY: 550,
  //   scrollX: true,
  //   scrollCollapse: false,
  //   autoWidth: false,
  //   stateSave: true,
  //   lengthMenu: [10, 20, 50, 100, 150, 200],
  //   ajax: {
  //     url: Routes.purchaseOrder.list,
  //     type: 'GET',
  //     data: function (d) {
  //       // Read filters from form
  //       d.po_id = $('#po_id').val();
  //       d.account_id = $('#account_id').val();
  //       d.broker_id = $('#broker_id').val();
  //       d.item_id = $('#item_id').val();
  //       d.destination_id = $('#destination_id').val();
  //     }
  //   },

  //   columns: [
  //     {
  //       data: 'id',
  //       render: function (data, type, row) {
  //         return `<input type="checkbox" id="checkbox_${row.id}" class="row-select form-check-input me-1" value="${row.id}">`;
  //       },
  //       orderable: false,
  //       searchable: false,
  //       className: 'text-center'
  //     },
  //     {
  //       data: null,
  //       name: 'action',
  //       orderable: false,
  //       searchable: false,
  //       className: 'text-center',
  //       render: function (data, type, row) {
  //         let buttons = '<div class="d-flex align-items-center justify-content-center gap-1">';

  //         if (row.can.view) {
  //           buttons += `
  //           <span data-uuid="${row.uuid}"
  //                 class="erp-btn-icon btn btn-label-primary btn-icon waves-effect view-record"
  //                 title="View">
  //             <i class="icon-base text-primary ti tabler-eye"></i>
  //           </span>`;
  //         }

  //         if (row.can.update) {
  //           buttons += `
  //           <span data-uuid="${row.uuid}"
  //                 class="erp-btn-icon btn btn-label-warning btn-icon waves-effect edit-record"
  //                 title="Edit">
  //             <i class="icon-base text-warning ti tabler-edit"></i>
  //           </span>`;
  //         }

  //         if (row.can.delete) {
  //           buttons += `
  //       <span data-uuid="${row.uuid}"
  //             class="erp-btn-icon btn btn-label-danger btn-icon waves-effect delete-record"
  //             title="Delete">
  //         <i class="icon-base text-danger ti tabler-trash"></i>
  //       </span>`;
  //         }

  //         return `<div class="d-flex justify-content-center gap-1">${buttons}</div>`;
  //       }
  //     },
  //     { data: 'order_serial', name: 'order_serial', className: 'text-center' },
  //     {
  //       data: 'order_date',
  //       name: 'order_date',
  //       render: function (data, type, row) {
  //         return row.order_date ? formatDateToDMY(row.order_date) : '--';
  //       },
  //       orderable: false,
  //       searchable: false,
  //       className: 'text-center'
  //     },
  //     {
  //       data: 'due_date',
  //       name: 'due_date',
  //       className: 'text-center',
  //       render: function (data, type, row) {
  //         if (!data) return '--';

  //         const dueDate = new Date(data);
  //         const today = new Date();

  //         // Compare only date part (ignore time)
  //         dueDate.setHours(0, 0, 0, 0);
  //         today.setHours(0, 0, 0, 0);

  //         const isOverdue = dueDate < today;
  //         const className = isOverdue ? 'text-danger fw-bold' : '';

  //         // ✅ Format as dd-mm-yy
  //         const day = String(dueDate.getDate()).padStart(2, '0');
  //         const month = String(dueDate.getMonth() + 1).padStart(2, '0');
  //         const year = String(dueDate.getFullYear());

  //         const formattedDate = `${day}-${month}-${year}`;

  //         return `<span class="${className}">${formattedDate}</span>`;
  //       }
  //     },
  //     {
  //       data: 'account',
  //       name: 'account_name',
  //       render: function (data, type, row) {
  //         if (!data || !data.name) return '--';

  //         const name = data.name.length > 40 ? data.name.substring(0, 37) + '...' : data.name;
  //         const city = data.city ? data.city : null;

  //         // HTML structure same as your backend
  //         let html = `
  //           <div class="d-flex flex-column">
  //             <span class="text-dark">${name}</span>
  //             ${city ? `
  //               <span class="text-muted fst-italic" style="font-size: 12px;">
  //                 <i class="fa fa-map-marker-alt me-1 text-primary"></i>${city}
  //               </span>
  //             ` : ''}
  //           </div>
  //         `;
  //         return html;
  //       },
  //       className: 'text-start'
  //     },
  //     {
  //       data: 'broker',
  //       name: 'broker_name',
  //       render: function (data, type, row) {
  //         if (!data || !data.name) return '--';

  //         const name = data.name.length > 40 ? data.name.substring(0, 37) + '...' : data.name;
  //         const city = data.city ? data.city : null;

  //         // HTML structure same as your backend
  //         let html = `
  //           <div class="d-flex flex-column">
  //             <span class="text-dark">${name}</span>
  //             ${city ? `
  //               <span class="text-muted fst-italic" style="font-size: 12px;">
  //                 <i class="fa fa-map-marker-alt me-1 text-primary"></i>${city}
  //               </span>
  //             ` : ''}
  //           </div>
  //         `;
  //         return html;
  //       },
  //       className: 'text-start'
  //     },
  //     { data: 'contract_number', name: 'contract_number' },
  //     {
  //       data: 'details',
  //       name: 'item_id',
  //       className: 'text-start',
  //       orderable: false,
  //       searchable: false,
  //       render: function (details, type, row) {
  //         if (!details || details.length === 0) return '--';

  //         if (details.length === 1) {
  //           return `<span class="text-muted ms-2">${details[0].item?.name || '--'}</span>`;
  //         }

  //         let html = '<div class="d-flex flex-column gap-1">';
  //         details.forEach(detail => {
  //           html += `
  //             <div class="d-flex align-items-center">
  //               <span class="text-muted me-2">&bull;</span>
  //               <span>${detail.item?.name || '--'}</span>
  //             </div>`;
  //         });
  //         html += '</div>';

  //         return html;
  //       }
  //     },
  //     {
  //       data: 'destination',
  //       name: 'destination_name',
  //       render: function (data, type, row) {
  //         if (!data || !data.name) return '--';

  //         return data.name;
  //       },
  //       className: 'text-start'
  //     },
  //     {
  //       data: 'details',
  //       name: 'ordered_qty',
  //       render: function (details, type, row) {
  //         if (!details || details.length === 0) return '--';

  //         // Single quantity → no bullet
  //         if (details.length === 1) {
  //           return formatIndianNumber(details[0].ordered_qty);
  //         }

  //         // Multiple quantities → add bullets
  //         let html = '<div class="d-flex flex-column gap-1 align-items-end text-end">';
  //         details.forEach(detail => {
  //           html += `
  //             <div class="d-flex align-items-center justify-content-end">
  //               <span class="text-muted me-2">&bull;</span>
  //               <span>${formatIndianNumber(detail.ordered_qty)}</span>
  //             </div>`;
  //         });
  //         html += '</div>';

  //         return html;
  //       },
  //       orderable: false,
  //       searchable: false,
  //       className: 'text-end'
  //     },
  //     {
  //       data: 'details',
  //       name: 'received_qty',
  //       render: function (details, type, row) {
  //         if (!details || details.length === 0) return '--';

  //         // Single quantity → no bullet
  //         if (details.length === 1) {
  //           return formatIndianNumber(details[0].received_qty);
  //         }

  //         // Multiple quantities → add bullets
  //         let html = '<div class="d-flex flex-column gap-1 align-items-end text-end">';
  //         details.forEach(detail => {
  //           html += `
  //             <div class="d-flex align-items-center justify-content-end">
  //               <span class="text-muted me-2">&bull;</span>
  //               <span>${formatIndianNumber(detail.received_qty)}</span>
  //             </div>`;
  //         });
  //         html += '</div>';

  //         return html;
  //       },
  //       orderable: false,
  //       searchable: false,
  //       className: 'text-end'
  //     },
  //     {
  //       data: 'details',
  //       name: 'remaining_qty',
  //       render: function (details, type, row) {
  //         if (!details || details.length === 0) return '--';

  //         // Single quantity → no bullet
  //         if (details.length === 1) {
  //           return formatIndianNumber(details[0].remaining_qty);
  //         }

  //         // Multiple quantities → add bullets
  //         let html = '<div class="d-flex flex-column gap-1 align-items-end text-end">';
  //         details.forEach(detail => {
  //           html += `
  //             <div class="d-flex align-items-center justify-content-end">
  //               <span class="text-muted me-2">&bull;</span>
  //               <span>${formatIndianNumber(detail.remaining_qty)}</span>
  //             </div>`;
  //         });
  //         html += '</div>';

  //         return html;
  //       },
  //       orderable: false,
  //       searchable: false,
  //       className: 'text-end'
  //     },
  //     {
  //       data: 'status',
  //       name: 'status',
  //       className: 'text-center',
  //       render: function (data, type, row) {
  //         if (type === 'display') {
  //           return data
  //             ? '<span class="badge bg-label-success">Active</span>'
  //             : '<span class="badge bg-label-danger">Inactive</span>';
  //         }
  //         return data;
  //       }
  //     },
  //     {
  //       data: 'creator',
  //       name: 'created_by',
  //       render: function (data, type, row) {
  //         // Check if creator exists
  //         return data && data.name ? data.name : '--';
  //       },
  //       className: 'text-start',
  //       orderable: false,
  //       searchable: false
  //     },
  //     {
  //       data: 'updater',
  //       name: 'updated_by',
  //       render: function (data, type, row) {
  //         // Check if creator exists
  //         return data && data.name ? data.name : '--';
  //       },
  //       className: 'text-start',
  //       orderable: false,
  //       searchable: false
  //     }
  //   ],
  //   // order: [[2, 'asc']],
  //   drawCallback: function (settings) {
  //     var api = this.api();
  //     var data = api.rows({ page: 'current' }).data().toArray(); // convert to array

  //     var pageTotalOrderQty = 0;
  //     var pageTotalRemainingQty = 0;
  //     var pageTotalReceivingQty = 0;

  //     data.forEach(function (row) {
  //       if (row.details && row.details.length > 0) {
  //         row.details.forEach(function (detail) {
  //           pageTotalOrderQty += Number(detail.ordered_qty) || 0;
  //           pageTotalRemainingQty += Number(detail.remaining_qty) || 0;
  //           pageTotalReceivingQty += Number(detail.received_qty) || 0;
  //         });
  //       }
  //     });

  //     // Update totals in DOM
  //     $('#total_order_qty').html(formatIndianNumber(pageTotalOrderQty));
  //     $('#total_rem_qty').html(formatIndianNumber(pageTotalRemainingQty));
  //     $('#total_rec_qty').html(formatIndianNumber(pageTotalReceivingQty));
  //   },
  //   fixedColumns: {
  //     leftColumns: 2
  //   }
  // });

  const purchaseOrderTable = $('#purchase_order_table').DataTable({
    processing: true,
    serverSide: true,
    scrollY: 550,
    scrollX: true,
    scrollCollapse: false,
    autoWidth: false,
    stateSave: true,
    lengthMenu: [10, 20, 50, 100, 150, 200],
    ajax: {
      url: Routes.purchaseOrder.list,
      type: 'GET',
      data: function (d) {
        d.po_id = $('#po_id').val();
        d.account_id = $('#account_id').val();
        d.broker_id = $('#broker_id').val();
        d.item_id = $('#item_id').val();
        d.destination_id = $('#destination_id').val();
      }
    },
    columns: [
      {
        data: 'id',
        render: (data, type, row) =>
          `<input type="checkbox" id="checkbox_${row.id}" class="row-select form-check-input me-1" value="${row.id}">`,
        orderable: false,
        searchable: false,
        className: 'text-center'
      },
      {
        data: null,
        name: 'action',
        orderable: false,
        searchable: false,
        className: 'text-center',
        render: function (data, type, row) {
          let buttons = '<div class="d-flex align-items-center justify-content-center gap-1">';
          if (row.can.update) {
            let editUrl = Routes.purchaseOrder.edit(row.id);
            buttons += `<a data-id="${row.id}" href="${editUrl}" class="erp-btn-icon btn btn-label-warning btn-icon waves-effect edit-record" title="Edit">
                          <i class="icon-base text-warning ti tabler-edit"></i>
                      </a>`;
            }
          if (row.can.view) {
            buttons += `<span data-id="${row.id}" class="erp-btn-icon btn btn-label-primary btn-icon waves-effect view-record" title="View">
                        <i class="icon-base text-primary ti tabler-eye"></i>
                    </span>`;
          }
          if (row.can.delete) {
            buttons += `<span data-id="${row.id}" class="erp-btn-icon btn btn-label-danger btn-icon waves-effect delete-record" title="Delete">
                        <i class="icon-base text-danger ti tabler-trash"></i>
                    </span>`;
          }

          return `<div class="d-flex justify-content-center gap-1">${buttons}</div>`;
        }
      },
      { data: 'order_serial', name: 'order_serial', className: 'text-center' },
      {
        data: 'order_date',
        name: 'order_date',
        render: (data, type, row) => (row.order_date ? formatDateToDMY(row.order_date) : '--'),
        orderable: false,
        searchable: false,
        className: 'text-center'
      },
      {
        data: 'due_date',
        name: 'due_date',
        className: 'text-center',
        render: function (data) {
          if (!data) return '--';
          const dueDate = new Date(data);
          const today = new Date();
          dueDate.setHours(0, 0, 0, 0);
          today.setHours(0, 0, 0, 0);

          const isOverdue = dueDate < today;
          const className = isOverdue ? 'text-danger' : '';

          const day = String(dueDate.getDate()).padStart(2, '0');
          const month = String(dueDate.getMonth() + 1).padStart(2, '0');
          const year = dueDate.getFullYear();

          return `<span class="${className}">${day}-${month}-${year}</span>`;
        }
      },
      {
        data: 'account',
        name: 'account_name',
        render: function (data) {
          if (!data || !data.name) return '--';
          const name = data.name.length > 40 ? data.name.substring(0, 37) + '...' : data.name;
          const city = data.city || '';
          return `<div class="d-flex flex-column">
                    <span class="text-dark">${name}</span>
                    ${
                      city
                        ? `<span class="text-muted fst-italic" style="font-size: 12px;">
                        <i class="fa fa-map-marker-alt me-1 text-primary"></i>${city}</span>`
                        : ''
                    }
                </div>`;
        },
        className: 'text-start'
      },
      {
        data: 'broker',
        name: 'broker_name',
        render: function (data) {
          if (!data || !data.name) return '--';
          const name = data.name.length > 40 ? data.name.substring(0, 37) + '...' : data.name;
          const city = data.city || '';
          return `<div class="d-flex flex-column">
                    <span class="text-dark">${name}</span>
                    ${
                      city
                        ? `<span class="text-muted fst-italic" style="font-size: 12px;">
                        <i class="fa fa-map-marker-alt me-1 text-primary"></i>${city}</span>`
                        : ''
                    }
                </div>`;
        },
        className: 'text-start'
      },
      { data: 'contract_number', name: 'contract_number' },
      {
        data: 'details',
        name: 'item_id',
        className: 'text-start',
        orderable: false,
        searchable: false,
        render: details => renderDetailsList(details, 'item_name')
      },
      { data: 'destination', name: 'destination_name', className: 'text-start', render: data => data?.name || '--' },
      {
        data: 'details',
        name: 'ordered_qty',
        className: 'text-end',
        orderable: false,
        searchable: false,
        render: details => renderDetailsList(details, 'ordered_qty', true, true)
      },
      {
        data: 'details',
        name: 'received_qty',
        className: 'text-end',
        orderable: false,
        searchable: false,
        render: details => renderDetailsList(details, 'received_qty', true, true)
      },
      {
        data: 'details',
        name: 'remaining_qty',
        className: 'text-end',
        orderable: false,
        searchable: false,
        render: details => renderDetailsList(details, 'remaining_qty', true, true)
      },
      {
        data: 'status',
        name: 'status',
        className: 'text-center',
        render: (data, type) =>
          type === 'display'
            ? data
              ? '<span class="badge bg-label-success">Active</span>'
              : '<span class="badge bg-label-danger">Inactive</span>'
            : data
      },
      {
        data: 'creator',
        name: 'created_by',
        className: 'text-start',
        orderable: false,
        searchable: false,
        render: data => data?.name || '--'
      },
      {
        data: 'updater',
        name: 'updated_by',
        className: 'text-start',
        orderable: false,
        searchable: false,
        render: data => data?.name || '--'
      }
    ],
    drawCallback: function () {
      const api = this.api();
      const data = api.rows({ page: 'current' }).data().toArray();

      let pageTotalOrderQty = 0;
      let pageTotalRemainingQty = 0;
      let pageTotalReceivingQty = 0;

      data.forEach(row => {
        if (row.details?.length > 0) {
          row.details.forEach(detail => {
            pageTotalOrderQty += Number(detail.ordered_qty) || 0;
            pageTotalRemainingQty += Number(detail.remaining_qty) || 0;
            pageTotalReceivingQty += Number(detail.received_qty) || 0;
          });
        }
      });

      $('#total_order_qty').html(formatIndianNumber(pageTotalOrderQty));
      $('#total_rem_qty').html(formatIndianNumber(pageTotalRemainingQty));
      $('#total_rec_qty').html(formatIndianNumber(pageTotalReceivingQty));
    },
    fixedColumns: { leftColumns: 2 }
  });

  // purchaseOrderTable.page.len(20).draw();

  // ===============Start Append Data table css =========================
  const tableConfigs = {
    purchase_order_table: [
      '80px', // Checkbox
      '110px', // Action
      '120px', // Po No.
      '110px', // Date
      '110px', // Due Date
      '300px', // Account Name
      '300px', // Broker Name
      '180px', // Contract No.
      '130px', // Order Qty.
      '130px', // Rec. Qty.
      '130px', // Rem. Qty.
      '150px', // Item.
      '100px', // Item.
      '150px', // Destination.
      '160px', // Status
      '160px', // Created By
      '160px' // Updated By
    ]
  };

  injectDataTableCSS(tableConfigs);
  //================End Append Data table css ============================

  const select2FieldIds = ['account_id', 'broker_id', 'item_id', 'destination_id', 'po_id'];

  initializeSelect2Fields(select2FieldIds, '#');

  $('#purchase_order_filter_form').on('submit', function (e) {
    e.preventDefault();

    const filters = {
      po_id: $('#po_id').val(),
      account_id: $('#account_id').val(),
      broker_id: $('#broker_id').val(),
      item_id: $('#item_id').val(),
      start_date: $('#startDate').val(),
      end_date: $('#endDate').val(),
      status: $('#status').val(),
      destination_id: $('#destination_id').val()
    };
    localStorage.setItem(`purchaseOrderFilters_company_${ACTIVE_COMPANY_UUID}`, JSON.stringify(filters));

    purchaseOrderTable.ajax.reload();
  });

  // ✅ Checkbox logic
  $('#purchase_order_table tbody').on('change', 'input.row-select', function () {
    $(this).closest('tr').toggleClass('bg-warning-subtle', this.checked);
    updateHeaderCheckbox(purchaseOrderTable);
  });

  $('#allCheck').on('change', function () {
    const checked = this.checked;
    const rows = purchaseOrderTable.rows({ search: 'applied' }).nodes();
    $('input.row-select', rows).prop('checked', checked);
    $(rows).toggleClass('bg-warning-subtle', checked);
    updateHeaderCheckbox(purchaseOrderTable);
  });

  purchaseOrderTable.on('draw', function () {
    // Re-activate Bootstrap tooltips
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
      return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // Reset header checkbox too if needed
    $('#allCheck').prop('checked', false).prop('indeterminate', false);
  });

  purchaseOrderTable.on('draw', function () {
    $('#allCheck').prop('checked', false).prop('indeterminate', false);
  });

  document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(btn => {
    btn.addEventListener('click', () => {
      bootstrap.Tooltip.getInstance(btn)?.hide();
    });
  });

  // ✅ Reset Filters
  $('#reset_filter_btn').on('click', function () {
    localStorage.removeItem(`purchaseOrderFilters_company_${ACTIVE_COMPANY_UUID}`);
    $('#purchase_order_filter_form')[0].reset();
    $('.select2').val(null).trigger('change');
    purchaseOrderTable.ajax.reload();
  });

  const btn = document.getElementById('advanced_filter_btn');
  new bootstrap.Tooltip(btn, {
    trigger: 'hover', // show on hover
    placement: 'top'
  });
  // select2
  $('#status').select2({
    dropdownParent: $('#offcanvasResponsive')
  });

  $('#status').on("select2:open", function () {
  let searchInput = $(this).data("select2").$dropdown.find(".select2-search__field");

  searchInput.on("keydown", function (event) {
    if (event.which === 13) {
      $('#status').select2("close");
      if (typeof moveFocusToNextField === 'function') {
        moveFocusToNextField($('#status'));
        }
      }
    });
  });

  const dateInputs = document.querySelectorAll('.date-format');
  dateInputs.forEach(input => {
    input.addEventListener('input', (e) => {
      autoFormatDate(e.target);
    });
  });

});

function getSelected() {
  var selectedValues = [];

  // Loop through checked checkboxes
  $('#purchase_order_table .row-select:checked').each(function () {
    selectedValues.push($(this).val());
  });

  console.log(selectedValues); // Example output: ["1", "2"]
}

function updateHeaderCheckbox(purchaseOrderTable) {
  if (!purchaseOrderTable) return; // safety
  const rows = purchaseOrderTable.rows({ search: 'applied' }).nodes();
  const $all = $('input.row-select', rows);
  const $checked = $('input.row-select:checked', rows);
  const $header = $('#allCheck');

  if ($checked.length === 0) {
    $header.prop('checked', false).prop('indeterminate', false);
  } else if ($checked.length === $all.length) {
    $header.prop('checked', true).prop('indeterminate', false);
  } else {
    $header.prop('checked', false).prop('indeterminate', true);
  }
}

function renderDetailsList(details, field, bullets = true, alignEnd = false) {
  if (!details || details.length === 0) return '--';

  // Single item → no bullets
  if (details.length === 1)
    return field.includes('qty') ? formatIndianNumber(details[0][field]) : details[0].item?.name || '--';

  let classes = 'd-flex flex-column gap-1';
  if (alignEnd) classes += ' align-items-end text-end';

  let html = `<div class="${classes}">`;
  details.forEach(detail => {
    html += `
      <div class="d-flex align-items-center ${alignEnd ? 'justify-content-end' : ''}">
          ${bullets ? '<span class="text-muted me-2">&bull;</span>' : ''}
          <span>${field.includes('qty') ? formatIndianNumber(detail[field]) : detail.item?.name || '--'}</span>
      </div>`;
  });
  html += '</div>';
  return html;
}

function autoFormatDate(input) {
  let value = input.value.replace(/[^0-9]/g, ''); // Remove all non-numeric characters

  // Insert separators based on length
  if (value.length > 2) {
    value = value.slice(0, 2) + '-' + value.slice(2);
  }
  if (value.length > 5) {
    value = value.slice(0, 5) + '-' + value.slice(5);
  }
  if(value.length > 10){
    value=value.slice(0,10)+'';
  }
  // Update the input field value
  input.value = value;
}