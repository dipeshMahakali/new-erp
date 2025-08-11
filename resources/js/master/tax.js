$(document).ready(function () {
  $('#example').DataTable({
    pageLength: 25
  });

  $(document).on('click', '.open-master-modal', function () {
    let type = $(this).data('type');
    let action = $(this).data('action');
    openMasterModal(type, action);
  });
});

const select2Fields = ['#type'];
select2Fields.forEach(initializeSelect2);

function openMasterModal(type, action, id = null) {
  let url = `/masters/${type}/${action}` + (id ? `/${id}` : '');

  $.get(url, function (response) {
    $('#masterModalTitle').text(id ? 'Edit ' + capitalize(type) : 'Add ' + capitalize(type));
    $('#masterModalBody').html(response.html);
    $('#masterModal').modal('show');
  });
}

function capitalize(str) {
  return str.charAt(0).toUpperCase() + str.slice(1);
}
