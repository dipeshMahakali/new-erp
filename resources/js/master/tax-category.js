const STORAGE_KEY = "TaxCategory_Filters";

document.addEventListener("DOMContentLoaded", function () {
  const taxCategoryTable = $("#taxCategoryTable").DataTable({
    processing: true,
    serverSide: true,
    responsive: true,
    ajax: {
      url: taxCategoryList,
      type: "GET", 
    },
    columns: [
      {
        data: "DT_RowIndex",
        name: "DT_RowIndex",
        orderable: false,
        searchable: false,
        className: "text-center",
        width: "8%",
      },
      {
        data: "action",
        name: "action",
        orderable: false,
        searchable: false,
        className: "text-center",
        width: "10%",
      },
      { data: "name", name: "name", width: "35%" },
      { data: "type", name: "type", className: "text-center", width: "15%" },
      { data: "igst", name: "igst", className: "text-end me-3" },
      { data: "cgst", name: "cgst", className: "text-end me-3" },
      { data: "sgst", name: "sgst", className: "text-end me-3" },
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
    order: [[2, "asc"]], // Default order by "Name"
  });

  // loadFilters();

  $(document).on("click", "#showFilters", function () {
    saveFilters();
    taxCategoryTable.draw();
  });

  $(document).on("click", "#resetFilters", function () {
    localStorage.removeItem(STORAGE_KEY);
    $("#typeFilter").val("").trigger("change");
    $("#taxCategoryFilter").val(null).trigger("change");
    taxCategoryTable.draw();
  });

  $(document).on("click", "#addTaxCategory", openCreateModal);

  $(document).on("click", ".edit-record", function () {
    const uuid = $(this).data("uuid");
    if (!uuid)
      return notyf.open({ type: "warning", message: "Oops! UUID missing" });
    openEditModal(uuid);
  });

  $(document).on("click", ".delete-record", function (e) {
    e.preventDefault();
    const uuid = $(this).data("uuid");
    if (!uuid)
      return notyf.open({ type: "warning", message: "Oops! UUID missing" });
    deleteRecord(uuid);
  });

  $(document).on("click", ".view-record", function () {
    const uuid = $(this).data("uuid");
    if (!uuid)
      return notyf.open({ type: "warning", message: "Oops! UUID missing" });
    openViewModal(uuid);
  });

  $(document).on("click", ".restore-record", function () {
    const uuid = $(this).data("uuid");
    if (!uuid)
      return notyf.open({ type: "warning", message: "Oops! UUID missing" });
    restoreRecord(uuid);
  });
  $(document).on("click", "#exportPrintBtn", function () {
    const format = $(this).data("format");
    printTaxCategory(format);
  });
  $(document).on("click", "#exportXlsxBtn", function () {
    const format = $(this).data("format");
    exportTaxCategory(format);
  });
});

function printTaxCategory(format) {
  $.ajax({
    url: taxCategoryPrint,
    data: {
      format: format,
    },
    success: function (response) {
      console.log(response);

      if (response.success) {
        let html = response.data.html;
        let w = window.open("", "_blank");
        w.document.write(html);
        w.document.close();
        w.print();
      } else {
        Swal.fire({
          icon: "error",
          title: "Failed",
          text: response.message || "Could not generate print preview.",
        });
      }
    },
    error: function (xhr) {
      if (xhr.responseJSON && xhr.responseJSON.errors) {
        let errors = xhr.responseJSON.errors;
        let msg = Object.values(errors).flat().join("\n");
        Swal.fire({
          icon: "error",
          title: "Validation Error",
          text: msg,
        });
      } else {
        Swal.fire({
          icon: "error",
          title: "Error",
          text: "Something went wrong. Please try again.",
        });
      }
    },
  });
}

function exportTaxCategory(format) {
  $.ajax({
    type: "GET",
    url: taxCategoryExportExcel,
    data: {
      format: format,
    },
    success: function (response) {
      console.log("response", response);

      if (response.success) {
        let fileUrl = response.data.file_url;
        let fileName = response.data.file_name;
        const link = document.createElement("a");
        link.href = fileUrl;
        link.download = fileName;
        link.click();

        Swal.fire({
          icon: "success",
          title: "Export Successful",
          text: `File "${fileName}" has been downloaded.`,
        });
      } else {
        Swal.fire({
          icon: "error",
          title: "Failed",
          text: response.message || "Export failed. Please try again.",
        });
      }
    },
    error: function (xhr) {
      if (xhr.responseJSON && xhr.responseJSON.errors) {
        let errors = xhr.responseJSON.errors;
        let msg = Object.values(errors).flat().join("\n");
        Swal.fire({
          icon: "error",
          title: "Validation Error",
          text: msg,
        });
      } else {
        Swal.fire({
          icon: "error",
          title: "Error",
          text: "Something went wrong. Please try again.",
        });
      }
    },
  });
}

function openCreateModal() {
  $.ajax({
    type: "GET",
    url: taxCategoryCreate,
    success: function (response) {
      $("#taxCategoryModalSection").html(response.data.html);
      $("#taxCategoryModal").modal("show");
    },
    error: function () {
      notyf.open({ type: "error", message: "Failed to load create form" });
    },
  });
}

function openEditModal(uuid) {
  $.ajax({
    type: "GET",
    url: taxCategoryEdit(uuid),
    success: function (response) {
      $("#taxCategoryModalSection").html(response.data.html);
      $("#taxCategoryModal").modal("show");
    },
    error: function () {
      notyf.open({ type: "error", message: "Failed to load edit form" });
    },
  });
}

function deleteRecord(uuid) {
  Swal.fire({
    title: "Are you sure?",
    // text: "You won't be able to revert this!",
    icon: "warning",
    showCancelButton: true,
    confirmButtonColor: "#d33",
    cancelButtonColor: "#6c757d",
    confirmButtonText: "Yes, delete it!",
    cancelButtonText: "Cancel",
  }).then((result) => {
    if (result.isConfirmed) {
      $.ajax({
        url: taxCategoryDestroy(uuid),
        type: "DELETE",
        data: {
          _token: $('meta[name="csrf-token"]').attr("content"),
        },
        beforeSend: function () {
          Swal.fire({
            title: "Deleting...",
            text: "Please wait",
            allowOutsideClick: false,
            didOpen: () => {
              Swal.showLoading();
            },
          });
        },
        success: function (response) {
          if (
            typeof LaravelDataTables !== "undefined" &&
            LaravelDataTables["tax-categories-table"]
          ) {
            LaravelDataTables["tax-categories-table"].draw();
          }

          Swal.fire({
            title: "Deleted!",
            text: response.message ?? "Your record has been deleted.",
            icon: "success",
            timer: 1500,
            showConfirmButton: false,
          });
        },
        error: function (xhr) {
          let message = "Something went wrong!";
          if (xhr.responseJSON && xhr.responseJSON.message) {
            message = xhr.responseJSON.message;
          }

          Swal.fire({
            title: "Error!",
            text: message,
            icon: "error",
          });
        },
      });
    }
  });
}

function restoreRecord(uuid) {
  Swal.fire({
    title: "Are you sure?",
    text: "This record will be restored!",
    icon: "question",
    showCancelButton: true,
    confirmButtonColor: "#28a745",
    cancelButtonColor: "#6c757d",
    confirmButtonText: "Yes, restore it!",
    cancelButtonText: "Cancel",
  }).then((result) => {
    if (result.isConfirmed) {
      $.ajax({
        url: taxCategoryRestore(uuid), // your restore route
        type: "POST",
        data: {
          _token: $('meta[name="csrf-token"]').attr("content"),
        },
        beforeSend: function () {
          Swal.fire({
            title: "Restoring...",
            text: "Please wait",
            allowOutsideClick: false,
            didOpen: () => {
              Swal.showLoading();
            },
          });
        },
        success: function (response) {
          // Refresh DataTable if exists
          if (
            typeof LaravelDataTables !== "undefined" &&
            LaravelDataTables["tax-categories-table"]
          ) {
            LaravelDataTables["tax-categories-table"].draw();
          }

          Swal.fire({
            title: "Restored!",
            text: response.message ?? "Your record has been restored.",
            icon: "success",
            timer: 1500,
            showConfirmButton: false,
          });
        },
        error: function (xhr) {
          let message = "Something went wrong!";
          if (xhr.responseJSON && xhr.responseJSON.message) {
            message = xhr.responseJSON.message;
          }

          Swal.fire({
            title: "Error!",
            text: message,
            icon: "error",
          });
        },
      });
    }
  });
}

function openViewModal(uuid) {
  $.ajax({
    type: "GET",
    url: taxCategoryView(uuid),
    success: function (response) {
      $("#taxCategoryModalSection").html(response.data.html);

      $(
        "#taxCategoryForm input, #taxCategoryForm select, #taxCategoryForm textarea"
      ).attr("disabled", true);

      $("#saveBtn").hide();
      $("#taxCategoryModal").modal("show");
    },
    error: function () {
      notyf.open({
        type: "error",
        message: "Failed to load record for viewing",
      });
    },
  });
}
