import {
  openCreateModal,
  openEditModal,
  deleteRecord,
  openViewModal,
  restoreRecord,
} from "./common";

import { injectDataTableCSS } from '../utilities/data-table';

document.addEventListener("DOMContentLoaded", function () {
  //Data Table
  const accountGroupTable = $("#account_group_table").DataTable({
    processing: true,
    serverSide: true,
    scrollY: 400,
    scrollX: true,
    scrollCollapse: false,
    autoWidth: false,
    stateSave: true,
    ajax: {
      url: accountGroupList,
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
      { data: "name", name: "name",},
      {
        data: "parent_group",
        name: "parent_group",
        orderable: false,
        searchable: false,
      },
      { data: "type", name: "type", className: "text-center"},
      { data: "status", name: "status" },
      {
        data: "created_by",
        name: "created_by",
        className: "text-center no-wrap",
      },
      {
        data: "updated_by",
        name: "updated_by",
        className: "text-center no-wrap",
      },
    ],
    order: [[2, "asc"]],
  });

  // ===============Start Append Data table css =========================
  const tableConfigs = {
    account_group_table: ['80px', '120px', '300px', '300px', '150px','110px', '150px', '150px']
  };

  injectDataTableCSS(tableConfigs);
  //================End Append Data table css ============================

  const section = "#account_group_modal_section";
  const modal = "#account_group_modal";
  const form = "#account_group_form";

  //Create Record
  $(document).on("click", "#add_account_group", function () {
    let param = { route: accountGroupCreate, section: section, modal: modal };
    openCreateModal(param);
  });

  // Edit Record
  $(document).on("click", ".edit-record", function () {
    const uuid = $(this).data("uuid");
    if (!uuid)
      return notyf.open({ type: "warning", message: "Oops! UUID missing" });

    let param = {
      route: accountGroupEdit(uuid),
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

    let param = { route: accountGroupDestroy(uuid), table: accountGroupTable };
    deleteRecord(param);
  });

  // View Record
  $(document).on("click", ".view-record", function () {
    const uuid = $(this).data("uuid");
    if (!uuid)
      return notyf.open({ type: "warning", message: "Oops! UUID missing" });

    let param = {
      route: accountGroupView(uuid),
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

    let param = { route: accountGroupRestore(uuid), table: accountGroupTable };

    restoreRecord(param);
  });

  //Print & Export
  $(document).on("click", "#export_print_btn", function () {
    const format = $(this).data("format");
    printReport(accountGroupPrint, { format: format });
  });
  $(document).on("click", "#export_xlsx_btn", function () {
    const format = $(this).data("format");
    XlsxReport(accountGroupExportExcel, { format: format });
  });

  accountGroupTable.on('draw', function () {
    // Re-activate Bootstrap tooltips
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
      return new bootstrap.Tooltip(tooltipTriggerEl);
    });
  });

});
