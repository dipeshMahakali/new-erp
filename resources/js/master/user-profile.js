import { openCreateModal, openEditModal, deleteRecord, openViewModal, restoreRecord } from './common';

document.addEventListener('DOMContentLoaded', function () {
    // Edit User Data
    // Edit Record
  $(document).on('click', '#editProfile', function () {
    const uuid = $(this).val();
    console.log("uuid",uuid);
    if (!uuid) return notyf.open({ type: 'warning', message: 'Oops! UUID missing' });

    let param = { route: userProfileEdit(uuid), section: section, modal: modal };

    openEditModal(param);
  });
});