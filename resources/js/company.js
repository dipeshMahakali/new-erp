'use strict';

$(document).ready(function () {
  const country = $('#country');

  // select2 (Country)

  if (country) {
    country.wrap('<div class="position-relative"></div>');
    country.select2({
      placeholder: 'Select country',
      dropdownParent: country.parent()
    });
  }

  // Vertical Wizard
  // --------------------------------------------------------------------

  const wizardCompanyDetails = document.querySelector('#wizard-company-details');

  if (typeof wizardCompanyDetails !== undefined && wizardCompanyDetails !== null) {
    // Wizard form
    const wizardCompanyDetailsForm = wizardCompanyDetails.querySelector('#wizard-company-details-form');

    // Wizard steps
    const wizardPropertyListingFormStep1 = wizardCompanyDetailsForm.querySelector('#company-details');
    const wizardPropertyListingFormStep2 = wizardCompanyDetailsForm.querySelector('#user-assign-details');

    const wizardPropertyListingNext = [].slice.call(wizardCompanyDetailsForm.querySelectorAll('.btn-next'));
    // console.log(wizardPropertyListingNext);

    const wizardPropertyListingPrev = [].slice.call(wizardCompanyDetailsForm.querySelectorAll('.btn-prev'));

    const validationStepper = new Stepper(wizardCompanyDetails, {
      linear: true
    });

    // Personal Details
    const FormValidation1 = FormValidation.formValidation(wizardPropertyListingFormStep1, {
      fields: {
        // * Validate the fields here based on your requirements
        name: {
          validators: {
            notEmpty: {
              message: 'Please enter Company name'
            }
          }
        },
        print_name: {
          validators: {
            notEmpty: {
              message: 'Please enter Print Company name'
            }
          }
        },
        legal_name: {
          validators: {
            notEmpty: {
              message: 'Please enter Legal Company name'
            }
          }
        }
      },

      plugins: {
        trigger: new FormValidation.plugins.Trigger(),
        bootstrap5: new FormValidation.plugins.Bootstrap5({
          // Use this for enabling/changing valid/invalid class
          // eleInvalidClass: '',
          eleValidClass: '',
          rowSelector: '.form-control-validation'
        }),
        autoFocus: new FormValidation.plugins.AutoFocus(),
        submitButton: new FormValidation.plugins.SubmitButton()
      },
      init: instance => {
        instance.on('plugins.message.placed', function (e) {
          //* Move the error message out of the `input-group` element
          if (e.element.parentElement.classList.contains('input-group')) {
            e.element.parentElement.insertAdjacentElement('afterend', e.messageElement);
          }
        });
      }
    }).on('core.form.valid', function () {
      // Jump to the next step when all fields in the current step are valid
      validationStepper.next();
    });

    // Property Details
    const FormValidation2 = FormValidation.formValidation(wizardPropertyListingFormStep2, {
      fields: {
        // * Validate the fields here based on your requirements

        plPropertyType: {
          validators: {
            notEmpty: {
              message: 'Please select property type'
            }
          }
        },
        plZipCode: {
          validators: {
            notEmpty: {
              message: 'Please enter zip code'
            },
            stringLength: {
              min: 4,
              max: 10,
              message: 'The zip code must be more than 4 and less than 10 characters long'
            }
          }
        }
      },
      plugins: {
        trigger: new FormValidation.plugins.Trigger(),
        bootstrap5: new FormValidation.plugins.Bootstrap5({
          // Use this for enabling/changing valid/invalid class
          // eleInvalidClass: '',
          eleValidClass: '',
          rowSelector: function (field, ele) {
            // field is the field name & ele is the field element
            switch (field) {
              case 'plAddress':
                return '.form-control-validation';
              default:
                return '.form-control-validation';
            }
          }
        }),
        autoFocus: new FormValidation.plugins.AutoFocus(),
        submitButton: new FormValidation.plugins.SubmitButton()
      }
    }).on('core.form.valid', function () {
      // Jump to the next step when all fields in the current step are valid
      validationStepper.next();
    });

    // select2 (Property type)
    const plPropertyType = $('#plPropertyType');
    if (plPropertyType.length) {
      plPropertyType.wrap('<div class="position-relative"></div>');
      plPropertyType
        .select2({
          placeholder: 'Select property type',
          dropdownParent: plPropertyType.parent()
        })
        .on('change', function () {
          // Revalidate the color field when an option is chosen
          FormValidation2.revalidateField('plPropertyType');
        });
    }

    // // Property Features
    // const FormValidation3 = FormValidation.formValidation(wizardPropertyListingFormStep3, {
    //   fields: {
    //     // * Validate the fields here based on your requirements
    //   },
    //   plugins: {
    //     trigger: new FormValidation.plugins.Trigger(),
    //     bootstrap5: new FormValidation.plugins.Bootstrap5({
    //       // Use this for enabling/changing valid/invalid class
    //       // eleInvalidClass: '',
    //       eleValidClass: '',
    //       rowSelector: '.form-control-validation'
    //     }),
    //     autoFocus: new FormValidation.plugins.AutoFocus(),
    //     submitButton: new FormValidation.plugins.SubmitButton()
    //   }
    // }).on('core.form.valid', function () {
    //   validationStepper.next();
    // });

    // // Property Area
    // const FormValidation4 = FormValidation.formValidation(wizardPropertyListingFormStep4, {
    //   fields: {
    //     // * Validate the fields here based on your requirements
    //   },
    //   plugins: {
    //     trigger: new FormValidation.plugins.Trigger(),
    //     bootstrap5: new FormValidation.plugins.Bootstrap5({
    //       // Use this for enabling/changing valid/invalid class
    //       // eleInvalidClass: '',
    //       eleValidClass: '',
    //       rowSelector: '.form-control-validation'
    //     }),
    //     autoFocus: new FormValidation.plugins.AutoFocus(),
    //     submitButton: new FormValidation.plugins.SubmitButton()
    //   }
    // }).on('core.form.valid', function () {
    //   // Jump to the next step when all fields in the current step are valid
    //   validationStepper.next();
    // });

    // // Price Details
    // const FormValidation5 = FormValidation.formValidation(wizardPropertyListingFormStep5, {
    //   fields: {
    //     // * Validate the fields here based on your requirements
    //   },
    //   plugins: {
    //     trigger: new FormValidation.plugins.Trigger(),
    //     bootstrap5: new FormValidation.plugins.Bootstrap5({
    //       // Use this for enabling/changing valid/invalid class
    //       // eleInvalidClass: '',
    //       eleValidClass: '',
    //       rowSelector: '.form-control-validation'
    //     }),
    //     autoFocus: new FormValidation.plugins.AutoFocus(),
    //     submitButton: new FormValidation.plugins.SubmitButton()
    //   }
    // }).on('core.form.valid', function () {
    //   // You can submit the form
    //   // wizardPropertyListingForm.submit()
    //   // or send the form data to server via an Ajax request
    //   // To make the demo simple, I just placed an alert
    //   alert('Submitted..!!');
    // });

    wizardPropertyListingNext.forEach(item => {
      item.addEventListener('click', event => {
        // When click the Next button, we will validate the current step
        switch (validationStepper._currentIndex) {
          case 0:
            FormValidation1.validate();
            break;

          case 1:
            FormValidation2.validate();
            break;

          case 2:
            FormValidation3.validate();
            break;

          case 3:
            FormValidation4.validate();
            break;

          case 4:
            FormValidation5.validate();
            break;

          default:
            break;
        }
      });
    });

    wizardPropertyListingPrev.forEach(item => {
      item.addEventListener('click', event => {
        switch (validationStepper._currentIndex) {
          case 4:
            validationStepper.previous();
            break;

          case 3:
            validationStepper.previous();
            break;

          case 2:
            validationStepper.previous();
            break;

          case 1:
            validationStepper.previous();
            break;

          case 0:

          default:
            break;
        }
      });
    });
  }

  $('#name').focus();

  $('#name').on('input', function () {
    let companyName = $(this).val();
    $('#printName').val(companyName);
    $('#legalName').val(companyName);
  });
});
