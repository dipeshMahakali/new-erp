import {
  openCreateModal,
  openEditModal,
  deleteRecord,
  openViewModal,
  restoreRecord,
} from "./common";
import { injectDataTableCSS } from "../utilities/data-table";

document.addEventListener("DOMContentLoaded", function () {
  const godownTable = $("#destination_table").DataTable({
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
      { data: "destination_name", name: "destination_name" },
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
      "250px",
      "200px",
      "200px",
      "150px",
      "150px",
      "300px",
      "300px",
      "150px",
      "300px",
      "150px",
      "150px",
      "150px",
      "150px",
      "150px",
    ],
  };

  injectDataTableCSS(tableConfigs);
  //================End Append Data table css ============================

  const section = "#godown_modal_section";
  const modal = "#godown_modal";
  const form = "#destination_form";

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
      route: destinationEdit(uuid),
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

    let param = { route: destinationDestroy(uuid), table: godownTable };
    deleteRecord(param);
  });

  // View Record
  $(document).on("click", ".view-record", function () {
    const uuid = $(this).data("uuid");
    if (!uuid)
      return notyf.open({ type: "warning", message: "Oops! UUID missing" });

    let param = {
      route: destinationView(uuid),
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

    let param = { route: destinationRestore(uuid), table: godownTable };

    restoreRecord(param);
  });

  $(document).on("click", "#export_print_btn", function () {
    const format = $(this).data("format");
    printReport(destinationPrint, { format: format });
  });

  $(document).on("click", "#export_xlsx_btn", function () {
    const format = $(this).data("format");
    XlsxReport(destinationExportExcel, { format: format });
  });
});
