$(document).ready(function () {
  $(document).on('click', '#addTaxCategory', function () {
    $.ajax({
      type: 'GET',
      url: taxCategoryCreate,
      success: function (response) {
        // Assuming response contains the HTML for the modal
        $('#taxCategoryModalSection').html(response.data.html);
        $('#taxCategoryModal').modal('show');
      }
    });
  });

  // $('#statusFilter').select2();

  const select2Fields = ['#statusFilter','#typeFilter'];
  select2Fields.forEach(initializeSelect2);



});
