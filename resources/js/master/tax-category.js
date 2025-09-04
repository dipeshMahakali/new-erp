import { openCreateModal, openEditModal, deleteRecord, openViewModal, restoreRecord } from './common';


document.addEventListener('DOMContentLoaded', function () {
  const taxCategoryTable = $('#taxCategoryTable').DataTable({
    processing: true,
    serverSide: true,
    responsive: true,
    scrollY: 400,
    stateSave: true,
    ajax: {
      url: taxCategoryList,
      type: 'GET'
    },
    columns: [
      {
        data: 'DT_RowIndex',
        name: 'DT_RowIndex',
        orderable: false,
        searchable: false,
        className: 'text-center',
        width: '8%'
      },
      {
        data: 'action',
        name: 'action',
        orderable: false,
        searchable: false,
        className: 'text-center',
        width: '10%'
      },
      { data: 'name', name: 'name', width: '35%' },
      { data: 'type', name: 'type', className: 'text-center', width: '15%' },
      { data: 'igst', name: 'igst', className: 'text-end me-3' },
      { data: 'cgst', name: 'cgst', className: 'text-end me-3' },
      { data: 'sgst', name: 'sgst', className: 'text-end me-3' },
      { data: 'status', name: 'status', className: 'text-end me-3' },
      {
        data: 'created_by',
        name: 'created_by',
        className: 'text-center no-wrap'
      },
      {
        data: 'updated_by',
        name: 'updated_by',
        className: 'text-center no-wrap'
      }
    ],
    order: [[2, 'asc']]
  });

  const section = '#taxCategoryModalSection';
  const modal = '#taxCategoryModal';
  const form = '#taxCategoryForm';

  //Create Record
  $(document).on('click', '#addTaxCategory', function () {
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

  $(document).on('click', '#exportPrintBtn', function () {
    const format = $(this).data('format');
    printReport(taxCategoryPrint, { format: format });
  });
  $(document).on('click', '#exportXlsxBtn', function () {
    const format = $(this).data('format');
    XlsxReport(taxCategoryExportExcel, { format: format });
  });
});
