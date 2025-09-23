
export function openCreateModal({route, section, modal}) {
    $.ajax({
        type: "GET",
        url: route,
        dataType: "json",

        beforeSend: function () {
            blockElement("body");
        },

        success: function (response) {
            if (response.success && response.data && response.data.html) {
                $(section).html(response.data.html);
                $(modal).modal("show");
            } else {
                notyf.open({
                    type: "error",
                    message: response.message || "Unexpected response format",
                });
            }
        },

        error: function (xhr, status, error) {
            let errorMsg = "Failed to load create form";

            if (xhr.responseJSON && xhr.responseJSON.message) {
                errorMsg = xhr.responseJSON.message;
            } else if (xhr.status === 0) {
                errorMsg = "Network error. Please check your connection.";
            } else if (xhr.status >= 500) {
                errorMsg = "Server error (" + xhr.status + "). Please try again later.";
            }

            notyf.open({
                type: "error",
                message: errorMsg,
            });

            console.error("AJAX Error:", {
                status: xhr.status,
                response: xhr.responseText,
                error: error,
            });
        },

        complete: function () {
            unblockElement("body");
        },
    });
}

export function openEditModal({route, section, modal}) {
    $.ajax({
        type: "GET",
        url: route,
        dataType: "json",
        beforeSend: function () {
            blockElement("body");
        },

        success: function (response) {
          
            if (response.success && response.data && response.data.html) {
                $(section).html(response.data.html);
                $(modal).modal("show");
            } else {
                notyf.open({
                    type: "error",
                    message: response.message || "Unexpected response format",
                });
            }
        },

        error: function (xhr, status, error) {
            let errorMsg = "Failed to load create form";

            if (xhr.responseJSON && xhr.responseJSON.message) {
                errorMsg = xhr.responseJSON.message;
            } else if (xhr.status === 0) {
                errorMsg = "Network error. Please check your connection.";
            } else if (xhr.status >= 500) {
                errorMsg = "Server error (" + xhr.status + "). Please try again later.";
            }

            notyf.open({
                type: "error",
                message: errorMsg,
            });

            console.error("AJAX Error:", {
                status: xhr.status,
                response: xhr.responseText,
                error: error,
            });
        },

        complete: function () {
            unblockElement("body");
        },
    });
}

export function deleteRecord({route, table}) {
    Swal.fire({
      title: "Delete Record?",
      html: "Are you sure? This record will be <b>permanently removed</b>. Do you want to continue?",
      icon: "warning",
      showCancelButton: true,
      confirmButtonColor: "#d33",
      cancelButtonColor: "#6c757d",
      confirmButtonText: "Yes, delete it!",
      cancelButtonText: "Cancel",
      focusCancel: true 
    }).then((result) => {
      if (result.isConfirmed) {
        $.ajax({
          url: route,
          type: "DELETE",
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
            if (typeof table !== "undefined" && $.fn.dataTable.isDataTable(table)) {
                table.draw(false); 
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

export function restoreRecord({route, table}) {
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
          url: route,
          type: "POST",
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
            if (typeof table !== "undefined" && $.fn.dataTable.isDataTable(table)) {
                table.draw(false); 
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

export function openViewModal({route, section, modal, form}) {
    if (!route || !section || !modal || !form) {
        console.error("Missing required parameters for openViewModal");
        Swal.fire({
            icon: "error",
            title: "Error",
            text: "Some required parameters are missing.",
        });
        return;
    }

    $.ajax({
        type: "GET",
        url: route,
        dataType: "json",
        beforeSend: function () {
            if (typeof blockElement === "function") {
                blockElement("body");
            }
        },
        success: function (response) {
            if (!response || !response.success) {
                Swal.fire({
                    icon: "error",
                    title: "Error",
                    text: response?.message || "Failed to fetch data",
                });
                return;
            }

            if (!response.data || !response.data.html) {
                Swal.fire({
                    icon: "error",
                    title: "Error",
                    text: "Invalid response format",
                });
                return;
            }

            $(section).html(response.data.html);

            $(`${form} input, ${form} select, ${form} textarea`).prop("disabled", true);

            $(`${form} #saveBtn`).hide();

            $(modal).modal("show");
        },
        error: function (xhr, status, error) {
            console.error("AJAX Error:", status, error);
            Swal.fire({
                icon: "error",
                title: "Error",
                text: "Failed to load record. Please try again.",
            });
        },
        complete: function () {
            if (typeof unblockElement === "function") {
                unblockElement("body");
            }
        },
    });
}