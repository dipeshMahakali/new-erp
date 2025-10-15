@php
    $data = $modalData['data'] ?? null;
    $formMode = $modalData['form_mode'] ?? 'create'; // create | edit | view
@endphp

<!-- Modal Start -->
<x-modal id="user_modal" :title="$modalData['title'] ?? ''" size="modal-lg" :footer-buttons="[
        [
            'type' => 'submit',
            'form' => 'user_form',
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
    <x-form id="user_form" autocomplete="off">
    {{-- Hidden Inputs --}}
    <x-input type="hidden" name="uuid" id="uuid" :data="$data" value="{{ $modalData['uuid'] ?? '' }}" />
    <x-input type="hidden" name="form_mode" id="form_mode" :data="$data" value="{{ $formMode }}" />

    <!-- User Details -->
    <x-form-fieldset title="{{ __('labels.user.user_details') }}" 
        fieldset-class="border rounded p-3 mb-3"
        legend-class="float-none w-auto px-2 fw-bold fs-6 bg-primary-subtle">

        <div class="row">
            <!-- Name -->
            <x-form-field-wrapper class="col-lg-6 col-12" :label="__('labels.user.name')" :required="true">
                <x-input type="text" name="name" id="name"
                    :placeholder="__('placeholders.user.name')" 
                    :data="$data" data-key="name" :form-mode="$formMode" />
            </x-form-field-wrapper>


            <!-- Email -->
            <x-form-field-wrapper class="col-lg-6 col-12" :label="__('labels.user.email')" :required="true">
                <x-input type="email" name="email" id="email"
                    :placeholder="__('placeholders.user.email')" 
                    :data="$data" data-key="email" :form-mode="$formMode" />
            </x-form-field-wrapper>
        </div>

        <div class="row">
            <!-- Username -->
            <x-form-field-wrapper class="col-lg-6 col-12" :label="__('labels.user.username')" :required="true">
                <x-input type="text" name="username" id="username"
                    :placeholder="__('placeholders.user.username')" 
                    :data="$data" data-key="username" :form-mode="$formMode" />
            </x-form-field-wrapper>
                @if ($formMode === 'create' || $formMode === 'view')
            <x-form-field-wrapper class="col-lg-6 col-12" :label="__('labels.user.password')" :required="true">
                <x-input type="password" name="password" id="password"
                    :placeholder="__('placeholders.user.password')" 
                    :data="$data" :form-mode="$formMode" />
            </x-form-field-wrapper>
            @endif
        </div>

    <div class="row">

            <!-- Status -->
        @if ($formMode === 'edit' || $formMode === 'view')
            <x-form-field-wrapper class="col-lg-6 col-12" :label="__('labels.user.status')" :required="true">
                <input type="hidden" name="status" value="0">
                <label class="switch switch-primary">
                    <input 
                        type="checkbox" 
                        name="status" 
                        id="status"
                        class="switch-input" 
                        value="1" 
                        {{ old('status', $data->status ?? false) ? 'checked' : '' }}
                    />
                    <span class="switch-toggle-slider">
                        <span class="switch-on">
                            <i class="icon-base ti tabler-check"></i>
                        </span>
                        <span class="switch-off">
                            <i class="icon-base ti tabler-x"></i>
                        </span>
                    </span>
                </label>
            </x-form-field-wrapper>
        @endif
    </div>

    </x-form-fieldset>
</x-form>
</x-modal>

<!-- Modal End -->
<script>
    $(document).ready(function () {
        const userForm = document.getElementById('user_form');
        if (!userForm) {
            console.error('Form not found: user_form');
            return;
        }

        const formMode = $('#form_mode').val();

        if (formMode === 'view') return; // disable submit in view mode

        const userFormValidation = FormValidation.formValidation(userForm, {
            fields: {
                name: { validators: { notEmpty: { message: 'Please enter User Name' } } },
                email: { validators: { notEmpty: { message: 'Please enter User Email' } } },
                username: { validators: { notEmpty: { message: 'Please enter Username' } } },
                password: { validators: { notEmpty: { message: 'Please enter Password' } } },
            },
            plugins: {
                trigger: new FormValidation.plugins.Trigger(),
                bootstrap5: new FormValidation.plugins.Bootstrap5({ eleValidClass: '', rowSelector: '.form-control-validation' }),
                autoFocus: new FormValidation.plugins.AutoFocus(),
                submitButton: new FormValidation.plugins.SubmitButton()
            },
            init: instance => {
                instance.on('plugins.message.placed', function (e) {
                    if (e.element.parentElement.classList.contains('input-group')) {
                        e.element.parentElement.insertAdjacentElement('afterend', e.messageElement);
                    }
                });
            }
        });

        $('#user_form').on('submit', function (e) {
            e.preventDefault();
            userFormValidation.validate().then(function (status) {
                if (status !== 'Valid') return;

                let formData = $(userForm).serializeArray();
                console.log("formData", formData);


                let uuid= $('#uuid').val(); 
                
                let url = formMode === 'create' ? userStore : userUpdate(uuid);
                let method = formMode === 'create' ? 'POST' : 'PUT';

                $.ajax({
                    url: url,
                    type: method,
                    data: formData,
                    beforeSend: function () {
                        setLoading("#save_btn", true,
                            formMode === 'create' ? "Saving.." : "Updating..",
                            formMode === 'create' ? "Save" : "Update"
                        );
                    },
                    success: function (response) {
                        $('#user_modal').modal('hide');
                        notyf.open({ type: 'success', message: response.message ?? (formMode === 'create' ? 'Saved successfully!' : 'Updated successfully!') });

                        if ($.fn.dataTable.isDataTable('#user_table')) {
                            var table = $('#user_table').DataTable();
                            table.draw(false);
                        }


                    },
                    error: function (xhr) {
                        $('.text-danger').remove();
                        if (xhr.status === 422) {
                            $.each(xhr.responseJSON.errors, function (key, messages) {
                                let input = $(`#user_form [name="${key}"]`);
                                if (input.length) input.after(`<span class="text-danger">${messages[0]}</span>`);
                            });
                        } else {
                            notyf.open({ type: 'error', message: xhr.responseJSON?.message ?? 'Oops, something went wrong!' });
                        }
                    },
                    complete: function () {
                        setLoading("#save_btn", false,
                            formMode === 'create' ? "Saving" : "Updating",
                            formMode === 'create' ? "Save" : "Update"
                        );
                    }
                });
            });
        }); 

         $(document).on('input', '#name', function () {
            let value = $(this).val();
            if (value) {
                $('#username').val(value);
            } else {
                $('#username').val('');
            }
        });
        setTimeout(() => { $('#name').focus(); }, 400);
    });

</script>