// $(document).ready(function () {
//   $(document).on("click", "#addTaxCategory", function () {
//     $.ajax({
//       type: "GET",
//       url: taxCategoryCreate,
//       success: function (response) {
//         // Assuming response contains the HTML for the modal
//         $("#taxCategoryModalSection").html(response.data.html);
//         $("#taxCategoryModal").modal("show");
//       },
//     });
//   });

//   // $('#statusFilter').select2();

//   const select2Fields = ["#statusFilter", "#typeFilter"];
//   select2Fields.forEach(initializeSelect2);

//   $(document).on("click", ".edit-record", function () {
//     const uuid = $(this).data("uuid");
//     if (!uuid) {
//       notyf.open({
//         type: "warning",
//         message: "Oops! Something went wrong",
//       });
//     }

//     $.ajax({
//       type: "POST",
//       url: taxCategoryEdit,
//       data: {
//         uuid: uuid,
//       },
//       success: function (response) {
//         // Assuming response contains the HTML for the modal
//         $("#taxCategoryModalSection").html(response.data.html);
//         $("#taxCategoryModal").modal("show");
//       },
//     });
//   });

//   $(document).on("click", ".view-record", function () {
//     console.log($(this).data("id"));
//   });

//   $(document).on("click", ".delete-record", function (e) {
//     e.preventDefault();

//     const uuid = $(this).data("uuid");

//     Swal.fire({
//         title: "Are you sure?",
//         text: "You won't be able to revert this!",
//         icon: "warning",
//         showCancelButton: true,
//         confirmButtonColor: "#d33",
//         cancelButtonColor: "#6c757d",
//         confirmButtonText: "Yes, delete it!",
//         cancelButtonText: "Cancel",
//     }).then((result) => {
//         if (result.isConfirmed) {
//             $.ajax({
//                 url: url,
//                 type: "DELETE",   // Laravel expects DELETE
//                 data: {
//                     _token: $('meta[name="csrf-token"]').attr("content") // CSRF token
//                 },
//                 beforeSend: function () {
//                     Swal.fire({
//                         title: "Deleting...",
//                         text: "Please wait",
//                         allowOutsideClick: false,
//                         didOpen: () => {
//                             Swal.showLoading();
//                         }
//                     });
//                 },
//                 success: function (response) {
//                     if (typeof LaravelDataTables !== "undefined" && LaravelDataTables["tax-categories-table"]) {
//                         LaravelDataTables["tax-categories-table"].ajax.reload(null, false); // reload without reset
//                     }

//                     Swal.fire({
//                         title: "Deleted!",
//                         text: response.message ?? "Your record has been deleted.",
//                         icon: "success",
//                         timer: 1500,
//                         showConfirmButton: false,
//                     });
//                 },
//                 error: function (xhr) {
//                     let message = "Something went wrong!";
//                     if (xhr.responseJSON && xhr.responseJSON.message) {
//                         message = xhr.responseJSON.message;
//                     }

//                     Swal.fire({
//                         title: "Error!",
//                         text: message,
//                         icon: "error",
//                     });
//                 }
//             });
//         }
//     });
// });

// });

$(document).ready(function () {
  // Create (open modal)
  $(document).on("click", "#addTaxCategory", function () {
    $.ajax({
      type: "GET",
      url: taxCategoryCreate, // GET /create
      success: function (response) {
        $("#taxCategoryModalSection").html(response.data.html);
        $("#taxCategoryModal").modal("show");
      },
      error: function () {
        notyf.open({ type: "error", message: "Failed to load create form" });
      },
    });
  });

  // Init select2 fields
  const select2Fields = ["#statusFilter", "#typeFilter"];
  select2Fields.forEach(initializeSelect2);

  // Edit (open modal)
  $(document).on("click", ".edit-record", function () {
    const uuid = $(this).data("uuid");
    if (!uuid) {
      return notyf.open({
        type: "warning",
        message: "Oops! UUID missing",
      });
    }

    $.ajax({
      type: "GET",
      url: taxCategoryEdit(uuid), // GET /{uuid}/edit
      success: function (response) {
        $("#taxCategoryModalSection").html(response.data.html);
        $("#taxCategoryModal").modal("show");
      },
      error: function () {
        notyf.open({ type: "error", message: "Failed to load edit form" });
      },
    });
  });

  // Delete
  $(document).on("click", ".delete-record", function (e) {
    e.preventDefault();

    const uuid = $(this).data("uuid");
    if (!uuid) {
      return notyf.open({ type: "warning", message: "Oops! UUID missing" });
    }

    Swal.fire({
      title: "Are you sure?",
      text: "You won't be able to revert this!",
      icon: "warning",
      showCancelButton: true,
      confirmButtonColor: "#d33",
      cancelButtonColor: "#6c757d",
      confirmButtonText: "Yes, delete it!",
      cancelButtonText: "Cancel",
    }).then((result) => {
      if (result.isConfirmed) {
        $.ajax({
          url: taxCategoryDestroy(uuid), // DELETE /{uuid}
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
              LaravelDataTables["tax-categories-table"].ajax.reload(
                null,
                false
              ); // reload without reset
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
  });

  // View
  $(document).on("click", ".view-record", function () {
    const uuid = $(this).data("uuid");

    if (!uuid) {
      return notyf.open({
        type: "warning",
        message: "Oops! UUID missing",
      });
    }

    $.ajax({
      type: "GET",
      url: taxCategoryView(uuid), // GET /{uuid}/view
      success: function (response) {
        // Insert modal HTML into container
        $("#taxCategoryModalSection").html(response.data.html);

        // Disable all form inputs/selects for view-only
        $(
          "#taxCategoryForm input, #taxCategoryForm select, #taxCategoryForm textarea"
        )
          .attr("disabled", true);
          // .addClass("form-control-plaintext");

        // Hide save/update button
        $("#saveBtn").hide();

        // Show modal
        $("#taxCategoryModal").modal("show");
      },
      error: function () {
        notyf.open({
          type: "error",
          message: "Failed to load record for viewing",
        });
      },
    });
  });
});
