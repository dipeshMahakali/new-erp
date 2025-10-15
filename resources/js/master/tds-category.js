import { openCreateModal, openEditModal, deleteRecord, openViewModal, restoreRecord } from './common';
import { injectDataTableCSS } from '../utilities/data-table';

document.addEventListener('DOMContentLoaded', function () {
  const tdsCategoryTable = $("#tds_category_table").DataTable({
    processing: true,
    serverSide: true,
    scrollY: 470,
    scrollX: true,
    scrollCollapse: false,
    autoWidth: false,
    stateSave: true,
    ajax: {
      url: tdsCategoryList,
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
      {
        data: "action",
        name: "action",
        orderable: false,
        searchable: false,
        className: "text-center",
      },
      { data: "category_name", name: "category_name" },
      { data: "section", name: "section" },
      { data: "rate", name: "rate" },
      { data: "applicable_to", name: "applicable_to", className: "text-center" },
      // { data: "type", name: "type" },
      // { data: "description", name: "description" },
      { data: "status", name: "status" },
      { data: "created_by", name: "created_by" },
      { data: "updated_by", name: "updated_by" },
    ],
  });

  // ===============Start Append Data table css =========================
  const tableConfigs = {
    tds_category_table: [
      "70px",    //sr.no
      "220px",  //action
      "250px",  //category_name
      "100px",  //section
      "80px",   //rate      
      "190px",  //applicable_to
      "120px",  //status
      "150px",  //created_by
      "150px",  //updated_by
    ],
  };

  injectDataTableCSS(tableConfigs);
  //================End Append Data table css ============================

  const section = "#tds_category_modal_section";
  const modal = "#tds_category_modal";
  const form = "#tds_category_form";

  //Create Record
  $(document).on("click", "#add_tds_category", function () {
    let param = { route: tdsCategoryCreate, section: section, modal: modal };
    openCreateModal(param);
  });

  // Edit Record
  $(document).on('click', '.edit-record', function () {
    const uuid = $(this).data('uuid');
    if (!uuid) return notyf.open({ type: 'warning', message: 'Oops! UUID missing' });

    let param = { route: tdsCategoryEdit(uuid), section: section, modal: modal };

    openEditModal(param);
  });

  // Delete Record
  $(document).on('click', '.delete-record', function (e) {
    e.preventDefault();
    const uuid = $(this).data('uuid');
    if (!uuid) return notyf.open({ type: 'warning', message: 'Oops! UUID missing' });

    let param = { route: tdsCategoryDestroy(uuid), table: tdsCategoryTable };
    deleteRecord(param);
  });

  // View Record
  $(document).on('click', '.view-record', function () {
    const uuid = $(this).data('uuid');
    if (!uuid) return notyf.open({ type: 'warning', message: 'Oops! UUID missing' });

    let param = {
      route: tdsCategoryView(uuid),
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

    let param = { route: tdsCategoryRestore(uuid), table: tdsCategoryTable };

    restoreRecord(param);
  });

  $(document).on('click', '#export_print_btn', function () {
    const format = $(this).data('format');
    printReport(tdsCategoryPrint, { format: format });
  });
  $(document).on('click', '#export_xlsx_btn', function () {
    const format = $(this).data('format');
    XlsxReport(tdsCategoryExportExcel, { format: format });
  });
  tdsCategoryTable.on("draw", function () {
    // Re-activate Bootstrap tooltips
    const tooltipTriggerList = [].slice.call(
      document.querySelectorAll('[data-bs-toggle="tooltip"]')
    );
    tooltipTriggerList.map(function (tooltipTriggerEl) {
      return new bootstrap.Tooltip(tooltipTriggerEl);
    });
  });
});
