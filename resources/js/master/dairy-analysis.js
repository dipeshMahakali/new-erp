import { openCreateModal, openEditModal, deleteRecord, openViewModal, restoreRecord } from './common';
import { injectDataTableCSS } from '../utilities/data-table';

document.addEventListener('DOMContentLoaded', function () {

    const section = '#dairy_analysis_modal_section';
    const modal = '#dairy_analysis_modal';
    const form = '#dairy_analysis_form';

    //Create Record
    $(document).on('click', '#add_dairy_analysis', function () {
        let param = { route: dairyAnalysisCreate, section: section, modal: modal };
        openCreateModal(param);
    });
});
