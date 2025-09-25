import { openCreateModal, openEditModal, deleteRecord, openViewModal, restoreRecord } from './common';

document.addEventListener('DOMContentLoaded', function () {
  const section = '#user_profile_modal_section';
  const modal = '#user_profile_modal';
  const form = '#user_profile_form';
  //Create Record
  $(document).on('click', '#addProfile', function () {
    let param = { route: '/pages/profile-user/create', section: section, modal: modal };
    openCreateModal(param);
  });
  // Edit Record
  $(document).on('click', '#editProfile', function () {
    const id = $(this).val();
    if (!id) return notyf.open({ type: 'warning', message: 'Oops! ID missing' });

    let param = { route: `/pages/profile-user/${id}/edit`, section: section, modal: modal };
    openEditModal(param);
  });
  // Get Current Password And send to backend for match with user password
  $(document).on('blur', '#current_password', function () {
    let current_password = $('#current_password').val();
    // console.log(current_password);
    $.ajax({
      url: '/pages/profile-user/check-password',
      dataType: 'json',
      type: 'GET',
      data: {
        current_password: current_password,
        _token: $('meta[name="csrf-token"]').attr('content')
      },
      dataType: 'json',
      success: function (response) {
        // console.log(response);
        $('#newPassword').prop('hidden', false);
        notyf.open({
          type: 'success',
          message: response.message
        });
        $('#lockoutTimer').prop('hidden', true);
        $('#lockout').prop('hidden', true);
      },
      error: function (xhr) {
        $('#new_password').val('');
        $('#newPassword').prop('hidden', true);
        notyf.open({
          type: 'error',
          message: xhr.responseJSON?.message
        });
        $('#lockout').prop('hidden', false);
        $('#lockout').text(xhr.responseJSON?.message);
        $('#lockoutTimer').prop('hidden', false);
        if (xhr.responseJSON?.errors.lockoutRemaining) {
          let remaining = xhr.responseJSON?.errors.lockoutRemaining;
          $('#lockout').prop('hidden', true);
          let timer = setInterval(() => {
            document.getElementById('lockoutTimer').innerText = 'Try again in ' + Number(remaining) + ' seconds';
            remaining--;
            if (remaining <= 0) {
              clearInterval(timer);
              document.getElementById('lockoutTimer').innerText = '';
              $('#lockoutTimer').prop('hidden', true);
              $('#lockout').prop('hidden', true);
            }
          }, 1000);
        } else {
          $('#lockoutTimer').prop('hidden', true);
        }
        console.log(xhr.responseJSON?.errors.lockoutRemaining);
      }
    });
  });
  // Changing Image Preview
  $(document).on('change', '#profile_picture', function (event) {
    const input = event.target;
    if (input.files && input.files[0]) {
      const reader = new FileReader();
      reader.onload = function (e) {
        $('#profileImagePreview').attr('src', e.target.result);
      };
      reader.readAsDataURL(input.files[0]);
    }
  });
  // Fetch and Display User Details
  // $.ajax({
  //   url: '/pages/profile-user/put-user-details',
  //   type: 'GET',
  //   dataType: 'json',
  //   success: function(response) {
  //     // console.log(response);
  //     if (response.user_details) {
  //       $('.user-profile-img').attr(
  //         'src',
  //         response.user_details.profile_picture ? '/storage/'+response.user_details.profile_picture : '/assets/img/avatars/1.png'
  //       );
  //       $('.userProfileName').text(response.user_details.full_name);
  //       $('.job-role').text('Developer');
  //       $('.address').text(response.user_details.address);
  //       $('.language').text('English');
  //       $('.phoneNumber').text(response.user_details.phone_number);
  //       $('.email').text();
  //       $('.gender').text(response.user_details.gender);
  //       $('.gender').attr('class','text-capitalize');
  //       $('.joinDate').text(response.user_details.joining_date ?? 'Not Available');
  //       $('#editProfile').val(response.user_details.id);
  //     }
  //   }
  // })
});
