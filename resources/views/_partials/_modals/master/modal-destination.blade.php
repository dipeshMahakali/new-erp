@php
$data = $modalData['data'] ?? null;
$formMode = $modalData['form_mode'] ?? 'create'; // create | edit | view
@endphp

<!-- Modal Start -->
<x-modal id="destination_modal" :title="$modalData['title'] ?? ''" size="modal-lg" :footer-buttons="[
        [
            'type' => 'submit',
            'form' => 'destination_form',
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
    <x-form id="destination_form">
        {{-- <div class="row g-3"> --}}
            {{-- Hidden Inputs --}}
            <x-input type="hidden" name="uuid" id="uuid" :data="$data" value="{{ $modalData['uuid'] ?? '' }}" />
            <x-input type="hidden" name="form_mode" id="form_mode" :data="$data" value="{{ $formMode }}" />

            <!-- destination Details -->
            <x-form-fieldset title="{{ __('labels.destination.destination_details') }}"
                fieldset-class="border rounded p-3 mb-3"
                legend-class="float-none w-auto px-2 fw-bold fs-6 bg-primary-subtle" row-class="">
                <div class="row">
                    {{-- Godown Name --}}
                    <x-form-field-wrapper class="col-lg-4 col-12" :label="__('labels.destination.name')"
                        :required="true">
                        <x-input type="text" name="name" id="name" :placeholder="__('placeholders.destination.name')"
                            :data="$data" data-key="name" :form-mode="$formMode" />
                    </x-form-field-wrapper>
                    {{-- Contact Person Name --}}
                    <x-form-field-wrapper class="col-lg-4 col-12" :label="__('labels.destination.contact_person_name')"
                        :required="true">
                        <x-input type="text" name="contact_person_name" id="contact_person_name"
                            :placeholder="__('placeholders.destination.contact_person_name')" :data="$data"
                            data-key="contact_person_name" :form-mode="$formMode" />
                    </x-form-field-wrapper>
                    {{-- Email --}}
                    <x-form-field-wrapper class="col-lg-4 col-12" :label="__('labels.destination.email')"
                        :required="true">
                        <x-input type="text" name="email" id="email" :placeholder="__('placeholders.destination.email')"
                            :data="$data" data-key="email" :form-mode="$formMode" />
                    </x-form-field-wrapper>
                    {{-- Mobile Number --}}
                    <x-form-field-wrapper class="col-lg-4 col-12" :label="__('labels.destination.mobile')">
                        <x-input type="number" name="mobile_number" id="mobile"
                            :placeholder="__('placeholders.destination.mobile')" :data="$data" data-key="mobile"
                            :form-mode="$formMode" />
                    </x-form-field-wrapper>
                    {{-- Phone Number --}}
                    <x-form-field-wrapper class="col-lg-4 col-12" :label="__('labels.destination.phone')"
                        :required="true">
                        <x-input type="number" name="phone_number" id="phone_number"
                            :placeholder="__('placeholders.destination.phone')" :data="$data" data-key="phone_number"
                            :form-mode="$formMode" />
                    </x-form-field-wrapper>
                    {{-- KMS --}}
                    <x-form-field-wrapper class="col-lg-4 col-12" :label="__('labels.destination.kms')">
                        <x-input type="text" name="kms" id="kms" :placeholder="__('placeholders.destination.kms')" :data="$data"
                            data-key="kms" :form-mode="$formMode" />
                    </x-form-field-wrapper>

                </div>
            
            </x-form-fieldset>
            <x-form-fieldset title="{{ __('labels.destination.Address_details') }}"
                fieldset-class="border rounded p-3 mb-3"
                legend-class="float-none w-auto px-2 fw-bold fs-6 bg-primary-subtle" row-class="">
                <div class="row">
                    {{-- country --}}
                    <x-form-field-wrapper class="col-lg-4 col-12" :label="__('labels.destination.country')" :required="true">                      
                        <x-select id="country_id" name="country_id" :options="$modalData['countries']->pluck('name', 'id')"
                            :placeHolder="__('placeholders.destination.country')" :selected="$data->country_id ?? 1" :required="true"
                            :disabled="$formMode === 'view'" class="" />
                    </x-form-field-wrapper>

                    {{-- state --}}
                    <x-form-field-wrapper class="col-lg-4 col-12" :label="__('labels.destination.state')" :required="true">
                        <x-select id="state_id" name="state_id" :options="$modalData['states']->pluck('name', 'id')"
                            :placeHolder="__('placeholders.destination.state')" :selected="$data->state_id ?? session('company_state_id')" :required="true"
                            :disabled="$formMode === 'view'" class="" />
                    </x-form-field-wrapper>

                    {{-- City --}}
                    <x-form-field-wrapper class="col-lg-4 col-12" :label="__('labels.destination.city')" :required="true">
                        <x-input type="text" name="city" id="city" :placeholder="__('placeholders.destination.city')"
                            :data="$data" data-key="city" :form-mode="$formMode" />
                    </x-form-field-wrapper>

                    {{-- Address_one --}}
                    <x-form-field-wrapper class="col-lg-4 col-12" :label="__('labels.destination.address_one')" :required="true">
                        <x-input type="text" name="address_one" id="address_one"
                            :placeholder="__('placeholders.destination.address_one')" :data="$data" data-key="address_one"
                            :form-mode="$formMode" />
                    </x-form-field-wrapper>
                    {{-- Address_two --}}
                    <x-form-field-wrapper class="col-lg-4 col-12" :label="__('labels.destination.address_two')" :required="true">
                        <x-input type="text" name="address_two" id="address_two" :placeholder="__('placeholders.destination.address_two')"
                            :data="$data" data-key="address_two" :form-mode="$formMode" />
                    </x-form-field-wrapper>
                   
                    {{-- dist --}}
                    <x-form-field-wrapper class="col-lg-4 col-12" :label="__('labels.destination.dist')" :required="true">
                        <x-input type="text" name="district" id="district" :placeholder="__('placeholders.destination.dist')"
                            :data="$data" data-key="district" :form-mode="$formMode" />
                    </x-form-field-wrapper>
                    {{-- taluka --}}
                    <x-form-field-wrapper class="col-lg-4 col-12" :label="__('labels.destination.taluka')" :required="true">
                        <x-input type="text" name="taluka" id="taluka" :placeholder="__('placeholders.destination.taluka')"
                            :data="$data" data-key="taluka" :form-mode="$formMode" />
                    </x-form-field-wrapper>
                                    
                    {{-- postal_code --}}
                    <x-form-field-wrapper class="col-lg-4 col-12" :label="__('labels.destination.postal_code')" :required="true">
                        <x-input type="text" name="postal_code" id="postal_code" :placeholder="__('placeholders.destination.postal_code')"
                            :data="$data" data-key="postal_code" :form-mode="$formMode" />
                    </x-form-field-wrapper>

                </div>
            </x-form-fieldset>
    </x-form>
</x-modal>

<!-- Modal End -->



<script>
    $(document).ready(function () {
        const destinationForm = document.getElementById('destination_form');
        if (!destinationForm) {
            console.error('Form not found: destination_form');
            return;
        }

        const formMode = $('#form_mode').val();

        if (formMode === 'view') return; // disable submit in view mode

        const destinationFormValidation = FormValidation.formValidation(destinationForm, {
            fields: {
                name: { validators: { notEmpty: { message: 'Please enter Godown Name' } } },               
                contact_person_name: { validators: { notEmpty: { message: 'Please enter Contact Person Name' } } },
                email: { validators: { notEmpty: { message: 'Please enter Email' } } },
                phone: { validators: { notEmpty: { message: 'Please enter Phone Number' } } },  
                state_id: { validators: { notEmpty: { message: 'Please select State' } } },
                country_id: { validators: { notEmpty: { message: 'Please select Country' } } },
                city: { validators: { notEmpty: { message: 'Please enter City' } } },
                address_one: { validators: { notEmpty: { message: 'Please enter Address One' } } },
                address_two: { validators: { notEmpty: { message: 'Please enter Address two' } } },
                district: { validators: { notEmpty: { message: 'Please enter Dist' } } },
                taluka: { validators: { notEmpty: { message: 'Please enter Taluka' } } },      
                postal_code: { validators: { notEmpty: { message: 'Please enter Postal Code' } } },           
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

        $('#destination_form').on('submit', function (e) {
            e.preventDefault();
            destinationFormValidation.validate().then(function (status) {
                if (status !== 'Valid') return;

                let formData = $(destinationForm).serializeArray();
                console.log("formData", formData);


                let uuid = $('#uuid').val();
                let url = formMode === 'create' ? destinationStore : destinationUpdate(uuid);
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
                        $('#destination_modal').modal('hide');
                        notyf.open({ type: 'success', message: response.message ?? (formMode === 'create' ? 'Saved successfully!' : 'Updated successfully!') });

                        if ($.fn.dataTable.isDataTable('#destination_table')) {
                            var table = $('#destination_table').DataTable();
                            table.draw(false);
                        }


                    },
                    error: function (xhr) {
                        $('.text-danger').remove();
                        if (xhr.status === 422) {
                            $.each(xhr.responseJSON.errors, function (key, messages) {
                                let input = $(`#destination_form [name="${key}"]`);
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


        // Initialize select2 for dropdowns         
        const select2Ids = ['country_id', 'state_id'];

        select2Ids.forEach(element => {
            let id = `#${element}`;
            $(id).select2({
                dropdownParent: $('#destination_modal')
            });

            $(id).on("select2:open", function () {
                let searchInput = $(this).data("select2").$dropdown.find(".select2-search__field");

                searchInput.on("keydown", function (event) {
                    if (event.which === 13) {
                        $(id).select2("close");
                        if (typeof moveFocusToNextField === 'function') {
                            moveFocusToNextField($(id));
                        }
                    }
                });
            });
        });

        setTimeout(() => { $('#name').focus(); }, 400);

       
    });

</script>