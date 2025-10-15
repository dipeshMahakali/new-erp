import { openCreateModal, openEditModal, deleteRecord, openViewModal, restoreRecord } from './common';
import { injectDataTableCSS } from '../utilities/data-table';

document.addEventListener('DOMContentLoaded', function () {
    const conditionTable = $('#condition_table').DataTable({
        processing: true,
        serverSide: true,
        scrollY: 470,
        scrollX: true,
        scrollCollapse: false,
        autoWidth: false,
        stateSave: true,
        ajax: {
        url: conditionList,
        type: 'GET'
        },
        columns: [
        { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false , className: 'text-center'},
        { data: 'action', name: 'action', orderable: false, searchable: false },
        { data: 'name', name: 'name' },
        { data: 'print_name', name: 'print_name' },
        { data: 'status', name: 'status' },
        { data: 'created_by', name: 'created_by' },
        { data: 'updated_by', name: 'updated_by' }
        ],
    });

    // ===============Start Append Data table css =========================
    const tableConfigs = {
        condition_table : ['80px', '120px', '300px', '300px', '210px', '150px', '150px']
    };

    injectDataTableCSS(tableConfigs);
    //================End Append Data table css ============================

    const section = '#condition_modal_section';
    const modal = '#condition_modal';
    const form = '#condition_form';

    //Create Record
    $(document).on('click', '#add_condition', function () {
        let param = { route: conditionCreate, section: section, modal: modal };
        openCreateModal(param);
    });
      // View Record
    $(document).on('click', '.view-record', function () {
        const uuid = $(this).data('uuid');
        if (!uuid) return notyf.open({ type: 'warning', message: 'Oops! UUID missing' });

        let param = {
        route: conditionView(uuid),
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

        let param = { route: conditionEdit(uuid), section: section, modal: modal };

        openEditModal(param);
    });

    // Delete Record
    $(document).on('click','.delete-record',function(){
        const uuid = $(this).data('uuid');
        if(!uuid) return notyf.open({type:'warning',message:'Oops! UUID missing'});
        
        let param = {route:conditionDestroy(uuid),table:conditionTable};
        deleteRecord(param);
    })

    $(document).on('click', '#export_print_btn', function () {
        const format = $(this).data('format');
        printReport(conditionPrint, { format: format });
    });
    $(document).on('click', '#export_xlsx_btn', function () {
        const format = $(this).data('format');
        XlsxReport(conditionExportExcel, { format: format });
    });

  conditionTable.on('draw', function () {
    // Re-activate Bootstrap tooltips
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
      return new bootstrap.Tooltip(tooltipTriggerEl);
    });
  });

});