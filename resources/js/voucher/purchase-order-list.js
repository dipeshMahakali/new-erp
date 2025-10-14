import { injectDataTableCSS } from '../utilities/data-table';

document.addEventListener('DOMContentLoaded', function () {
  //Data Table
  console.log('page load');
  const purchaseOrderTable = $('#purchase_order_table').DataTable({
    processing: true,
    serverSide: true,
    scrollY: 400,
    scrollX: true,
    scrollCollapse: false,
    autoWidth: false,
    stateSave: true,
    ajax: {
      url: Routes.purchaseOrder.list,
      type: 'GET'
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
      { data: 'ordered_qty', name: 'ordered_qty' , className: 'text-end'},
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
    order: [[2, 'asc']]
  });

  // ===============Start Append Data table css =========================
  const tableConfigs = {
    purchase_order_table: ['80px', '120px', '120px', '120px', '300px', '300px', '180px', '160px', '110px']
  };

  injectDataTableCSS(tableConfigs);
  //================End Append Data table css ============================
});
