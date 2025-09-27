import {
  openCreateModal,
  openEditModal,
  deleteRecord,
  openViewModal,
  restoreRecord,
} from "./common";
import { injectDataTableCSS } from "../utilities/data-table";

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
  const form = "#company_form";

  const select2Ids = ["country_id", "state_id",'type_of_dealer'];

  select2Ids.forEach((element) => {
    let id = `#${element}`;
    $(id).select2();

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

  $('#name').focus();
});
