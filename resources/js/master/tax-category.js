// const STORAGE_KEY = 'TaxCategory_Filters';

document.addEventListener('DOMContentLoaded', function () {
  // const taxCategoryTable = $('#taxCategoryTable').DataTable({
  //   processing: true,
  //   serverSide: true,
  //   responsive: true,
  //   ajax: {
  //     url: taxCategoryList,
  //     data: function (d) {
  //       const saved = JSON.parse(localStorage.getItem(STORAGE_KEY) || '{}');
  //       d.type = $('#typeFilter').val() || saved.type?.id || '';
  //       d.name = $('#taxCategoryFilter').val() || saved.name?.id || '';
  //     }
  //   },
  //   columns: [
  //     { data: 'DT_RowIndex', name: 'DT_RowIndex', width: '8%', orderable: false, searchable: false, className:'text-center', title: 'Sr No.' },
  //     { data: 'name', name: 'name', title: 'Name', width: '35%' },
  //     { data: 'type', name: 'type', title: 'Type', width: '15%', className:'text-center' },
  //     { data: 'igst', name: 'igst', title: 'IGST' },
  //     { data: 'cgst', name: 'cgst', title: 'CGST' },
  //     { data: 'sgst', name: 'sgst', title: 'SGST' },
  //     { data: 'status', name: 'status', title: 'status' ,className:'text-center'},
  //     { data: 'action', name: 'action', width: '10%', title: 'Action', orderable: false, searchable: false, className:'text-center' },
  //   ],
  // });
  
  // loadFilters();

  // $(document).on('click', '#showFilters', function () {
  //   saveFilters();
  //   taxCategoryTable.draw();
  // });

  // $(document).on('click', '#resetFilters', function () {
  //   localStorage.removeItem(STORAGE_KEY);
  //   $('#typeFilter').val('').trigger('change'); 
  //   $('#taxCategoryFilter').val(null).trigger('change'); 
  //   taxCategoryTable.draw();
  // });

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

  $(document).on('click', '.restore-record', function () {
    const uuid = $(this).data('uuid');
    if (!uuid) return notyf.open({ type: 'warning', message: 'Oops! UUID missing' });
    restoreRecord(uuid);
  });
});

// function saveFilters() {
//   const filters = {
//     type: {
//       id: $('#typeFilter').val(),
//       text: $('#typeFilter option:selected').text() || ''
//     },
//     name: {
//       id: $('#taxCategoryFilter').val(),
//       text: $('#taxCategoryFilter').find('option:selected').text() || ''
//     }
//   };

//   localStorage.setItem(STORAGE_KEY, JSON.stringify(filters));
// }

// function loadFilters() {
//   const saved = JSON.parse(localStorage.getItem(STORAGE_KEY) || '{}');

//   // Restore typeFilter (AJAX Select2)
//   if (saved.type && saved.type.id) {
//     setSelect2Value($('#typeFilter'), saved.type.id, saved.type.text);
//   }

//   // Restore taxCategoryFilter (AJAX Select2)
//   if (saved.name && saved.name.id) {
//     setSelect2Value($('#taxCategoryFilter'), saved.name.id, saved.name.text);
//   }
// }


// function setSelect2Value($select, id, text) {
//   if (!id) return;
//   if ($select.find("option[value='" + id + "']").length) {
//     $select.val(id).trigger('change');
//   } else {
//     var newOption = new Option(text, id, true, true);
//     $select.append(newOption).trigger('change');
//   }
// }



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
    // text: "You won't be able to revert this!",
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
          if (typeof LaravelDataTables !== "undefined" && LaravelDataTables["tax-categories-table"]) {
              LaravelDataTables["tax-categories-table"].draw();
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

function restoreRecord(uuid) {
  Swal.fire({
    title: 'Are you sure?',
    text: "This record will be restored!",
    icon: 'question',
    showCancelButton: true,
    confirmButtonColor: '#28a745',
    cancelButtonColor: '#6c757d',
    confirmButtonText: 'Yes, restore it!',
    cancelButtonText: 'Cancel'
  }).then(result => {
    if (result.isConfirmed) {
      $.ajax({
        url: taxCategoryRestore(uuid), // your restore route
        type: 'POST',
        data: {
          _token: $('meta[name="csrf-token"]').attr('content')
        },
        beforeSend: function () {
          Swal.fire({
            title: 'Restoring...',
            text: 'Please wait',
            allowOutsideClick: false,
            didOpen: () => {
              Swal.showLoading();
            }
          });
        },
        success: function (response) {
          // Refresh DataTable if exists
          if (typeof LaravelDataTables !== "undefined" && LaravelDataTables["tax-categories-table"]) {
              LaravelDataTables["tax-categories-table"].draw();
          }

          Swal.fire({
            title: 'Restored!',
            text: response.message ?? 'Your record has been restored.',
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