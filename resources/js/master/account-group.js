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
  const accountGroupTable = $("#accountGroupTable").DataTable({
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
      { data: "type", name: "type", className: "text-center"},
      {
        data: "parent_group",
        name: "parent_group",
        orderable: false,
        searchable: false,
      },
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
    accountGroupTable: ['80px', '120px', '300px', '150px', '300px','110px', '150px', '150px']
  };

  injectDataTableCSS(tableConfigs);
  //================End Append Data table css ============================

  const section = "#accountGroupModalSection";
  const modal = "#accountGroupModal";
  const form = "#accountGroupForm";

  //Create Record
  $(document).on("click", "#addAccountGroup", function () {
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
  $(document).on("click", "#exportPrintBtn", function () {
    const format = $(this).data("format");
    printReport(accountGroupPrint, { format: format });
  });
  $(document).on("click", "#exportXlsxBtn", function () {
    const format = $(this).data("format");
    XlsxReport(accountGroupExportExcel, { format: format });
  });
});

$(document).ready(function () {
  // Create (open modal)
  // $(document).on("click", "#addAccountGroup", function () {
  //   $.ajax({
  //     type: "GET",
  //     url: accountGroupCreate, // GET /create
  //     success: function (response) {
  //       $("#accountGroupModalSection").html(response.data.html);
  //       $("#accountGroupModal").modal("show");
  //     },
  //     error: function () {
  //       notyf.open({ type: "error", message: "Failed to load create form" });
  //     },
  //   });
  // });
  // Init select2 fields
  // const select2Fields = ["#statusFilter", "#typeFilter"];
  // select2Fields.forEach(initializeSelect2);
  // Edit (open modal)
  // $(document).on("click", ".edit-record", function () {
  //   const uuid = $(this).data("uuid");
  //   if (!uuid) {
  //     return notyf.open({
  //       type: "warning",
  //       message: "Oops! UUID missing",
  //     });
  //   }
  //   $.ajax({
  //     type: "GET",
  //     url: accountGroupEdit(uuid), // GET /{uuid}/edit
  //     success: function (response) {
  //       $("#accountGroupModalSection").html(response.data.html);
  //       $("#accountGroupModal").modal("show");
  //     },
  //     error: function () {
  //       notyf.open({ type: "error", message: "Failed to load edit form" });
  //     },
  //   });
  // });
  // // Delete
  // $(document).on("click", ".delete-record", function (e) {
  //   e.preventDefault();
  //   const uuid = $(this).data("uuid");
  //   if (!uuid) {
  //     return notyf.open({ type: "warning", message: "Oops! UUID missing" });
  //   }
  //   Swal.fire({
  //     title: "Are you sure?",
  //     text: "You won't be able to revert this!",
  //     icon: "warning",
  //     showCancelButton: true,
  //     confirmButtonColor: "#d33",
  //     cancelButtonColor: "#6c757d",
  //     confirmButtonText: "Yes, delete it!",
  //     cancelButtonText: "Cancel",
  //   }).then((result) => {
  //     if (result.isConfirmed) {
  //       $.ajax({
  //         url: accountGroupDestroy(uuid), // DELETE /{uuid}
  //         type: "DELETE",
  //         data: {
  //           _token: $('meta[name="csrf-token"]').attr("content"),
  //         },
  //         beforeSend: function () {
  //           Swal.fire({
  //             title: "Deleting...",
  //             text: "Please wait",
  //             allowOutsideClick: false,
  //             didOpen: () => {
  //               Swal.showLoading();
  //             },
  //           });
  //         },
  //         success: function (response) {
  //           if (
  //             typeof LaravelDataTables !== "undefined" &&
  //             LaravelDataTables["account-group-table"]
  //           ) {
  //             LaravelDataTables["account-group-table"].ajax.reload(
  //               null,
  //               false
  //             ); // reload without reset
  //           }
  //           Swal.fire({
  //             title: "Deleted!",
  //             text: response.message ?? "Your record has been deleted.",
  //             icon: "success",
  //             timer: 1500,
  //             showConfirmButton: false,
  //           });
  //         },
  //         error: function (xhr) {
  //           let message = "Something went wrong!";
  //           if (xhr.responseJSON && xhr.responseJSON.message) {
  //             message = xhr.responseJSON.message;
  //           }
  //           Swal.fire({
  //             title: "Error!",
  //             text: message,
  //             icon: "error",
  //           });
  //         },
  //       });
  //     }
  //   });
  // });
  // View
  // $(document).on("click", ".view-record", function () {
  //   const uuid = $(this).data("uuid");
  //   if (!uuid) {
  //     return notyf.open({
  //       type: "warning",
  //       message: "Oops! UUID missing",
  //     });
  //   }
  //   $.ajax({
  //     type: "GET",
  //     url: accountGroupView(uuid), // GET /{uuid}/view
  //     success: function (response) {
  //       // Insert modal HTML into container
  //       $("#accountGroupModalSection").html(response.data.html);
  //       // Disable all form inputs/selects for view-only
  //       $(
  //         "#accountGroupForm input, #accountGroupForm select, #accountGroupForm textarea"
  //       )
  //         .attr("disabled", true);
  //         // .addClass("form-control-plaintext");
  //       // Hide save/update button
  //       $("#saveBtn").hide();
  //       // Show modal
  //       $("#accountGroupModal").modal("show");
  //     },
  //     error: function () {
  //       notyf.open({
  //         type: "error",
  //         message: "Failed to load record for viewing",
  //       });
  //     },
  //   });
  // });
});
