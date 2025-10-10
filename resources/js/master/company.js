import {
  isValidDateDMY,
  dateMask,
  formatDateToYMD
} from '../utilities/index.js';

document.addEventListener("DOMContentLoaded", function () {
  // const taxCategoryTable = $('#tax_category_table').DataTable({
  //   processing: true,
  //   serverSide: true,
  //   scrollY: 470,
  //   scrollX: true,
  //   scrollCollapse: false,
  //   autoWidth: false,
  //   stateSave: true,
  //   ajax: {
  //     url: taxCategoryList,
  //     type: 'GET'
  //   },
  //   columns: [
  //     { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false , className: 'text-center'},
  //     { data: 'action', name: 'action', orderable: false, searchable: false },
  //     { data: 'name', name: 'name' },
  //     { data: 'type', name: 'type', className: 'text-center' },
  //     { data: 'zero_tax_type', name: 'zero_tax_type', className: 'text-center' },
  //     { data: 'igst', name: 'igst' },
  //     { data: 'cgst', name: 'cgst' },
  //     { data: 'sgst', name: 'sgst' },
  //     { data: 'status', name: 'status' },
  //     { data: 'created_by', name: 'created_by' },
  //     { data: 'updated_by', name: 'updated_by' }
  //   ],
  //   // columnDefs: [
  //   //     { targets: 0, className: 'text-center', width: '80px', sWidth: '80px' },
  //   //     { targets: 1, className: 'text-center', width: '120px', sWidth: '120px' },
  //   //     { targets: 2, width: '300px', sWidth: '300px' },
  //   //     { targets: 3, className: 'text-center', width: '120px', sWidth: '120px' },
  //   //     { targets: 4, className: 'text-center', width: '160px', sWidth: '160px' },
  //   //     { targets: 5, className: 'text-end me-3', width: '100px', sWidth: '100px' },
  //   //     { targets: 6, className: 'text-end me-3', width: '100px', sWidth: '100px' },
  //   //     { targets: 7, className: 'text-end me-3', width: '100px', sWidth: '100px' },
  //   //     { targets: 8, className: 'text-center', width: '110px', sWidth: '110px' },
  //   //     { targets: 9, className: 'text-center text-nowrap', width: '120px', sWidth: '120px' },
  //   //     { targets: 10, className: 'text-center text-nowrap', width: '120px', sWidth: '120px' }
  //   // ],
  //   order: [[2, 'asc']]
  // });

  // // ===============Start Append Data table css =========================
  // const tableConfigs = {
  //   tax_category_table : ['80px', '120px', '400px', '120px', '180px', '100px', '100px', '100px', '130px', '150px', '150px']
  // };

  // injectDataTableCSS(tableConfigs);
  //================End Append Data table css ============================

  // const section = '#tax_category_modal_section';
  // const modal = '#tax_category_modal';

  const companyForm = document.getElementById("company_form");
  const companyFormValidation = FormValidation.formValidation(companyForm, {
    fields: {
      name: {
        validators: { notEmpty: { message: "Please enter Company name" } },
      },
      print_name: {
        validators: {
          notEmpty: { message: "Please enter Company Print name" },
        },
      },
      legal_name: {
        validators: {
          notEmpty: { message: "Please enter Company Legal name" },
        },
      },
      country_id: {
        validators: { notEmpty: { message: "Please select Country" } },
      },
      state_id: {
        validators: { notEmpty: { message: "Please select State" } },
      },
      type_of_dealer: {
        validators: { notEmpty: { message: "Please select Type of Dealer" } },
      },

      mobile_number: {
        validators: {
          regexp: {
            regexp: /^[6-9]\d{9}$/,
            message: "Enter a valid 10-digit mobile number",
          },
          stringLength: {
            min: 10,
            max: 10,
            message: "Mobile number must be exactly 10 digits",
          },
        },
      },
      email: {
        validators: {
          emailAddress: {
            message: "Enter a valid email address",
          },
          regexp: {
            regexp: /^[^\s@]+@[^\s@]+\.[^\s@]+$/,
            message: "Email format is not valid",
          },
        },
      },
      financial_year_start: {
        validators: { notEmpty: { message: "Please select Year Start From" } },
        // validators: {
        //   notEmpty: {
        //     message: "Please select Year Start From",
        //   },
        //   regexp: {
        //     regexp: /^\d{4}-\d{2}-\d{2}$/,
        //     message: "Date must be in YYYY-MM-DD format",
        //   },
        //   callback: {
        //     message: "Invalid date",
        //     callback: function (value) {
        //       let input = $("#financial_year_start").val();
        //       let formatted = moment(input, "DD-MM-YYYY").format("YYYY-MM-DD");
        //       return moment(formatted, "YYYY-MM-DD", true).isValid();
        //     },
        //   },
        // },
      },
      gst_number: {
        validators: {
          callback: {
            message:
              "GST Number is required for Registered, Composition and UIN Holder dealers",
            callback: function (input) {
              const gstNumber = input.value;

              const value = document.getElementById("type_of_dealer").value;

              if (
                value === "registered" ||
                value === "composition" ||
                value === "uni_holder"
              ) {
                if (!gstNumber || gstNumber.trim() === "") {
                  return {
                    valid: false,
                    message: "Please enter GST Number for selected dealer type",
                  };
                }
              }

              return { valid: true };
            },
          },
        },
      },
    },
    plugins: {
      trigger: new FormValidation.plugins.Trigger(),
      bootstrap5: new FormValidation.plugins.Bootstrap5({
        eleValidClass: "",
        rowSelector: ".form-control-validation",
      }),
      autoFocus: new FormValidation.plugins.AutoFocus(),
      // submitButton: new FormValidation.plugins.SubmitButton(),
    },
    init: (instance) => {
      instance.on("plugins.message.placed", function (e) {
        if (e.element.parentElement.classList.contains("input-group")) {
          e.element.parentElement.insertAdjacentElement(
            "afterend",
            e.messageElement
          );
        }
      });
    },
  });

  let financialYearStart = document.querySelector('.financial_year_start');
  
  dateMask(financialYearStart);

  $(document).on("blur", "#financial_year_start", function () {
    let date = $(this).val();
    if(!isValidDateDMY(date)){
      $(this).val("");
      companyFormValidation.revalidateField("financial_year_start");
    }
  })

  $("#company_form").on("submit", function (e) {
    // console.log("call this");

    e.preventDefault();
    companyFormValidation.validate().then(function (status) {
      if (status !== "Valid") return;

      let formData = $(companyForm).serializeArray();

      let uuid = $('input[name="uuid"]').val();
      let formMode = $('input[name="form_mode"]').val();
      let url = formMode === "create" ? companyStore : companyUpdate(uuid);
      let method = formMode === "create" ? "POST" : "PUT";

      let swalLoading;

      formData.forEach(field => {
        if (field.name === 'financial_year_start') {
          field.value = formatDateToYMD(field.value);
        }
      });

      $.ajax({
        url,
        type: method,
        data: formData,
        beforeSend: () => {
          // Show Swal loader
          swalLoading = Swal.fire({
            title: "Creating Company",
            text: "Please wait...",
            allowOutsideClick: false,
            didOpen: () => {
              Swal.showLoading();
            },
          });

          // Optional: disable save button
          setLoading(
            "#save_btn",
            true,
            formMode === "create" ? "Saving.." : "Updating.."
          );
        },
        success: function (res) {
          Swal.close(); // close loader

          Swal.fire({
            title: "Success",
            text: res.message ?? "Saved successfully!",
            icon: "success",
            confirmButtonText: "OK",
            allowOutsideClick: false,
          }).then((result) => {
            if (result.isConfirmed) {
              location.reload();
            }
          });

          if ($.fn.dataTable.isDataTable("#company_table"))
            $("#company_table").DataTable().draw(false);
        },
        error: function (xhr) {
          Swal.close(); // close loader
          $(".text-danger").remove();

          if (xhr.status === 422) {
            $.each(xhr.responseJSON.errors, function (k, v) {
              let input = $(`#company_form [name="${k}"]`);
              if (input.length)
                input.after(`<span class="text-danger">${v[0]}</span>`);
            });
          } else {
            notyf.open({
              type: "error",
              message: xhr.responseJSON?.message ?? "Something went wrong!",
            });
          }
        },
        complete: () => {
          // Re-enable button
          setLoading(
            "#save_btn",
            false,
            formMode === "create" ? "Save" : "Update"
          );
        },
      });
    });
  });

  const select2Ids = ["country_id", "state_id", "type_of_dealer"];

  select2Ids.forEach((element) => {
    let id = `#${element}`;
    $(id).each(function () {
      var $this = $(this);
      $this.wrap('<div class="position-relative"></div>').select2({
        dropdownParent: $this.parent()
      });
    });

    $(id).on("select2:open", function () {
      let searchInput = $(this)
        .data("select2")
        .$dropdown.find(".select2-search__field");

      searchInput.on("keydown", function (event) {
        if (event.which === 13) {
          $(id).select2("close");
          if (typeof moveFocusToNextField === "function") {
            moveFocusToNextField($(id));
          }
        }
      });
    });
  });

  $(document).on("click", "#export_print_btn", function () {
    const format = $(this).data("format");
    printReport(taxCategoryPrint, { format: format });
  });
  $(document).on("click", "#export_xlsx_btn", function () {
    const format = $(this).data("format");
    XlsxReport(taxCategoryExportExcel, { format: format });
  });

  $(document).on("change", "#type_of_dealer", function () {
    let value = $(this).val();
    if (value == "unregistered") {
      $("#gst_number").val("");
      $("#gst_number").attr("readonly", true);
    } else {
      $("#gst_number").attr("readonly", false);
    }
  });

  $(document).on("input paste", "[data-transform]", function () {
    let $el = $(this);
    let value = $el.val();

    if (!value) {
      switch ($el.data("transform")) {
        case "gst_number":
          $("#pan").val("");
          break;
        case "name":
          $("#print_name, #legal_name").val("");
          break;
      }
      return;
    }

    switch ($el.data("transform")) {
      case "lower":
        $el.val(value.toLowerCase());
        break;

      case "upper":
        $el.val(value.toUpperCase());
        break;

      case "pan":
        $el.val(value.replace(/[^A-Z0-9]/gi, "").toUpperCase());
        break;

      case "mobile_number":
         
        value = value.replace(/[^0-9]/g, "").substring(0, 10);
        $el.val(value);
        break;

      case "gst_number":
         
        value = value.replace(/[^A-Z0-9]/gi, "").toUpperCase();
        $el.val(value);

        if (value.length >= 15) {
          let pan = value.substring(2, value.length - 3);
           
          pan = pan.replace(/[^A-Z0-9]/gi, "").toUpperCase();
          $("#pan").val(pan);
        }
        break;

      case "name":
         
        $("#print_name, #legal_name").val(value);
        break;
    }
  });

  $("#name").focus();
});
