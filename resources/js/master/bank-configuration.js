import { openCreateModal, openEditModal, deleteRecord, openViewModal, restoreRecord } from './common';
import { injectDataTableCSS } from '../utilities/data-table';

document.addEventListener('DOMContentLoaded', function () {
  const bankConfigurationTable = $('#bank_configuration_table').DataTable({
    processing: true,
    serverSide: true,
    scrollY: 470,
    scrollX: true,
    scrollCollapse: false,
    autoWidth: false,
    stateSave: true,
    ajax: {
      url: bankConfigurationList,
      type: 'GET'
    },
    columns: [
      { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false, className: 'text-center' },
      { data: 'action', name: 'action', className: 'text-center', orderable: false, searchable: false },
      { data: 'bank_id', name: 'bank_id', className: 'text-center' },
      { data: 'rtgs_id', name: 'rtgs_id', className: 'text-center' },
      { data: 'cheque_id', name: 'cheque_id', className: 'text-center' },
      { data: 'status', name: 'status', className: 'text-center' },
      { data: 'created_by', name: 'created_by', className: 'text-center' },
      { data: 'updated_by', name: 'updated_by', className: 'text-center' }
    ],
    order: [[2, 'asc']]
  });

  // ===============Start Append Data table css =========================
  const tableConfigs = {
    bank_configuration_table: ['80px', '120px', '200px', '200px', '200px', '100px', '140px', '140px']
  };

  injectDataTableCSS(tableConfigs);
  //================End Append Data table css ============================

  const section = '#bank_configuration_modal_section';
  const modal = '#bank_configuration_modal';
  const form = '#bank_configuration_form';

  //Create Record
  $(document).on('click', '#add_bank_configuration', function () {
    let param = { route: bankConfigurationCreate, section: section, modal: modal };
    openCreateModal(param);
  });
  // View Record
  $(document).on('click', '.view-record', function () {
    const uuid = $(this).data('uuid');
    if (!uuid) return notyf.open({ type: 'warning', message: 'Oops! UUID missing' });

    let param = {
      route: bankConfigurationView(uuid),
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

    let param = { route: bankConfigurationEdit(uuid), section: section, modal: modal };

    openEditModal(param);
  });

  // Delete Record
  $(document).on('click', '.delete-record', function (e) {
    e.preventDefault();
    const uuid = $(this).data('uuid');
    if (!uuid) return notyf.open({ type: 'warning', message: 'Oops! UUID missing' });

    let param = { route: bankConfigurationDestroy(uuid), table: bankConfigurationTable };
    deleteRecord(param);
  });

  // Restore Record
  $(document).on('click', '.restore-record', function () {
    const uuid = $(this).data('uuid');
    if (!uuid) return notyf.open({ type: 'warning', message: 'Oops! UUID missing' });

    let param = { route: bankConfigurationRestore(uuid), table: bankConfigurationTable };

    restoreRecord(param);
  });

  bankConfigurationTable.on('draw', function () {
    // Re-activate Bootstrap tooltips
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
      return new bootstrap.Tooltip(tooltipTriggerEl);
    });
  });

});
