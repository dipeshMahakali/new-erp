import { openCreateModal, openEditModal, deleteRecord, openViewModal, restoreRecord } from './common';
import { injectDataTableCSS } from '../utilities/data-table';

document.addEventListener('DOMContentLoaded', function () {
  const billSundryTable = $('#bill_sundry_table').DataTable({
    processing: true,
    serverSide: true,
    scrollY: 470,
    scrollX: true,
    scrollCollapse: false,
    autoWidth: false,
    stateSave: true,
    ajax: {
      url: billSundryList,
      type: 'GET'
    },
    columns: [
      { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false , className: 'text-center'},
      { data: 'action', name: 'action', orderable: false, searchable: false },
      { data: 'name', name: 'name' },
      { data: 'status', name: 'status' },
      { data: 'created_by', name: 'created_by' },
      { data: 'updated_by', name: 'updated_by' }
    ],
    // columnDefs: [
    //     { targets: 0, className: 'text-center', width: '80px', sWidth: '80px' },
    //     { targets: 1, className: 'text-center', width: '120px', sWidth: '120px' },
    //     { targets: 2, width: '300px', sWidth: '300px' },
    //     { targets: 3, className: 'text-center', width: '120px', sWidth: '120px' },
    //     { targets: 4, className: 'text-center', width: '160px', sWidth: '160px' },
    //     { targets: 5, className: 'text-end me-3', width: '100px', sWidth: '100px' },
    //     { targets: 6, className: 'text-end me-3', width: '100px', sWidth: '100px' },
    //     { targets: 7, className: 'text-end me-3', width: '100px', sWidth: '100px' },
    //     { targets: 8, className: 'text-center', width: '110px', sWidth: '110px' },
    //     { targets: 9, className: 'text-center text-nowrap', width: '120px', sWidth: '120px' },
    //     { targets: 10, className: 'text-center text-nowrap', width: '120px', sWidth: '120px' }
    // ],
    order: [[2, 'asc']]
  });

  // ===============Start Append Data table css =========================
  const tableConfigs = {
    bill_sundry_table : ['80px', '120px', '400px', '130px', '150px','150px']
  };

  injectDataTableCSS(tableConfigs);
  //================End Append Data table css ============================

  const section = '#bill_sundry_modal_section';
  const modal = '#bill_sundry_modal';
  const form = '#bill_sundry_form';

  //Create Record
  $(document).on('click', '#add_bill_sundry', function () {
    let param = { route: billSundryCreate, section: section, modal: modal };
    openCreateModal(param);
  });

  // Edit Record
  $(document).on('click', '.edit-record', function () {
    const uuid = $(this).data('uuid');
    if (!uuid) return notyf.open({ type: 'warning', message: 'Oops! UUID missing' });

    let param = { route: billSundryEdit(uuid), section: section, modal: modal };

    openEditModal(param);
  });

  // Delete Record
  $(document).on('click', '.delete-record', function (e) {
    e.preventDefault();
    const uuid = $(this).data('uuid');
    if (!uuid) return notyf.open({ type: 'warning', message: 'Oops! UUID missing' });

    let param = { route: billSundryDestroy(uuid), table: billSundryTable };
    deleteRecord(param);
  });

  // View Record
  $(document).on('click', '.view-record', function () {
    const uuid = $(this).data('uuid');
    if (!uuid) return notyf.open({ type: 'warning', message: 'Oops! UUID missing' });

    let param = {
      route: billSundryView(uuid),
      section: section,
      modal: modal,
      form: form
    };

    openViewModal(param);
  });

  // Restore Record
  $(document).on('click', '.restore-record', function () {
    const uuid = $(this).data('uuid');
    if (!uuid) return notyf.open({ type: 'warning', message: 'Oops! UUID missing' });

    let param = { route: billSundryRestore(uuid), table: billSundryTable };

    restoreRecord(param);
  });

  $(document).on('click', '#export_print_btn', function () {
    const format = $(this).data('format');
    printReport(billSundryPrint, { format: format });
  });
  $(document).on('click', '#export_xlsx_btn', function () {
    const format = $(this).data('format');
    XlsxReport(billSundryExportExcel, { format: format });
  });

  billSundryTable.on('draw', function () {
    // Re-activate Bootstrap tooltips
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
      return new bootstrap.Tooltip(tooltipTriggerEl);
    });
  });

});
