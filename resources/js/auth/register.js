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
          username: {
            validators: {
              notEmpty: {
                message: 'Please enter your username'
              },
              stringLength: {
                min: 4,
                max: 20,
                message: 'Username must be between 4 and 20 characters long'
              },
              regexp: {
                regexp: /^[a-zA-Z0-9_.-]+$/,
                message: 'Username can only contain letters, numbers, underscores, dots, or hyphens'
              }
            }
          },
          email: {
            validators: {
              notEmpty: {
                message: 'Email address is required'
              },
              emailAddress: {
                message: 'Enter a valid email address (e.g., name@example.com)'
              }
            }
          },
          password: {
            validators: {
              notEmpty: {
                message: 'Password is required'
              },
              stringLength: {
                min: 8,
                max: 30,
                message: 'Password must be between 6 and 30 characters long'
              },
              regexp: {
                regexp: /^(?=.*[A-Z])(?=.*[a-z])(?=.*\d)(?=.*[@$!%*#?&])[A-Za-z\d@$!%*#?&]{6,}$/,
                message: 'Password must contain uppercase, lowercase, number, and special character'
              }
            }
          },
          confirm_password: {
            validators: {
              notEmpty: {
                message: 'Confirm Password is required'
              },
              identical: {
                compare: function () {
                  return document.getElementById('password').value;
                },
                message: 'The password and its confirm must be the same'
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
          // defaultSubmit: new FormValidation.plugins.DefaultSubmit(),
          autoFocus: new FormValidation.plugins.AutoFocus()
        },
        init: instance => {
          instance.on('plugins.message.placed', e => {
            if (e.element.parentElement.classList.contains('input-group')) {
              e.element.parentElement.insertAdjacentElement('afterend', e.messageElement);
            }
          });

          instance.on('core.form.valid', function () {
            const formData = $(formAuthentication).serialize();

            $.ajax({
              type: 'POST',
              url: signUp,
              data: formData,
              beforeSend: function () {
                $('#signUpSpinner').removeClass('d-none');
                $('#signUpBtn').prop('disabled', true);
                $('#formError').hide().text('');
              },
              success: function (response) {
                console.log(response);

                if (response.success) {
                  // Handle success
                  Swal.fire({
                    icon: 'info',
                    title: 'Registration Successful',
                    text: response.message || 'Your account is pending approval.',
                    confirmButtonText: 'OK',
                    customClass: {
                      confirmButton: 'btn btn-primary'
                    },
                    buttonsStyling: false
                  }).then(() => {
                    window.location.href = response.redirect_url || '/login';
                  });
                } else {
                  // Handle failure
                  $('#formError')
                    .text(response.message || 'Unexpected error occurred.')
                    .show();
                }
                
              },
              error: function (xhr) {
                let errorMessage = 'An error occurred. Please try again.';

              if (xhr.responseJSON && xhr.responseJSON.message) {
                errorMessage = xhr.responseJSON.message;
              } else if (xhr.responseText) {
                try {
                  const response = JSON.parse(xhr.responseText);
                  if (response.message) {
                    errorMessage = response.message;
                  }
                } catch (e) {
                  errorMessage = xhr.status === 401 ? 'Invalid credentials' : 'Server error. Please try again.';
                }
              }

                $('#formError').text(errorMessage).show();
              },
              complete: function () {
                $('#signUpSpinner').addClass('d-none');
                $('#signUpBtn').prop('disabled', false);
              }
            });
          });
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
