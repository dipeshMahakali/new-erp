$.ajax({
  type: 'get',
  url: '/select-company/modal',
  success: function (response) {
    console.log(response);

    $('#modalContainer').html(response.data.html);

    $('#selectCompanyModal').modal('show');
  }
});
