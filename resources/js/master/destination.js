import {
  openCreateModal,
  openEditModal,
  deleteRecord,
  openViewModal,
  restoreRecord,
} from "./common";
import { injectDataTableCSS } from "../utilities/data-table";

document.addEventListener("DOMContentLoaded", function () {
  const destinationTable = $("#destination_table").DataTable({
    processing: true,
    serverSide: true,
    scrollY: 470,
    scrollX: true,
    scrollCollapse: false,
    autoWidth: false,
    stateSave: true,
    ajax: {
      url: destinationList,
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
      { data: "contact_person_name", name: "contact_person_name" },
      { data: "email", name: "email" },
      { data: "kms", name: "kms" },
      { data: "address_one", name: "address_one" },
      { data: "address_two", name: "address_two" },
      { data: "country_id", name: "country_id" },
      { data: "state_id", name: "state_id" },
      { data: "city", name: "city" },
      { data: "district", name: "district" },
      { data: "taluka", name: "taluka" },
      { data: "postal_code", name: "postal_code" },
      { data: "mobile_number", name: "mobile_number" },
      { data: "phone_number", name: "phone_number" },
      { data: "status", name: "status" },
      { data: "created_by", name: "created_by" },
      { data: "updated_by", name: "updated_by" },
    ],
  });

  // ===============Start Append Data table css =========================
  const tableConfigs = {
    destination_table: [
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

  const section = "#destination_modal_section";
  const modal = "#destination_modal";
  const form = "#destination_form";

  //Create Record
  $(document).on("click", "#add_destination", function () {
    let param = { route: destinationCreate, section: section, modal: modal };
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

    let param = { route: destinationDestroy(uuid), table: destinationTable };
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

    let param = { route: destinationRestore(uuid), table: destinationTable };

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

  destinationTable.on('draw', function () {
    // Re-activate Bootstrap tooltips
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
      return new bootstrap.Tooltip(tooltipTriggerEl);
    });
  });

});
