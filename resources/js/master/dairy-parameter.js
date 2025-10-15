import { openCreateModal, openEditModal, deleteRecord, openViewModal, restoreRecord } from './common';
import { injectDataTableCSS } from '../utilities/data-table';

document.addEventListener('DOMContentLoaded', function () {
    const dairyParameterTable = $('#dairy_parameter_table').DataTable({
        processing: true,
        serverSide: true,
        scrollY: 470,
        scrollX: true,
        scrollCollapse: false,
        autoWidth: false,
        stateSave: true,
        ajax: {
        url: dairyParameterList ,
        type: 'GET'
        },
        columns: [
        { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false , className: 'text-center'},
        { data: 'action', name: 'action', orderable: false, searchable: false },
        { data: 'condition_id', name: 'condition_id' },
        { data: 'element_id', name: 'element_id' },
        { data: 'guarantee', name: 'guarantee', className: 'text-center' },
        { data: 'status', name: 'status' },
        { data: 'created_by', name: 'created_by' },
        { data: 'updated_by', name: 'updated_by' }
        ],
    });

    // ===============Start Append Data table css =========================
    const tableConfigs = {
        dairy_parameter_table : ['80px', '120px', '200px', '200px', '200px', '100px', '130px', '130px']
    };

    injectDataTableCSS(tableConfigs);
    //================End Append Data table css ============================

    const section = '#dairy_parameter_modal_section';
    const modal = '#dairy_parameter_modal';
    const form = '#dairy_parameter_form';

    //Create Record
    $(document).on('click', '#add_dairy_parameter', function () {
        let param = { route: dairyParameterCreate, section: section, modal: modal };
        openCreateModal(param);
    });

    // View Record
    $(document).on('click', '.view-record', function () {
        const uuid = $(this).data('uuid');
        if (!uuid) return notyf.open({ type: 'warning', message: 'Oops! UUID missing' });

        let param = {
        route: dairyParameterView(uuid),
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

        let param = { route: dairyParameterEdit(uuid), section: section, modal: modal };

        openEditModal(param);
    });

    // Delete Record
    $(document).on('click', '.delete-record', function (e) {
        e.preventDefault();
        const uuid = $(this).data('uuid');
        if (!uuid) return notyf.open({ type: 'warning', message: 'Oops! UUID missing' });

        let param = { route: dairyParameterDestroy(uuid), table: dairyParameterTable };
        deleteRecord(param);
    });

    $(document).on('click', '#export_print_btn', function () {
        const format = $(this).data('format');
        printReport(dairyParameterPrint, { format: format });
    });

    $(document).on('click', '#export_xlsx_btn', function () {
        const format = $(this).data('format');
        XlsxReport(dairyParameterExportExcel, { format: format });
    });

  dairyParameterTable.on('draw', function () {
    // Re-activate Bootstrap tooltips
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
      return new bootstrap.Tooltip(tooltipTriggerEl);
    });
  });

});
