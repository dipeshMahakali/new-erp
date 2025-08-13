$(document).ready(function () {
  var dataSet = [
    {
      srNo: 1,
      name: 'Tiger Nixon',
      position: 'System Architect',
      office: 'Edinburgh',
      age: 61,
      startDate: '2011-04-25',
      salary: '$320,800'
    },
    {
      srNo: 2,
      name: 'Garrett Winters',
      position: 'Accountant',
      office: 'Tokyo',
      age: 63,
      startDate: '2011-07-25',
      salary: '$170,750'
    },
    {
      srNo: 3,
      name: 'Ashton Cox',
      position: 'Junior Technical Author',
      office: 'San Francisco',
      age: 66,
      startDate: '2009-01-12',
      salary: '$86,000'
    },
    {
      srNo: 4,
      name: 'Cedric Kelly',
      position: 'Senior Javascript Developer',
      office: 'Edinburgh',
      age: 22,
      startDate: '2012-03-29',
      salary: '$433,060'
    },
    {
      srNo: 5,
      name: 'Airi Satou',
      position: 'Accountant',
      office: 'Tokyo',
      age: 33,
      startDate: '2008-11-28',
      salary: '$162,700'
    }
  ];

  $('#example').DataTable({
    data: dataSet,
    columns: [
      { data: 'srNo' },
      { data: 'name' },
      { data: 'position' },
      { data: 'office' },
      { data: 'age' },
      { data: 'startDate' },
      { data: 'salary' },
      {
        targets: -1,
        title: 'Actions',
        searchable: false,
        orderable: false,
        render: (data, type, full, meta) => {
          return `
            <div class="d-flex align-items-center">
              <a href="javascript:;" class="btn btn-text-secondary rounded-pill waves-effect btn-icon delete-record">
                <i class="icon-base ti tabler-trash icon-22px"></i>
              </a>
              <a href="" class="btn btn-text-secondary rounded-pill waves-effect btn-icon">
                <i class="icon-base ti tabler-eye icon-22px"></i>
              </a>
              <a href="javascript:;" class="btn btn-text-secondary rounded-pill waves-effect btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                <i class="icon-base ti tabler-dots-vertical icon-22px"></i>
              </a>
              <div class="dropdown-menu dropdown-menu-end m-0">
                <a href="javascript:;" class="dropdown-item">Edit</a>
                <a href="javascript:;" class="dropdown-item">Suspend</a>
              </div>
            </div>
          `;
        }
      }
    ]
  });

  $(document).on('click', '.open-master-modal', function () {
    let type = $(this).data('type');
    let action = $(this).data('action');
    openMasterModal(type, action);
  });
});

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
