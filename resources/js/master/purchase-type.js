import {
  openCreateModal,
  openEditModal,
  deleteRecord,
  openViewModal,
  restoreRecord,
} from "./common";
import { injectDataTableCSS } from "../utilities/data-table";

document.addEventListener("DOMContentLoaded", function () {
  const purchaseTypeTable = $("#purchase_type_table").DataTable({
    processing: true,
    serverSide: true,
    scrollY: 470,
    scrollX: true,
    scrollCollapse: false,
    autoWidth: false,
    stateSave: true,
    ajax: {
      url: purchaseTypeList,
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
      { data: "name", name: "name" },
      {
        data: "specify_account",
        name: "specify_account",
        className: "text-center",
      },
      {
        data: "taxation_type",
        name: "taxation_type",
        className: "text-center",
      },
      { data: "region", name: "region" },
      { data: "igst", name: "igst" },
      { data: "cgst", name: "cgst" },
      { data: "sgst", name: "sgst" },
      { data: "status", name: "status" },
      { data: "created_by", name: "created_by" },
      { data: "updated_by", name: "updated_by" },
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
    order: [[2, "asc"]],
  });

  // ===============Start Append Data table css =========================
  const tableConfigs = {
    purchase_type_table: [
      "80px",
      "120px",
      "100px",
      "200px",
      "180px",
      "120px",
      "100px",
      "100px",
      "130px",
      "150px",
      "150px",
    ],
  };

  injectDataTableCSS(tableConfigs);
  //================End Append Data table css ============================

  const section = "#purchase_type_modal_section";
  const modal = "#purchase_type_modal";
  const form = "#purchase_type_form";

  //Create Record
  $(document).on("click", "#add_purchase_type", function () {
    let param = { route: purchaseTypeCreate, section: section, modal: modal };
    openCreateModal(param);
  });

  // Edit Record
  $(document).on("click", ".edit-record", function () {
    const uuid = $(this).data("uuid");
    if (!uuid)
      return notyf.open({ type: "warning", message: "Oops! UUID missing" });

    let param = {
      route: purchaseTypeEdit(uuid),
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

    let param = { route: purchaseTypeDestroy(uuid), table: purchaseTypeTable };
    deleteRecord(param);
  });

  // View Record
  $(document).on("click", ".view-record", function () {
    const uuid = $(this).data("uuid");
    if (!uuid)
      return notyf.open({ type: "warning", message: "Oops! UUID missing" });

    let param = {
      route: purchaseTypeView(uuid),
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

    let param = {
      route: purchaseTypeRestore(uuid),
      table: purchaseTypeTable,
    };

    restoreRecord(param);
  });

  $(document).on("click", "#export_print_btn", function () {
    const format = $(this).data("format");
    printReport(purchaseTypePrint, { format: format });
  });
  $(document).on("click", "#export_xlsx_btn", function () {
    const format = $(this).data("format");
    XlsxReport(purchaseTypeExportExcel, { format: format });
  });
});
