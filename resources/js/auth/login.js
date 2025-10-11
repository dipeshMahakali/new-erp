/**
 *  Pages Authentication
 */
'use strict';

document.addEventListener('DOMContentLoaded', function () {
  

    const passwordInput = document.getElementById('password');
    const capsWarning = document.getElementById('caps-warning');

    passwordInput.addEventListener('keydown', checkCaps);
    passwordInput.addEventListener('keyup', checkCaps);

    function checkCaps(e) {
        if (e.getModifierState && e.getModifierState('CapsLock')) {
            capsWarning.style.display = 'block';
        } else {
            capsWarning.style.display = 'none';
        }
    }

    // const eyeIcon = document.getElementById('eye-icon');

    // eyeIcon.addEventListener('click', togglePassword);

    // // Toggle password visibility
    // function togglePassword() {
    //     passwordInput.type = passwordInput.type === 'password' ? 'text' : 'password';
    // }

    // const formAuthentication = document.querySelector('#formAuthentication');

    // // Form validation for Add new record
    // if (formAuthentication && typeof FormValidation !== 'undefined') {
    //   FormValidation.formValidation(formAuthentication, {
    //     fields: {
    //       email: {
    //         validators: {
    //           notEmpty: {
    //             message: 'Please enter your email'
    //           },
    //           // emailAddress: {
    //           //   message: 'Please enter a valid email address'
    //           // }
    //         }
    //       },
    //       password: {
    //         validators: {
    //           notEmpty: {
    //             message: 'Please enter your password'
    //           },
    //           stringLength: {
    //             min: 6,
    //             message: 'Password must be more than 6 characters'
    //           }
    //         }
    //       }
    //     },
    //     plugins: {
    //       trigger: new FormValidation.plugins.Trigger(),
    //       bootstrap5: new FormValidation.plugins.Bootstrap5({
    //         eleValidClass: '',
    //         rowSelector: '.form-control-validation'
    //       }),
    //       submitButton: new FormValidation.plugins.SubmitButton(),
    //       defaultSubmit: new FormValidation.plugins.DefaultSubmit(),
    //       autoFocus: new FormValidation.plugins.AutoFocus()
    //     },
    //     init: instance => {
    //       instance.on('plugins.message.placed', e => {
    //         if (e.element.parentElement.classList.contains('input-group')) {
    //           e.element.parentElement.insertAdjacentElement('afterend', e.messageElement);
    //         }
    //       });
    //     }
    //   });
    // }

    // // Two Steps Verification for numeral input mask
    // const numeralMaskElements = document.querySelectorAll('.numeral-mask');

    // // Format function for numeral mask
    // const formatNumeral = value => value.replace(/\D/g, ''); // Only keep digits

    // if (numeralMaskElements.length > 0) {
    //   numeralMaskElements.forEach(numeralMaskEl => {
    //     numeralMaskEl.addEventListener('input', event => {
    //       numeralMaskEl.value = formatNumeral(event.target.value);
    //     });
    //   });
    // }
      var input = $('#user_name').focus().select();
    
});
