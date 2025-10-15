import { injectDataTableCSS } from '../utilities/data-table';
import { formatIndianNumber, initializeSelect2Fields } from '../utilities/index.js';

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
  }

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
        // Read filters from form
        d.po_id = $('#po_id').val();
        d.account_id = $('#account_id').val();
        d.broker_id = $('#broker_id').val();
        d.item_id = $('#item_id').val();
        d.destination_id = $('#destination_id').val();
      }
    },

    columns: [
      {
        data: 'check_box',
        name: 'check_box',
        orderable: false,
        searchable: false,
        className: 'text-center'
      },

      {
        data: 'action',
        name: 'action',
        orderable: false,
        searchable: false,
        className: 'text-center'
      },
      { data: 'order_serial', name: 'order_serial', className: 'text-center' },
      { data: 'order_date', name: 'order_date', className: 'text-center' },
      { data: 'due_date', name: 'due_date', className: 'text-center' },
      { data: 'account_name', name: 'account_name' },
      { data: 'broker_name', name: 'broker_name' },
      { data: 'contract_number', name: 'contract_number' },
      { data: 'item_name', name: 'item_name' },
      { data: 'unit_name', name: 'unit_name' },
      { data: 'destination_name', name: 'destination_name' },
      { data: 'ordered_qty', name: 'ordered_qty', className: 'text-end' },
      { data: 'received_qty', name: 'received_qty', className: 'text-end' },
      { data: 'remaining_qty', name: 'remaining_qty', className: 'text-end' },

      { data: 'status', name: 'status', className: 'text-center', orderable: false, searchable: false },
      {
        data: 'created_by',
        name: 'created_by',
        className: 'text-center no-wrap',
        orderable: false,
        searchable: false
      },
      {
        data: 'updated_by',
        name: 'updated_by',
        className: 'text-center no-wrap',
        orderable: false,
        searchable: false
      }
    ],
    // order: [[2, 'asc']],
    drawCallback: function (settings) {
      var api = this.api();
      var data = api.rows({ page: 'current' }).data();

      var pageTotalOrderQty = 0;
      var pageTotalRemainingQty = 0;
      var pageTotalReceivingQty = 0;

      data.each(function (row) {
        pageTotalOrderQty += row.ordered_qty_value || 0;
        pageTotalRemainingQty += row.remaining_qty_value || 0;
        pageTotalReceivingQty += row.receiving_qty_value || 0;
      });

      $('#total_order_qty').html(formatIndianNumber(pageTotalOrderQty));
      $('#total_rec_qty').html(formatIndianNumber(pageTotalReceivingQty));
      $('#total_rem_qty').html(formatIndianNumber(pageTotalRemainingQty));
    },
    fixedColumns: {
      leftColumns: 2
    }
  });

  purchaseOrderTable.page.len(20).draw();

  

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

  const select2FieldIds = ['account_id', 'broker_id', 'item_id', 'destination_id','po_id'];

  initializeSelect2Fields(select2FieldIds, '#');


  $('#purchase_order_filter_form').on('submit', function (e) {
    e.preventDefault();

    const filters = {
      po_id: $('#po_id').val(),
      account_id: $('#account_id').val(),
      broker_id: $('#broker_id').val(),
      item_id: $('#item_id').val(),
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