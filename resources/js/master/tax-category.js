document.addEventListener('DOMContentLoaded', function () {
  const taxCategoryTable = $('#taxCategoryTable').DataTable({
    processing: true,
    serverSide: true,
    responsive: true,
    ajax: {
      url: taxCategoryList,
      data: function (d) {
        const saved = JSON.parse(localStorage.getItem(STORAGE_KEY) || '{}');
        d.status = $('#statusFilter').val() || saved.status || '';
        d.name = $('#taxCategoryFilter').val() || saved.name?.id || '';
      }
    },
    columns: [
      { data: 'DT_RowIndex', name: 'DT_RowIndex', width: '8%', orderable: false, searchable: false , className:'text-center',  title: 'Sr No.'},
      { data: 'name', name: 'name' ,title: 'Name',width: '35%',},
      { data: 'type', name: 'type' ,title: 'Type', width: '15%', className:'text-center'},
      { data: 'igst', name: 'name' ,title: 'IGST'},
      { data: 'cgst', name: 'name' ,title: 'CGST'},
      { data: 'sgst', name: 'name' ,title: 'SGST'},
      { data: 'action', name: 'name'  ,width: '10%', title: 'Action', orderable: false, searchable: false, className:'text-center'},
    ],
  });
  
  loadFilters();

  const select2Fields = ['#typeFilter'];
  select2Fields.forEach(initializeSelect2);


  
  $(document).on('click', '#showFilters', function () {
    saveFilters();
    taxCategoryTable.draw();
  });

  $(document).on('click', '#resetFilters', function () {
    
    localStorage.removeItem(STORAGE_KEY);
  
    
    $('#statusFilter').val('').trigger('change'); 
    $('#taxCategoryFilter').val(null).trigger('change'); 
  
    
    taxCategoryTable.draw();
  });

  $(document).on('click', '#addTaxCategory', openCreateModal);

  $(document).on('click', '.edit-record', function () {
    const uuid = $(this).data('uuid');
    if (!uuid) return notyf.open({ type: 'warning', message: 'Oops! UUID missing' });
    openEditModal(uuid);
  });

  $(document).on('click', '.delete-record', function (e) {
    e.preventDefault();
    const uuid = $(this).data('uuid');
    if (!uuid) return notyf.open({ type: 'warning', message: 'Oops! UUID missing' });
    deleteRecord(uuid);
  });

  $(document).on('click', '.view-record', function () {
    const uuid = $(this).data('uuid');
    if (!uuid) return notyf.open({ type: 'warning', message: 'Oops! UUID missing' });
    openViewModal(uuid);
  });
});


const STORAGE_KEY = 'TaxCategory_Filters';

function setSelect2Value($select, id, text) {
  if (!id) return;

  if ($select.find("option[value='" + id + "']").length) {
    $select.val(id).trigger('change');
  } else {
    var newOption = new Option(text, id, true, true);
    $select.append(newOption).trigger('change');
  }
}

function saveFilters() {
  const filters = {
    status: $('#statusFilter').val(),
    name: {
      id: $('#taxCategoryFilter').val(),
      text: $('#taxCategoryFilter').find('option:selected').text()
    }
  };
  localStorage.setItem(STORAGE_KEY, JSON.stringify(filters));
}

function loadFilters() {
  const saved = JSON.parse(localStorage.getItem(STORAGE_KEY) || '{}');

  if (saved.status) {
    $('#statusFilter').val(saved.status).trigger('change');
  }

  if (saved.name) {
    setSelect2Value($('#taxCategoryFilter'), saved.name.id, saved.name.text);
  }
}


function openCreateModal() {
  $.ajax({
    type: 'GET',
    url: taxCategoryCreate,
    success: function (response) {
      $('#taxCategoryModalSection').html(response.data.html);
      $('#taxCategoryModal').modal('show');
    },
    error: function () {
      notyf.open({ type: 'error', message: 'Failed to load create form' });
    }
  });
}

function openEditModal(uuid) {
  $.ajax({
    type: 'GET',
    url: taxCategoryEdit(uuid),
    success: function (response) {
      $('#taxCategoryModalSection').html(response.data.html);
      $('#taxCategoryModal').modal('show');
    },
    error: function () {
      notyf.open({ type: 'error', message: 'Failed to load edit form' });
    }
  });
}

function deleteRecord(uuid) {
  Swal.fire({
    title: 'Are you sure?',
    text: "You won't be able to revert this!",
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#d33',
    cancelButtonColor: '#6c757d',
    confirmButtonText: 'Yes, delete it!',
    cancelButtonText: 'Cancel'
  }).then(result => {
    if (result.isConfirmed) {
      $.ajax({
        url: taxCategoryDestroy(uuid),
        type: 'DELETE',
        data: {
          _token: $('meta[name="csrf-token"]').attr('content')
        },
        beforeSend: function () {
          Swal.fire({
            title: 'Deleting...',
            text: 'Please wait',
            allowOutsideClick: false,
            didOpen: () => {
              Swal.showLoading();
            }
          });
        },
        success: function (response) {
          if ($.fn.DataTable.isDataTable('#taxCategoryTable')) {
            $('#taxCategoryTable').DataTable().ajax.reload(null, false); // false = keep current page
        }

          Swal.fire({
            title: 'Deleted!',
            text: response.message ?? 'Your record has been deleted.',
            icon: 'success',
            timer: 1500,
            showConfirmButton: false
          });
        },
        error: function (xhr) {
          let message = 'Something went wrong!';
          if (xhr.responseJSON && xhr.responseJSON.message) {
            message = xhr.responseJSON.message;
          }

          Swal.fire({
            title: 'Error!',
            text: message,
            icon: 'error'
          });
        }
      });
    }
  });
}

function openViewModal(uuid) {
  $.ajax({
    type: 'GET',
    url: taxCategoryView(uuid),
    success: function (response) {
      $('#taxCategoryModalSection').html(response.data.html);

      
      $('#taxCategoryForm input, #taxCategoryForm select, #taxCategoryForm textarea')
        .attr('disabled', true);

      $('#saveBtn').hide();
      $('#taxCategoryModal').modal('show');
    },
    error: function () {
      notyf.open({
        type: 'error',
        message: 'Failed to load record for viewing'
      });
    }
  });
}