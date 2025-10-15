import { openCreateModal, openEditModal, deleteRecord, openViewModal, restoreRecord } from './common';
import { injectDataTableCSS } from '../utilities/data-table';

document.addEventListener('DOMContentLoaded', function () {
  const itemGroupTable = $('#item_group_table').DataTable({
    processing: true,
    serverSide: true,
    scrollY: 470,
    scrollX: true,
    scrollCollapse: false,
    autoWidth: false,
    stateSave: true,
    ajax: {
      url: itemGroupList,
      type: 'GET'
    },
    columns: [
      { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false , className: 'text-center'},
      { data: 'action', name: 'action', orderable: false, searchable: false },
      { data: 'name', name: 'name' },
      { data: 'status', name: 'status' },
      { data: 'created_by', name: 'created_by' },
      { data: 'updated_by', name: 'updated_by' }
    ],
    order: [[2, 'asc']]
  });

  // ===============Start Append Data table css =========================
  const tableConfigs = {
    item_group_table : ['80px', '100px', '150px', '120px', '100px', '100px', '100px', '130px', '150px', '150px']
  };

  injectDataTableCSS(tableConfigs);
  //================End Append Data table css ============================

  const section = '#item_group_modal_section';
  const modal = '#item_group_modal';
  const form = '#item_group_form';

  //Create Record
  $(document).on('click', '#add_item_group', function () {
    let param = { route: itemGroupCreate, section: section, modal: modal };
    openCreateModal(param);
  });

  // View Record
  $(document).on('click', '.view-record', function () {
    const uuid = $(this).data('uuid');
    if (!uuid) return notyf.open({ type: 'warning', message: 'Oops! UUID missing' });

    let param = {
      route: itemGroupView(uuid),
      section: section,
      modal: modal,
      form: form
    };

    openViewModal(param);
  });

  // Edit Record
  $(document).on('click', '.edit-record', function () {
    const uuid = $(this).data('uuid');
    if (!uuid) return notyf.open({ type: 'warning', message: 'Oops! UUID missing' });

    let param = { route: itemGroupEdit(uuid), section: section, modal: modal };

    openEditModal(param);
  });

  // Delete Record
  $(document).on('click', '.delete-record', function (e) {
    e.preventDefault();
    const uuid = $(this).data('uuid');
    if (!uuid) return notyf.open({ type: 'warning', message: 'Oops! UUID missing' });

    let param = { route: itemGroupDestroy(uuid), table: itemGroupTable };
    deleteRecord(param);
  });

  itemGroupTable.on('draw', function () {
    // Re-activate Bootstrap tooltips
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
      return new bootstrap.Tooltip(tooltipTriggerEl);
    });
  });

});