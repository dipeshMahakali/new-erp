import {
  openCreateModal,
  openEditModal,
  deleteRecord,
  openViewModal,
  restoreRecord,
} from "./common";
import { injectDataTableCSS } from "../utilities/data-table";

document.addEventListener("DOMContentLoaded", function () {
  const godownTable = $("#godown_table").DataTable({
    processing: true,
    serverSide: true,
    scrollY: 470,
    scrollX: true,
    scrollCollapse: false,
    autoWidth: false,
    stateSave: true,
    ajax: {
      url: godownList,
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
      { data: "action", name: "action", orderable: false, searchable: false },
      { data: "destination_id", name: "destination_id" },
      { data: "godown_name", name: "godown_name" },
      { data: "remark", name: "remark" },
      { data: "status", name: "status" },
      { data: "created_by", name: "created_by" },
      { data: "updated_by", name: "updated_by" },
    ],
  });

  // ===============Start Append Data table css =========================
  const tableConfigs = {
    godownTable: [
      "80px",
      "120px",
      "250px",
      "100px",
      "100px",
      "100px",
      "100px",      
    ],
  };

  injectDataTableCSS(tableConfigs);
  //================End Append Data table css ============================

  const section = "#godown_modal_section";
  const modal = "#godown_modal";
  const form = "#godown_form";

  //Create Record
  $(document).on("click", "#add_godown", function () {
    let param = { route: godownCreate, section: section, modal: modal };
    openCreateModal(param);
  });

  // Edit Record
  $(document).on("click", ".edit-record", function () {
    const uuid = $(this).data("uuid");
    if (!uuid)
      return notyf.open({ type: "warning", message: "Oops! UUID missing" });

    let param = {
      route: godownEdit(uuid),
      section: section,
      modal: modal,
    };

    openEditModal(param);
  });

  // Delete Record
  $(document).on("click", ".delete-record", function (e) {
    e.preventDefault();
    const uuid = $(this).data("uuid");
    if (!uuid)
      return notyf.open({ type: "warning", message: "Oops! UUID missing" });

    let param = { route: godownDestroy(uuid), table: godownTable };
    deleteRecord(param);
  });

  // View Record
  $(document).on("click", ".view-record", function () {
    const uuid = $(this).data("uuid");
    if (!uuid)
      return notyf.open({ type: "warning", message: "Oops! UUID missing" });

    let param = {
      route: godownView(uuid),
      section: section,
      modal: modal,
      form: form,
    };

    openViewModal(param);
  });

  // Restore Record
  $(document).on("click", ".restore-record", function () {
    const uuid = $(this).data("uuid");
    if (!uuid)
      return notyf.open({ type: "warning", message: "Oops! UUID missing" });

    let param = { route: godownRestore(uuid), table: godownTable };

    restoreRecord(param);
  });

  $(document).on("click", "#export_print_btn", function () {
    const format = $(this).data("format");
    printReport(godownPrint, { format: format });
  });

  $(document).on("click", "#export_xlsx_btn", function () {
    const format = $(this).data("format");
    XlsxReport(godownExportExcel, { format: format });
  });

  godownTable.on('draw', function () {
    // Re-activate Bootstrap tooltips
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
      return new bootstrap.Tooltip(tooltipTriggerEl);
    });
  });

});
