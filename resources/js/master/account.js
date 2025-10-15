import { openCreateModal, openEditModal, deleteRecord, openViewModal, restoreRecord } from './common';

import { injectDataTableCSS } from '../utilities/data-table';

document.addEventListener('DOMContentLoaded', function () {
  //Data Table
  console.log("page load");
  const accountTable = $('#account_table').DataTable({
    processing: true,
    serverSide: true,
    scrollY: 400,
    scrollX: true,
    scrollCollapse: false,
    autoWidth: false,
    stateSave: true,
    ajax: {
      url: accountList,
      type: 'GET'
    },
    columns: [
      {
        data: 'DT_RowIndex',
        name: 'DT_RowIndex',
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
      { data: 'name', name: 'name' },
      { data: 'city', name: 'city' },
      { data: 'under_group', name: 'under_group', className: 'text-start', orderable: false, searchable: false },

      { data: 'balance_in_dr', name: 'balance_in_dr', className: 'text-end', orderable: false, searchable: false },
      { data: 'balance_in_cr', name: 'balance_in_cr', className: 'text-end', orderable: false, searchable: false },
      { data: 'type_of_dealer', name: 'type_of_dealer', className: 'text-center', orderable: false, searchable: false },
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
    account_table: ['80px', '120px', '300px', '150px', '300px', '180px', '180px', '160px', '110px','150px', '150px']
  };

  injectDataTableCSS(tableConfigs);
  //================End Append Data table css ============================

  const section = '#account_modal_section';
  const modal = '#account_modal';
  const form = '#account_form';

  //Create Record
  $(document).on('click', '#add_account', function () {
    let param = { route: accountCreate, section: section, modal: modal };
    openCreateModal(param);
  });

  // Edit Record
  $(document).on('click', '.edit-record', function () {
    const uuid = $(this).data('uuid');
    if (!uuid) return notyf.open({ type: 'warning', message: 'Oops! UUID missing' });

    let param = {
      route: accountEdit(uuid),
      section: section,
      modal: modal
    };

    openEditModal(param);
  });

  // Delete Record
  $(document).on('click', '.delete-record', function (e) {
    e.preventDefault();
    const uuid = $(this).data('uuid');
    if (!uuid) return notyf.open({ type: 'warning', message: 'Oops! UUID missing' });

    let param = { route: accountDestroy(uuid), table: accountTable };
    deleteRecord(param);
  });

  // View Record
  $(document).on('click', '.view-record', function () {
    const uuid = $(this).data('uuid');

    if (!uuid) return notyf.open({ type: 'warning', message: 'Oops! UUID missing' });

    let param = {
      route: accountView(uuid),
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

    let param = { route: accountRestore(uuid), table: accountTable };

    restoreRecord(param);
  });

  //Print & Export
  $(document).on('click', '#export_print_btn', function () {
    const format = $(this).data('format');
    printReport(accountPrint, { format: format });
  });
  $(document).on('click', '#export_xlsx_btn', function () {
    const format = $(this).data('format');
    XlsxReport(accountExportExcel, { format: format });
  });

  accountTable.on('draw', function () {
    // Re-activate Bootstrap tooltips
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
      return new bootstrap.Tooltip(tooltipTriggerEl);
    });
  });

});
