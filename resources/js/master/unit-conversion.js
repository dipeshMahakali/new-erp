import { openCreateModal, openEditModal, deleteRecord, openViewModal, restoreRecord } from './common';
import { injectDataTableCSS } from '../utilities/data-table';

document.addEventListener('DOMContentLoaded', function () {
  const unitConversionTable = $('#unit_conversion_table').DataTable({
    processing: true,
    serverSide: true,
    scrollY: 470,
    scrollX: true,
    scrollCollapse: false,
    autoWidth: false,
    stateSave: true,
    searching: false,
    ajax: {
      url: unitList,
      type: 'GET'
    },
    columns: [
      { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false , className: 'text-center'},
      { data: 'action', name: 'action', orderable: false, searchable: false },
      { data: 'main_unit', name: 'main_unit' ,orderable: false, searchable: false},
      { data: 'sub_unit', name: 'sub_unit',orderable: false, searchable: false },
      { data: 'conversion_factor', name: 'conversion_factor', className: 'text-center' ,orderable: false, searchable: false},
      { data: 'status', name: 'status' ,orderable: false, searchable: false},
      { data: 'created_by', name: 'created_by',orderable: false, searchable: false },
      { data: 'updated_by', name: 'updated_by' ,orderable: false, searchable: false}
    ],
  });

  // ===============Start Append Data table css =========================
  const tableConfigs = {
    unit_table : ['250px', '250px', '250px', '150px', '150px','150px']
  };

  injectDataTableCSS(tableConfigs);
  //================End Append Data table css ============================

  const section = '#unit_conversion_modal_section';
  const modal = '#unit_conversion_modal';
  const form = '#unit_conversion_form';

  //Create Record
  $(document).on('click', '#add_unit_conversion', function () {
    let param = { route: unitConversionCreate, section: section, modal: modal };
    openCreateModal(param);
  });

  // Edit Record
  $(document).on('click', '.edit-record', function () {
    const uuid = $(this).data('uuid');
    if (!uuid) return notyf.open({ type: 'warning', message: 'Oops! UUID missing' });

    let param = { route: unitConversionEdit(uuid), section: section, modal: modal };

    openEditModal(param);
  });

  // Delete Record
  $(document).on('click', '.delete-record', function (e) {
    e.preventDefault();
    const uuid = $(this).data('uuid');
    if (!uuid) return notyf.open({ type: 'warning', message: 'Oops! UUID missing' });

    let param = { route: unitConversionDestroy(uuid), table: unitConversionTable };
    deleteRecord(param);
  });

  // View Record
  $(document).on('click', '.view-record', function () {
    const uuid = $(this).data('uuid');
    if (!uuid) return notyf.open({ type: 'warning', message: 'Oops! UUID missing' });

    let param = {
      route: unitConversionView(uuid),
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

    let param = { route: unitConversionRestore(uuid), table: unitConversionTable };

    restoreRecord(param);
  });

  $(document).on('click', '#export_print_btn', function () {
    const format = $(this).data('format');
    printReport(unitConversionPrint, { format: format });
  });
  $(document).on('click', '#export_xlsx_btn', function () {
    const format = $(this).data('format');
    XlsxReport(unitConversionExportExcel, { format: format });
  });

  unitConversionTable.on('draw', function () {
    // Re-activate Bootstrap tooltips
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
      return new bootstrap.Tooltip(tooltipTriggerEl);
    });
  });

});
