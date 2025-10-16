@php
$data = $modalData['data'] ?? null;
$formMode = $modalData['form_mode'] ?? 'create'; // create | edit | view

use Illuminate\Support\Facades\Auth;
// use Illuminate\Support\Facades\Route;
// $url = $formMode === 'create' ? route('profile-user.store') : route('profile-user.update', $data->id);
// $method = $formMode === 'create' ? 'POST' : 'PUT';
@endphp

<!-- Modal Start -->
<x-modal id="user_profile_modal" :title="$modalData['title'] ?? ''" size="modal-lg" :footer-buttons="[
        [
            'type' => 'submit',
            'form' => 'user_profile_form',
            'id' => 'save_btn',
            'class' => 'btn btn-sm fw-bold btn-primary',
            'icon' => $formMode === 'edit'
                        ? 'icon-base ti tabler-edit icon-sm'
                        : 'icon-base ti tabler-device-floppy icon-sm',
            'formMode' => $formMode,
            'label' => $formMode === 'edit' ? __('buttons.common.update') : __('buttons.common.save')
        ],
        [
            'label' => __('buttons.common.close'),
            'type' => 'button',
            'class' => 'btn btn-sm fw-bold btn-secondary border-1 waves-effect',
            'icon' => 'icon-base ti tabler-x icon-sm',
            'spinner' => false,
            'dismiss' => 'modal'
        ]
    ]">
  {{-- <x-form method="{{$method}}" action="{{$url}}" id='user_profile_form' enctype='multipart/form-data'> --}}
    <x-form id='user_profile_form' enctype='multipart/form-data'>
      {{-- @csrf --}}
      {{-- <div class="row g-3"> --}}
        {{-- Hidden Inputs --}}
        <x-input type="hidden" name="user_id" id="user_id" :data="$data" value="{{ Auth::user()->id }}" />
        <x-input type="hidden" name="form_mode" id="form_mode" :data="$data" value="{{ $formMode }}" />
        <x-input type="hidden" id="edit_id" value="{{ $data->id ?? '' }}" />

        <!-- Category Details -->
        <x-form-fieldset title="{{ __('labels.user_profile.user_details') }}" fieldset-class="border rounded p-3 mb-3"
          legend-class="float-none w-auto px-2 fw-bold fs-6 bg-primary-subtle" row-class="">
          <div class="row">
            <x-form-field-wrapper class="col-lg-4 col-12" :label="__('labels.user_profile.full_name')" :required="true">
              <x-input type="text" name="full_name" id="full_name" :placeholder="__('placeholders.user_profile.full_name')"
                :data="$data" data-key="full_name" :form-mode="$formMode" />

            </x-form-field-wrapper>

            <x-form-field-wrapper class="col-lg-4 col-12" :label="__('labels.user_profile.address')" :required="false">
              <x-input type="text" name="address" id="address" :placeholder="__('placeholders.user_profile.address')" :data="$data"
                data-key="address" :form-mode="$formMode" />
            </x-form-field-wrapper>

            <x-form-field-wrapper class="col-lg-4 col-sm-6 col-md-6" :label="__('labels.user_profile.phone_number')"
              :required="false">
              <x-input type="number" name="phone_number" id="phone_number" class="number"
                :placeholder="__('placeholders.user_profile.phone_number')" :data="$data" data-key="phone_number"
                :form-mode="$formMode" />
            </x-form-field-wrapper>

            <x-form-field-wrapper class="col-lg-4 col-sm-6 col-md-6" :label="__('labels.user_profile.joining_date')"
              :required="false">
              <x-input type="date" disabled="true" name="joining_date" id="joining_date"
                :placeholder="__('placeholders.user_profile.joining_date')" :data="$data" data-key="joining_date"
                :form-mode="$formMode" />
            </x-form-field-wrapper>

            <x-form-field-wrapper class="col-lg-4 col-sm-6 col-md-6" :label="__('labels.user_profile.date_of_birth')"
              :required="false">
              <x-input type="date" name="date_of_birth" id="date_of_birth"
                :placeholder="__('placeholders.user_profile.date_of_birth')" :data="$data" data-key="date_of_birth"
                :form-mode="$formMode" />
            </x-form-field-wrapper>

            <x-form-field-wrapper class="col-lg-4 col-sm-6 col-md-6" :label="__('labels.user_profile.gender')" :required="true">
              @php
              $gender = config('constants.gender');
              @endphp
              <x-select id="gender" name="gender" :options="$gender" :placeHolder="__('placeholders.user_profile.gender')"
                :selected="$data->gender ?? ''" :required="false" :disabled="$formMode === 'view'" class="" />
            </x-form-field-wrapper>

            <x-form-field-wrapper class="col-lg-4 col-sm-6 col-md-6" :label="__('labels.user_profile.profile_picture')"
              :required="false">
              <x-input type="file" name="profile_picture" id="profile_picture"
                :placeholder="__('placeholders.user_profile.profile_picture')" :data="$data" data-key="profile_picture"
                :form-mode="$formMode" />
            </x-form-field-wrapper>
            <x-form-field-wrapper class="col-lg-4 col-sm-6 col-md-6" align='center' :required="false">
              <img id="profileImagePreview" src="/storage/{{ $data->profile_picture ?? '' }}" style="width:6rem;height:5rem;"
                alt="Select Image for Preview" />
              {{-- --->
              <img src="/storage/{{ $data->profile_picture ?? '' }}" style="width:6rem;height:5rem;"
                alt="Select Image for Preview" /> --}}
            </x-form-field-wrapper>
            {{-- <x-form-field-wrapper class="col-lg-4 col-sm-6 col-md-6" :label="__('labels.user_profile.email')"
              :required="false">
              <x-input type="email" name="email" id="email" :placeholder="__('placeholders.user_profile.email')" :data="$data"
                data-key="email" :form-mode="$formMode" />
            </x-form-field-wrapper> --}}
            <x-form-field-wrapper class="col-lg-4 col-sm-6 col-md-6" :label="__('labels.user_profile.current_password')"
              :required="false">
              <x-input type="text" name="current_password" id="current_password"
                :placeholder="__('placeholders.user_profile.current_password')" :data="$data" data-key="current_password"
                :form-mode="$formMode" />
            </x-form-field-wrapper>
            <x-form-field-wrapper id='lockout' class="col-lg-4 col-sm-6 col-md-6 text-danger" hidden='true'
              :label="__('labels.user_profile.password_lockout')">
              {{--
              <x-input type="text" disabled="true" value="" /> --}}
            </x-form-field-wrapper>
            <x-form-field-wrapper id='lockoutTimer' class="col-lg-4 col-sm-6 col-md-6 text-danger" hidden='true'
              :label="__('labels.user_profile.password_lockout')">
              {{--
              <x-input type="text" disabled="true" value="" /> --}}
            </x-form-field-wrapper>
            <x-form-field-wrapper hidden="true" id='newPassword' class="col-lg-4 col-sm-6 col-md-6"
              :label="__('labels.user_profile.new_password')" :required="false">
              <x-input type="text" name="new_password" id="new_password" :placeholder="__('placeholders.user_profile.new_password')"
                :data="$data" data-key="new_password" :form-mode="$formMode" />
            </x-form-field-wrapper>
          </div>

        </x-form-fieldset>
    </x-form>
</x-modal>

<!-- Modal End -->

<script>
  $(document).ready(function() {

    const userProfileForm = document.getElementById('user_profile_form');
       if (!userProfileForm) {
        console.error('Form not found: user_profile_form');
        return;
    }

    const formMode = $('#form_mode').val();

    // if(formMode === 'view') return; // disable submit in view mode

    const userProfileFormValidation = FormValidation.formValidation(userProfileForm, {
        fields: {
            full_name: { validators: { notEmpty: { message: 'Please Enter Full Name' } } },
            address: { validators: { notEmpty: { message: 'Please Enter Address' } } },
            profile_picture: { validators: { notEmpty: { message: 'Please Select Profile Picture' } } },
            gender:{ validators: { notEmpty: { message: 'Please Select Gender' } } },
            phone_number: {
                validators: {
                    notEmpty:{ message:'Please Enter Phone Number'},
                    numeric: {
                        message: 'Phone Number must be a numeric value'
                    },
                    greaterThan: {
                        min: 0,
                        inclusive: true,
                        message: 'Enter At least 10 digits'
                    },
                }
            },
            },
        plugins: {
            trigger: new FormValidation.plugins.Trigger(),
            bootstrap5: new FormValidation.plugins.Bootstrap5({ eleValidClass: '', rowSelector: '.form-control-validation' }),
            autoFocus: new FormValidation.plugins.AutoFocus(),
            submitButton: new FormValidation.plugins.SubmitButton()
        },
        init: instance => {
            instance.on('plugins.message.placed', function(e) {
                if (e.element.parentElement.classList.contains('input-group')) {
                    e.element.parentElement.insertAdjacentElement('afterend', e.messageElement);
                }
            });
        }
    });

    $('#user_profile_form').on('submit', function(e) {
        e.preventDefault();
        userProfileFormValidation.validate().then(function(status) {
            // if (status !== 'Valid') return;

            let fd = new FormData(userProfileForm);
            let fileInput = document.getElementById('profile_picture');
            if (fileInput && fileInput.files.length > 0) {
                fd.set('profile_picture', fileInput.files[0]);
            }
            // console.log(fd.get('profile_picture'));
            // return;
            let edit_id = $('#edit_id').val();
            console.log(edit_id);
            let url = formMode === 'create' ? '/pages/profile-user/store' : `/pages/profile-user/${edit_id}`;
            let method = 'POST';

            $.ajax({
                url: url,
                type: method,
                data: fd,
                processData: false,
                contentType: false,
                beforeSend: function() {
                    setLoading("#save_btn", true,
                        formMode === 'create' ? "Saving.." : "Updating..",
                        formMode === 'create' ? "Save" : "Update"
                    );
                },
                success: function(response) {
                    $('#user_profile_modal').modal('hide');
                    notyf.open({ type: 'success', message: response.message ?? (formMode === 'create' ? 'Saved successfully!' : 'Updated successfully!') });
                    timedelay = setTimeout(() => {
                        location.reload();
                    }, 1500);
                    // location.reload();
                },
                error: function(xhr) {
                    $('.text-danger').remove();
                    if(xhr.status === 422) {
                        $.each(xhr.responseJSON.errors, function(key, messages) {
                            let input = $(`#user_profile_form [name="${key}"]`);
                            if(input.length) input.after(`<span class="text-danger">${messages[0]}</span>`);
                        });
                    } else {
                        notyf.open({ type: 'error', message: xhr.responseJSON?.message ?? 'Oops, something went wrong!' });
                    }
                },
                complete: function() {
                    setLoading("#save_btn", false,
                        formMode === 'create' ? "Saving" : "Updating",
                        formMode === 'create' ? "Save" : "Update"
                    );
                }
            });
        });
        // location.reload();
    });
    $('#gender').select2({
        dropdownParent: $('#user_profile_modal')
    });

    $('#gender').on("select2:open", function () {
        let searchInput = $(this).data("select2").$dropdown.find(".select2-search__field");

        searchInput.on("keydown", function (event) {
            if (event.which === 13) {
                $('#gender').select2("close");
                if (typeof moveFocusToNextField === 'function') {
                    moveFocusToNextField($('#gender'));
                }
            }
        });
    });
    setTimeout(() => { $('#full_name').focus(); }, 400);
});

</script>
