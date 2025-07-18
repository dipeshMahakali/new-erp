/**
 *  Pages Authentication
 */
'use strict';

document.addEventListener('DOMContentLoaded', function () {
  (() => {
    const formAuthentication = document.querySelector('#formAuthentication');

    // Form validation for Add new record
    if (formAuthentication && typeof FormValidation !== 'undefined') {
      FormValidation.formValidation(formAuthentication, {
        fields: {
          email: {
            validators: {
              notEmpty: {
                message: 'Please enter your email'
              },
              emailAddress: {
                message: 'Please enter a valid email address'
              }
            }
          },
          password: {
            validators: {
              notEmpty: {
                message: 'Please enter your password'
              },
              stringLength: {
                min: 6,
                message: 'Password must be more than 6 characters'
              }
            }
          }
        },
        plugins: {
          trigger: new FormValidation.plugins.Trigger(),
          bootstrap5: new FormValidation.plugins.Bootstrap5({
            eleValidClass: '',
            rowSelector: '.form-control-validation'
          }),
          submitButton: new FormValidation.plugins.SubmitButton(),
          defaultSubmit: new FormValidation.plugins.DefaultSubmit(),
          autoFocus: new FormValidation.plugins.AutoFocus()
        },
        init: instance => {
          instance.on('plugins.message.placed', e => {
            if (e.element.parentElement.classList.contains('input-group')) {
              e.element.parentElement.insertAdjacentElement('afterend', e.messageElement);
            }
          });

          // instance.on('core.form.valid', function () {
          //   const formData = $(formAuthentication).serialize();

          //   $.ajax({
          //     type: 'POST',
          //     url: login,
          //     data: formData,
          //     beforeSend: function () {
          //       $('#loginSpinner').removeClass('d-none');
          //       $('#loginBtn').prop('disabled', true);
          //     },
          //     success: function (response) {
          //       if (response.status) {
          //         window.location.href = '/';
          //       }
          //     },
          //     error: function (xhr) {
          //       if (xhr.status === 403) {
          //         Swal.fire({
          //           icon: 'warning',
          //           // title: 'Info',
          //           text: xhr.responseJSON?.message || 'Please contact the administrator.',
          //           customClass: {
          //             icon: 'animate__animated animate__tada',
          //             confirmButton: 'btn btn-primary waves-effect waves-light'
          //           },
          //           buttonsStyling: false,
          //           confirmButtonText: 'OK, Got it!'
          //         }).then(() => {
          //           window.location.reload();
          //         });

          //         return;
          //       }

          //       let errorMessage = 'An error occurred. Please try again.';

          //       if (xhr.responseJSON && xhr.responseJSON.message) {
          //         errorMessage = xhr.responseJSON.message;
          //       } else if (xhr.responseText) {
          //         try {
          //           const response = JSON.parse(xhr.responseText);
          //           if (response.message) {
          //             errorMessage = response.message;
          //           }
          //         } catch (e) {
          //           errorMessage = xhr.status === 401 ? 'Invalid credentials' : 'Server error. Please try again.';
          //         }
          //       }

          //       $('#formError').text(errorMessage).show();
          //     },
          //     complete: function () {
          //       $('#loginSpinner').addClass('d-none');
          //       $('#loginBtn').prop('disabled', false);
          //     }
          //   });
          // });
        }
      });
    }

    // Two Steps Verification for numeral input mask
    const numeralMaskElements = document.querySelectorAll('.numeral-mask');

    // Format function for numeral mask
    const formatNumeral = value => value.replace(/\D/g, ''); // Only keep digits

    if (numeralMaskElements.length > 0) {
      numeralMaskElements.forEach(numeralMaskEl => {
        numeralMaskEl.addEventListener('input', event => {
          numeralMaskEl.value = formatNumeral(event.target.value);
        });
      });
    }
  })();
});
