import './bootstrap';
/*
  Add custom scripts here
*/
import.meta.glob([
  '../assets/img/**',
  // '../assets/json/**',
  '../assets/vendor/fonts/**'
]);
// import './master/user-profile.js';
document.addEventListener('DOMContentLoaded', function () {
  // Fetch and Display User Details
  $.ajax({
    url: '/pages/profile-user/put-user-details',
    type: 'GET',
    dataType: 'json',
    success: function (response) {
      // console.log(response);
      if (response.user_details) {
        $('.user-profile-img').attr(
          'src',
          response.user_details.profile_picture
            ? '/storage/' + response.user_details.profile_picture
            : '/assets/img/avatars/1.png'
        );
        $('.userProfileName').text(response.user_details.full_name);
        $('.user-name').text(response.user_details.full_name);
        $('.job-role').text('Developer');
        $('.address').text(response.user_details.address);
        $('.language').text('English');
        $('.phoneNumber').text(response.user_details.phone_number);
        $('.email').text();
        $('.gender').text(response.user_details.gender);
        $('.gender').attr('class', 'text-capitalize');
        // $('.joinDate').text(response.user_details.joining_date ?? 'Not Available');
        $('#editProfile').val(response.user_details.id);
      }
    }
  });
});