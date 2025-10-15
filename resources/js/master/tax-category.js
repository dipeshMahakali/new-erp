import { openCreateModal, openEditModal, deleteRecord, openViewModal, restoreRecord } from './common';
import { injectDataTableCSS } from '../utilities/data-table';

document.addEventListener('DOMContentLoaded', function () {
  const taxCategoryTable = $('#tax_category_table').DataTable({
    processing: true,
    serverSide: true,
    scrollY: 470,
    scrollX: true,
    scrollCollapse: false,
    autoWidth: false,
    stateSave: true,
    ajax: {
      url: taxCategoryList,
      type: 'GET'
    },
    columns: [
      { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false , className: 'text-center'},
      { data: 'action', name: 'action', orderable: false, searchable: false },
      { data: 'name', name: 'name' },
      { data: 'type', name: 'type', className: 'text-center' },
      { data: 'zero_tax_type', name: 'zero_tax_type', className: 'text-center' },
      { data: 'igst', name: 'igst' },
      { data: 'cgst', name: 'cgst' },
      { data: 'sgst', name: 'sgst' },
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
    tax_category_table : ['80px', '120px', '400px', '120px', '180px', '100px', '100px', '100px', '130px', '150px', '150px']
  };

  injectDataTableCSS(tableConfigs);
  //================End Append Data table css ============================

  const section = '#tax_category_modal_section';
  const modal = '#tax_category_modal';
  const form = '#tax_category_form';

  //Create Record
  $(document).on('click', '#add_tax_category', function () {
    let param = { route: taxCategoryCreate, section: section, modal: modal };
    openCreateModal(param);
  });

  // Edit Record
  $(document).on('click', '.edit-record', function () {
    const uuid = $(this).data('uuid');
    if (!uuid) return notyf.open({ type: 'warning', message: 'Oops! UUID missing' });

    let param = { route: taxCategoryEdit(uuid), section: section, modal: modal };

    openEditModal(param);
  });

  // Delete Record
  $(document).on('click', '.delete-record', function (e) {
    e.preventDefault();
    const uuid = $(this).data('uuid');
    if (!uuid) return notyf.open({ type: 'warning', message: 'Oops! UUID missing' });

    let param = { route: taxCategoryDestroy(uuid), table: taxCategoryTable };
    deleteRecord(param);
  });

  // View Record
  $(document).on('click', '.view-record', function () {
    const uuid = $(this).data('uuid');
    if (!uuid) return notyf.open({ type: 'warning', message: 'Oops! UUID missing' });

    let param = {
      route: taxCategoryView(uuid),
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

    let param = { route: taxCategoryRestore(uuid), table: taxCategoryTable };

    restoreRecord(param);
  });

  $(document).on('click', '#export_print_btn', function () {
    const format = $(this).data('format');
    printReport(taxCategoryPrint, { format: format });
  });
  $(document).on('click', '#export_xlsx_btn', function () {
    const format = $(this).data('format');
    XlsxReport(taxCategoryExportExcel, { format: format });
  });

  taxCategoryTable.on('draw', function () {
    // Re-activate Bootstrap tooltips
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
      return new bootstrap.Tooltip(tooltipTriggerEl);
    });
  });

});
