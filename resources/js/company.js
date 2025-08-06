// import '../assets/vendor/libs/@form-validation/popular.js';
// import '../assets/vendor/libs/@form-validation/bootstrap5.js';
// import '../assets/vendor/libs/@form-validation/auto-focus.js';

('use strict');

$(document).ready(function () {
  const country = $('#country');

  // select2 (Country)
  if (country.length) {
    country.wrap('<div class="position-relative"></div>');
    country.select2({
      placeholder: 'Select country',
      dropdownParent: country.parent()
    });
  }

  // Vertical Wizard
  const wizardCompanyDetails = document.querySelector('#wizard-company-details');

  if (wizardCompanyDetails !== undefined && wizardCompanyDetails !== null) {
    const wizardCompanyDetailsForm = wizardCompanyDetails.querySelector('#wizard-company-details-form');

    const wizardPropertyListingFormStep1 = wizardCompanyDetailsForm.querySelector('#company-details');
    const wizardPropertyListingFormStep2 = wizardCompanyDetailsForm.querySelector('#user-assign-details');

    const wizardPropertyListingNext = [].slice.call(wizardCompanyDetailsForm.querySelectorAll('.btn-next'));
    const wizardPropertyListingPrev = [].slice.call(wizardCompanyDetailsForm.querySelectorAll('.btn-prev'));

    const validationStepper = new Stepper(wizardCompanyDetails, { linear: true });

    const FormValidation1 = FormValidation.formValidation(wizardPropertyListingFormStep1, {
      fields: {
        name: { validators: { notEmpty: { message: 'Please enter Company name' } } },
        print_name: { validators: { notEmpty: { message: 'Please enter Print Company name' } } },
        email: { validators: { emailAddress: { message: 'Please enter Valid Email' } } }
      },
      plugins: {
        trigger: new FormValidation.plugins.Trigger(),
        bootstrap5: new FormValidation.plugins.Bootstrap5({
          eleValidClass: '',
          rowSelector: '.form-control-validation'
        }),
        autoFocus: new FormValidation.plugins.AutoFocus(),
        // defaultSubmit: new FormValidation.plugins.DefaultSubmit(),
        submitButton: new FormValidation.plugins.SubmitButton()
      },
      init: instance => {
        instance.on('plugins.message.placed', function (e) {
          if (e.element.parentElement.classList.contains('input-group')) {
            e.element.parentElement.insertAdjacentElement('afterend', e.messageElement);
          }
        });
      }
    }).on('core.form.valid', function () {
      validationStepper.next();
    });

    wizardPropertyListingNext.forEach(item => {
      item.addEventListener('click', event => {
        switch (validationStepper._currentIndex) {
          case 0:
            FormValidation1.validate();
            break;
          // case 1:
          //   FormValidation2.validate();
          //   break;
          default:
            break;
        }
      });
    });

    wizardPropertyListingPrev.forEach(item => {
      item.addEventListener('click', event => {
        validationStepper.previous();
      });
    });
  }

  $('#name').focus();
  $('#name').on('input', function () {
    $('#printName').val($(this).val());
  });

  // Init DataTable
  const dt_user_table = document.querySelector('.datatable-user');
  if (dt_user_table) {
    let tableTitle = document.createElement('h5');
    tableTitle.classList.add('card-title', 'mb-0', 'text-md-start', 'text-center', 'pb-md-0', 'pb-6');
    tableTitle.innerHTML = 'User List(select user for company access )';

    // const dt_basic = new DataTable(dt_user_table, {
    //   ajax: assetsPath + 'json/table-datatable.json',
    //   columns: [
    //     { data: 'id' },
    //     { data: 'id', orderable: false, render: DataTable.render.select() },
    //     { data: 'user_name' },
    //     { data: 'role' }
    //   ],
    //   columnDefs: [
    //     {
    //       className: 'control',
    //       orderable: false,
    //       searchable: false,
    //       responsivePriority: 2,
    //       targets: 0,
    //       render: function () {
    //         return '';
    //       }
    //     },
    //     {
    //       targets: 1,
    //       orderable: false,
    //       responsivePriority: 3,
    //       render: function (data, type, row, meta) {
    //         return `<input type="checkbox" class="dt-checkboxes form-check-input" value="${row.id}">`;
    //       },
    //       checkboxes: {
    //         selectAllRender: '<input type="checkbox" class="form-check-input">'
    //       }
    //     },
    //     { targets: 2 },
    //     { responsivePriority: 1, targets: 3 }
    //   ],
    //   select: {
    //     style: 'multi',
    //     selector: 'td:nth-child(2)'
    //   },
    //   scrollY: 300,
    //   order: [[2, 'desc']],
    //   layout: {
    //     top2Start: {
    //       rowClass: 'row card-header flex-column flex-md-row border-bottom mx-0 px-3',
    //       features: [tableTitle]
    //     },
    //     topStart: {
    //       rowClass: 'row mx-0 px-3 my-0 justify-content-between border-bottom',
    //       features: [
    //         {
    //           pageLength: {
    //             menu: [10, 25, 50, 100],
    //             text: 'Show_MENU_entries'
    //           }
    //         }
    //       ]
    //     },
    //     topEnd: { search: { placeholder: '' } },
    //     bottomStart: {
    //       rowClass: 'row mx-3 justify-content-between',
    //       features: ['info']
    //     },
    //     bottomEnd: 'paging'
    //   },
    //   language: {
    //     paginate: {
    //       next: '<i class="icon-base ti tabler-chevron-right scaleX-n1-rtl icon-18px"></i>',
    //       previous: '<i class="icon-base ti tabler-chevron-left scaleX-n1-rtl icon-18px"></i>',
    //       first: '<i class="icon-base ti tabler-chevrons-left scaleX-n1-rtl icon-18px"></i>',
    //       last: '<i class="icon-base ti tabler-chevrons-right scaleX-n1-rtl icon-18px"></i>'
    //     }
    //   },
    //   initComplete: function () {
    //     const tableApi = this.api(); // Get full DataTable API instance
    //     setTimeout(() => {
    //       tableApi.columns.adjust();
    //       tableApi.responsive.recalc();
    //     }, 300);
    //   }
    // });

    // Optional: ResizeObserver for cards or tabs

    const dt_basic = new DataTable(dt_user_table, {
      ajax: assetsPath + 'json/table-datatable.json',
      columns: [{ data: 'id' }, { data: null, orderable: false }, { data: 'user_name' }, { data: 'role' }],
      columnDefs: [
        {
          targets: 1,
          orderable: false,
          render: function (data, type, row, meta) {
            return `<input type="checkbox" class="dt-checkboxes form-check-input" value="${row.id}">`;
          }
        },
        {
          className: 'control',
          orderable: false,
          searchable: false,
          responsivePriority: 2,
          targets: 0,
          render: function () {
            return '';
          }
        },
        { targets: 2 },
        { responsivePriority: 1, targets: 3 }
      ],
      select: {
        style: 'multi',
        selector: 'td:nth-child(2) input[type="checkbox"]'
      },
      scrollY: 300,
      order: [[2, 'desc']],
      layout: {
        top2Start: {
          rowClass: 'row card-header flex-column flex-md-row border-bottom mx-0 px-3',
          features: [tableTitle]
        },
        topStart: {
          rowClass: 'row mx-0 px-3 my-0 justify-content-between border-bottom',
          features: [
            {
              pageLength: {
                menu: [10, 25, 50, 100],
                text: 'Show_MENU_entries'
              }
            }
          ]
        },
        topEnd: { search: { placeholder: '' } },
        bottomStart: {
          rowClass: 'row mx-3 justify-content-between',
          features: ['info']
        },
        bottomEnd: 'paging'
      },
      language: {
        paginate: {
          next: '<i class="icon-base ti tabler-chevron-right scaleX-n1-rtl icon-18px"></i>',
          previous: '<i class="icon-base ti tabler-chevron-left scaleX-n1-rtl icon-18px"></i>',
          first: '<i class="icon-base ti tabler-chevrons-left scaleX-n1-rtl icon-18px"></i>',
          last: '<i class="icon-base ti tabler-chevrons-right scaleX-n1-rtl icon-18px"></i>'
        }
      },
      initComplete: function () {
        const tableApi = this.api();

        setTimeout(() => {
          tableApi.columns.adjust();
          tableApi.responsive.recalc();
        }, 300);

        // Select-all functionality - only attach once
        $('#select-all')
          .off('change')
          .on('change', function () {
            const isChecked = $(this).is(':checked');

            // Update all visible checkboxes
            tableApi.rows({ search: 'applied' }).every(function () {
              const $node = $(this.node());
              const checkbox = $node.find('input.dt-checkboxes');
              checkbox.prop('checked', isChecked);
            });
          });

        // Keep header checkbox synced with individual selections
        $(tableApi.table().body()).on('change', 'input.dt-checkboxes', function () {
          const totalCheckboxes = tableApi.rows({ search: 'applied' }).nodes().toArray().length;
          const checkedCheckboxes = $(tableApi.table().body()).find('input.dt-checkboxes:checked').length;

          $('#select-all').prop('checked', totalCheckboxes === checkedCheckboxes);
          $('#select-all').prop('indeterminate', checkedCheckboxes > 0 && checkedCheckboxes < totalCheckboxes);
        });
      },

      drawCallback: function () {
        // Re-sync the select-all checkbox state after redraw
        const tableApi = this.api();
        const totalCheckboxes = tableApi.rows({ search: 'applied' }).nodes().toArray().length;
        const checkedCheckboxes = $(tableApi.table().body()).find('input.dt-checkboxes:checked').length;

        $('#select-all').prop('checked', totalCheckboxes === checkedCheckboxes && totalCheckboxes > 0);
        $('#select-all').prop('indeterminate', checkedCheckboxes > 0 && checkedCheckboxes < totalCheckboxes);
      }
    });

    $(dt_user_table).on('change', 'input.dt-checkboxes', function () {
      const $row = $(this).closest('tr');
      const isChecked = $(this).is(':checked');

      if (isChecked) {
        dt_basic.row($row).select(); // select the row in DataTables
      } else {
        dt_basic.row($row).deselect(); // deselect the row in DataTables
      }
    });

    const card = dt_user_table.closest('.card');
    if (card && window.ResizeObserver) {
      const observer = new ResizeObserver(() => {
        dt_basic.columns.adjust();
        dt_basic.responsive.recalc();
      });
      observer.observe(card);
    }
  }

  $('#wizard-company-details-form').on('submit', function (e) {
    e.preventDefault();
    let data = $(this).serializeArray();

    const selectedIds = getSelectedValues();
    console.log('selectedIds-=>=>=>', selectedIds);

    data.push({ name: 'company_access_user_ids[]', value: selectedIds });

    // selectedIds.forEach(id => {
    //   formData.append('company_access_user_ids[]', id);
    // });

    $.ajax({
      type: 'POST',
      url: companyStore,
      data: data,
      success: function (response) {}
    });
  });
});

// function getSelectedCheckboxValues() {
//   let selectedValues = [];

//   $('.datatable-user tbody tr.selected').each(function () {
//     let checkbox = $(this).find('input.dt-checkboxes');
//     if (checkbox.length) {
//       selectedValues.push(checkbox.val());
//     } else {
//       console.log('No checkbox found in row');
//     }
//   });

//   console.log('selectedValues', selectedValues);

//   return selectedValues;
// }

// Get all checked checkbox values
function getSelectedValues() {
  const selectedValues = [];
  $('input.dt-checkboxes:checked').each(function () {
    selectedValues.push($(this).val());
  });
  return selectedValues;
}
