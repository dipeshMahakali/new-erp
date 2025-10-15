import { openCreateModal, openEditModal, deleteRecord, openViewModal, restoreRecord } from './common';
import { injectDataTableCSS } from '../utilities/data-table';

document.addEventListener('DOMContentLoaded', function () {
  const payeeCategoryTable = $("#payee_category_table").DataTable({
    processing: true,
    serverSide: true,
    scrollY: 470,
    scrollX: true,
    scrollCollapse: false,
    autoWidth: false,
    stateSave: true,
    ajax: {
      url: payeeCategoryList,
      type: "GET",
    },
    columns: [
      {
        data: "DT_RowIndex",
        name: "DT_RowIndex",
        orderable: false,
        searchable: false,
        className: "text-center",
      },
      { data: "action", name: "action", orderable: false, searchable: false, className: "text-center" },
      { data: "payee_category", name: "payee_category" },
      { data: "status", name: "status" },
      { data: "created_by", name: "created_by" },
      { data: "updated_by", name: "updated_by" },
    ],
  });

  // ===============Start Append Data table css =========================
  const tableConfigs = {
    payee_category_table: [
      "80px",
      "120px",
      "300px",
      "300px",
      "210px",
      "110px",
      "150px",
      "150px",
    ],
  };

  injectDataTableCSS(tableConfigs);
  //================End Append Data table css ============================

  const section = '#payee_category_modal_section';
  const modal = "#payee_category_modal";
  const form = "#payee_category_form";

  //Create Record
  $(document).on("click", "#add_payee_category", function () {
    let param = { route: payeeCategoryCreate, section: section, modal: modal };
    openCreateModal(param);
  });

  // Edit Record
  $(document).on('click', '.edit-record', function () {
    const uuid = $(this).data('uuid');
    if (!uuid) return notyf.open({ type: 'warning', message: 'Oops! UUID missing' });

    let param = { route: payeeCategoryEdit(uuid), section: section, modal: modal };

    openEditModal(param);
  });

  // Delete Record
  $(document).on('click', '.delete-record', function (e) {
    e.preventDefault();
    const uuid = $(this).data('uuid');
    if (!uuid) return notyf.open({ type: 'warning', message: 'Oops! UUID missing' });

    let param = { route: payeeCategoryDestroy(uuid), table: payeeCategoryTable };
    deleteRecord(param);
  });

  // View Record
  $(document).on('click', '.view-record', function () {
    const uuid = $(this).data('uuid');
    if (!uuid) return notyf.open({ type: 'warning', message: 'Oops! UUID missing' });

    let param = {
      route: payeeCategoryView(uuid),
      section: section,
      modal: modal,
      form: form,
    };

    openViewModal(param);
  });

  // Restore Record
  $(document).on('click', '.restore-record', function () {
    const uuid = $(this).data('uuid');
    if (!uuid) return notyf.open({ type: 'warning', message: 'Oops! UUID missing' });

    let param = { route: payeeCategoryRestore(uuid), table: payeeCategoryTable };

    restoreRecord(param);
  });

  $(document).on('click', '#export_print_btn', function () {
    const format = $(this).data('format');
    printReport(payeeCategoryPrint, { format: format });
  });
  $(document).on('click', '#export_xlsx_btn', function () {
    const format = $(this).data('format');
    XlsxReport(payeeCategoryExportExcel, { format: format });
  });

  payeeCategoryTable.on('draw', function () {
    // Re-activate Bootstrap tooltips
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
      return new bootstrap.Tooltip(tooltipTriggerEl);
    });
  });

});
