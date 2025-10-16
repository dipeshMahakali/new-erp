import {
  openCreateModal,
  openEditModal,
  deleteRecord,
  openViewModal,
  restoreRecord,
} from "./common";
import { injectDataTableCSS } from "../utilities/data-table";

document.addEventListener("DOMContentLoaded", function () {
  const roleTable = $("#role_table").DataTable({
    processing: true,
    serverSide: true,
    scrollY: 470,
    scrollX: true,
    scrollCollapse: false,
    autoWidth: false,
    stateSave: true,
    ajax: {
      url: roleList,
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
        render: function (data, type, row) {
          let buttons = '<div class="d-flex align-items-center justify-content-center gap-1">';

          // Edit button
          if (!row.deleted_at && row.can.update) {
            buttons += `<span data-id="${row.id}"
                            class="erp-btn-icon btn btn-label-warning btn-icon waves-effect edit-record"
                            data-bs-toggle="tooltip"
                            data-bs-title="Edit">
                          <i class="icon-base text-warning ti tabler-edit"></i>
                        </span>`;
          }

          // View button
          if (!row.deleted_at && row.can.view) {
            buttons += `<span data-id="${row.id}"
                            class="erp-btn-icon btn btn-label-primary btn-icon waves-effect view-record"
                            data-bs-toggle="tooltip"
                            data-bs-title="View">
                          <i class="icon-base text-primary ti tabler-eye"></i>
                        </span>`;
          }

          // Delete / Restore
          if (row.deleted_at && row.can.delete) {
            buttons += `<span data-id="${row.id}"
                            class="erp-btn-icon btn btn-text-secondary rounded-pill waves-effect btn-icon restore-record"
                            data-bs-toggle="tooltip"
                            data-bs-title="Restore">
                          <i class="icon-base text-success ti tabler-restore"></i>
                        </span>`;
          } else if (!row.deleted_at && row.can.delete) {
            buttons += `<span data-id="${row.id}"
                            class="erp-btn-icon btn btn-label-danger btn-icon waves-effect delete-record"
                            data-bs-toggle="tooltip"
                            data-bs-title="Delete">
                          <i class="icon-base text-danger ti tabler-trash"></i>
                        </span>`;
          }

          buttons += '</div>';
          return buttons;
        }
      },
      { data: "name", name: "name" },
      { data: "created_by", name: "created_by" },
      { data: "updated_by", name: "updated_by" },
    ],
  });

  // ===============Start Append Data table css =========================
  const tableConfigs = {
    role_table: ["20px", "120px", "280px", "280px", "280px"],
  };

  injectDataTableCSS(tableConfigs);
  //================End Append Data table css ============================

  const section = "#role_modal_section";
  const modal = "#role_modal";
  const form = "#role_form";

  //Create Record
  $(document).on("click", "#add_role", function () {
    let param = { route: roleCreate, section: section, modal: modal };
    openCreateModal(param);
  });

  // Edit Record
  $(document).on("click", ".edit-record", function () {
    const id = $(this).data("id");    
    if (!id)
      return notyf.open({ type: "warning", message: "Oops! ID missing" });

    let param = {
      route: roleEdit(id),
      section: section,
      modal: modal,
    };

    openEditModal(param);
  });

  // Delete Record
  $(document).on("click", ".delete-record", function (e) {
    e.preventDefault();
    const id = $(this).data("id");    
    if (!id)
      return notyf.open({ type: "warning", message: "Oops! ID missing" });

    let param = { route: roleDestroy(id), table: roleTable };
    deleteRecord(param);
  });

  // View Record
  $(document).on("click", ".view-record", function () {
    const id = $(this).data("id");
    if (!id)
      return notyf.open({ type: "warning", message: "Oops! ID missing" });

    let param = {
      route: roleView(id),
      section: section,
      modal: modal,
      form: form,
    };

    openViewModal(param);
  });

  // Restore Record
  $(document).on("click", ".restore-record", function () {
    const id = $(this).data("id");
    if (!id)
      return notyf.open({ type: "warning", message: "Oops! ID missing" });

    let param = { route: roleRestore(id), table: roleTable };

    restoreRecord(param);
  });

  roleTable.on('draw', function () {
    // Re-activate Bootstrap tooltips
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
      return new bootstrap.Tooltip(tooltipTriggerEl);
    });
  });

});
