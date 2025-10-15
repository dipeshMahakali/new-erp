import {
  openCreateModal,
  openEditModal,
  deleteRecord,
  openViewModal,
  restoreRecord,
} from "./common";
import { injectDataTableCSS } from "../utilities/data-table";

document.addEventListener("DOMContentLoaded", function () {
  const userTable = $("#user_table").DataTable({
    processing: true,
    serverSide: true,
    scrollY: 470,
    scrollX: true,
    scrollCollapse: false,
    autoWidth: false,
    stateSave: true,
    ajax: {
      url: userList,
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
      {data: "email", name: "email" },
      {data:"username", name: "username" },
      { data: "status", name: "status" },
      { data: "created_by", name: "created_by" },
      { data: "updated_by", name: "updated_by" },
    ],
  });

  // ===============Start Append Data table css =========================
  const tableConfigs = {
    user_table: ["80px", "120px", "240px", "180px"],
  };

  injectDataTableCSS(tableConfigs);
  //================End Append Data table css ============================

  const section = "#user_modal_section";
  const modal = "#user_modal";
  const form = "#user_form";

  //Create Record
  $(document).on("click", "#add_user", function () {
    let param = { route: userCreate, section: section, modal: modal };
    openCreateModal(param);
  });

  // Edit Record
  $(document).on("click", ".edit-record", function () {
    const id = $(this).data("id");    
    if (!id)
      return notyf.open({ type: "warning", message: "Oops! ID missing" });

    let param = {
      route: userEdit(id),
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

    let param = { route: userDestroy(id), table: userTable };
    deleteRecord(param);
  });

  // View Record
  $(document).on("click", ".view-record", function () {
    const id = $(this).data("id");
    if (!id)
      return notyf.open({ type: "warning", message: "Oops! ID missing" });

    let param = {
      route: userView(id),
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

    let param = { route: userRestore(id), table: userTable };

    restoreRecord(param);
  });

});
