@php
$data = $modalData['data'] ?? null;
$formMode = $modalData['form_mode'] ?? 'create'; // create | edit | view
@endphp

<!-- Modal Start -->
<x-modal 
    id="purchase_type_modal" 
    :title="$modalData['title'] ?? ''" 
    size="modal-lg"
    :footer-buttons="[
        [
            'type' => 'submit',
            'form' => 'purchase_type_form',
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
    ]"
>
    <x-form id="purchase_type_form">
        {{-- <div class="row g-3"> --}}
            {{--  Hidden Inputs --}}
            <x-input type="hidden" name="uuid" id="uuid" :data="$data" value="{{ $modalData['uuid'] ?? '' }}" />
            <x-input type="hidden" name="form_mode" id="form_mode" :data="$data" value="{{ $formMode }}" />

            <!-- Purchase Details -->
            <x-form-fieldset 
                title="{{ __('labels.purchase_type.purchase_details') }}"
                fieldset-class="border rounded p-3 mb-3"
                legend-class="float-none w-auto px-2 fw-bold fs-6 bg-primary-subtle"
                row-class="">
                <div class="row">
                    <x-form-field-wrapper class="col-lg-6 col-12"  :label="__('labels.purchase_type.name')" :required="true">
                        <x-input type="text" name="name" id="name"
                            :placeholder="__('placeholders.purchase_type.name')"
                            :data="$data"
                            data-key="name" :form-mode="$formMode" />
                    </x-form-field-wrapper>
    
                    <x-form-field-wrapper class="col-lg-6 col-12"  :label="__('labels.purchase_type.specify_account')" :required="true">                       
                        <x-select id="specify_account" name="specify_account" :options="collect($modalData['purchaseType']->pluck('name', 'id'))" :placeHolder="__('placeholders.purchase_type.specify_account')"
                            :selected="$data->specify_account ?? ''" :required="true" :disabled="$formMode === 'view'"
                            class="" />
                    </x-form-field-wrapper>
                </div>

            </x-form-fieldset>

            <!-- GST Detail -->
            
            <x-form-fieldset 
                title="{{ __('labels.purchase_type.gst_detail') }}"
                fieldset-class="border rounded p-3 mb-3"
                legend-class="float-none w-auto px-2 fw-bold fs-6 bg-primary-subtle"
                row-class="">                

                <div class="row">
                    <x-form-field-wrapper class="col-lg-6 col-12 mb-3" :label="__('labels.purchase_type.taxation_type')" :required="true">
                        @php
$taxationType = config('constants.taxation_type');
                        @endphp
                        <x-select id="taxation_type" name="taxation_type" :options="$taxationType"
                            :placeHolder="__('placeholders.purchase_type.specify_account')" :selected="$data->taxation_type ?? ''" :required="true"
                            :disabled="$formMode === 'view'" class="" />
                    </x-form-field-wrapper>

                    <x-form-field-wrapper class="col-lg-6 col-12 mb-3" :label="__('labels.purchase_type.region')" :required="true">
                        @php
$taxTypes = config('constants.region');
                        @endphp
                        <x-select id="region" name="region" :options="$taxTypes"
                            :placeHolder="__('placeholders.purchase_type.region')" :selected="$data->region ?? ''" :required="true"
                            :disabled="$formMode === 'view'" class="" />
                    </x-form-field-wrapper>

                    <x-form-field-wrapper class="col-lg-4 col-12 " id="igst"  :label="__('labels.purchase_type.igst')" :required="true">
                        <x-input type="number" name="igst" id="igst" class=""
                            :placeholder="__('placeholders.tax_category.igst')"
                            :data="$data"
                            data-key="igst" :form-mode="$formMode"/>
                    </x-form-field-wrapper>
                    <x-form-field-wrapper class="col-lg-4 col-12 " id="cgst"  :label="__('labels.purchase_type.cgst')" :required="true">
                        <x-input type="number" name="cgst" id="cgst" class=""
                            :placeholder="__('placeholders.tax_category.cgst')"
                            :data="$data"
                            data-key="cgst" :form-mode="$formMode" />
                    </x-form-field-wrapper>
                    <x-form-field-wrapper class="col-lg-4 col-12 " id="sgst"  :label="__('labels.purchase_type.sgst')" :required="true">
                        <x-input type="number" name="sgst" id="sgst" class=""
                            :placeholder="__('placeholders.tax_category.sgst')"
                            :data="$data"
                            data-key="sgst" :form-mode="$formMode" />
                    </x-form-field-wrapper>
                    
                </div>               
            </x-form-fieldset>
    </x-form>
</x-modal>

<!-- Modal End -->



<script>

      function updateTaxFieldsByRegion() {
            const region = $('#region').val();

            const $sgst = $('#sgst');
            const $cgst = $('#cgst');
            const $igst = $('#igst');

            const $groupSgst = $('#sgst');
            const $groupCgst = $('#cgst');
            const $groupIgst = $('#igst');

            if (region === 'local') {
                // Show SGST, hide CGST/IGST
                $groupSgst.show();
                $groupCgst.hide();
                $groupIgst.hide();

                $sgst.prop('disabled', false);
                $cgst.prop('disabled', true).val('');
                $igst.prop('disabled', true).val('');

                purchaseTypeFormValidation.enableValidator('sgst', 'notEmpty');
                purchaseTypeFormValidation.disableValidator('cgst', 'notEmpty');
                purchaseTypeFormValidation.disableValidator('igst', 'notEmpty');
            } else if (region === 'inter_state') {
                // Show CGST & IGST, hide SGST
                $groupSgst.hide();
                $groupCgst.show();
                $groupIgst.show();

                $sgst.prop('disabled', true).val('');
                $cgst.prop('disabled', false);
                $igst.prop('disabled', false);

                purchaseTypeFormValidation.disableValidator('sgst', 'notEmpty');
                purchaseTypeFormValidation.enableValidator('cgst', 'notEmpty');
                purchaseTypeFormValidation.enableValidator('igst', 'notEmpty');
            } else {
                // No region selected
                $groupSgst.hide();
                $groupCgst.hide();
                $groupIgst.hide();

                $sgst.prop('disabled', true).val('');
                $cgst.prop('disabled', true).val('');
                $igst.prop('disabled', true).val('');

                purchaseTypeFormValidation.disableValidator('sgst', 'notEmpty');
                purchaseTypeFormValidation.disableValidator('cgst', 'notEmpty');
                purchaseTypeFormValidation.disableValidator('igst', 'notEmpty');
            }

            purchaseTypeFormValidation.revalidateField('sgst');
            purchaseTypeFormValidation.revalidateField('cgst');
            purchaseTypeFormValidation.revalidateField('igst');
        }

        let purchaseTypeFormValidation; // ✅ Declare globally



    $(document).ready(function() {
    const purchaseTypeForm = document.getElementById('purchase_type_form');
       if (!purchaseTypeForm) {
        console.error('Form not found: purchase_types_form');
        return;
    }
    
    const formMode = $('#form_mode').val();

    if(formMode === 'view') return; // disable submit in view mode

    const purchaseTypeFormValidation = FormValidation.formValidation(purchaseTypeForm, {
        fields: {
            name: { validators: { notEmpty: { message: 'Please enter Purchase Types name' } } },
            specify_account: { validators: { notEmpty: { message: 'Please Select Specify_Account' } } },
            taxation_type: { validators: { notEmpty: { message: 'Please Select Taxation Type' } } },
            region: { validators: { notEmpty: { message: 'Please Select region' } } },               
             igst: {
                validators: {                                      
                    numeric: {
                        message: 'IGST must be a number'
                    },
                    greaterThan: {
                        min: 0,
                        inclusive: true,
                        message: 'IGST must be 0 or greater'
                    }
                }
            },                           
            cgst: { 
                validators: {                    
                    numeric: { 
                        message: 'CGST must be a number'
                    },
                    greaterThan: {
                        min: 0,
                        inclusive: true,
                         message: 'CGST must be 0 or greater'
                    }
                }
            },
            sgst: {                 
                validators: {                     
                    numeric: { 
                        message: 'SGST must be a number'
                    },
                    greaterThan: {
                        min: 0,
                        inclusive: true,
                         message: 'SGST must be 0 or greater'
                    }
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
    

    
    

    $('#purchase_type_form').on('submit', function(e) {
        e.preventDefault();
        purchaseTypeFormValidation.validate().then(function(status) {
            if (status !== 'Valid') return;

            let formArray = $(purchaseTypeForm).serializeArray();
            let formDataObj = {};

            
            formArray.forEach(field => {
                let value = field.value.trim();

                if (['cgst', 'sgst', 'igst'].includes(field.name) && (value === '' || value === null)) {
                    formDataObj[field.name] = 0;
                } else {
                    formDataObj[field.name] = value;
                }
            });

            let formData = $.param(formDataObj);
            
            let uuid = $('#uuid').val();
            let url = formMode === 'create' ? purchaseTypeStore : purchaseTypeUpdate(uuid);
            let method = formMode === 'create' ? 'POST' : 'PUT';

            $.ajax({
                url: url,
                type: method,
                data: formData,
                beforeSend: function() {
                    setLoading("#save_btn", true,
                        formMode === 'create' ? "Saving.." : "Updating..",
                        formMode === 'create' ? "Save" : "Update"
                    );
                },
                success: function(response) {
                    $('#purchase_type_modal').modal('hide');
                    notyf.open({ type: 'success', message: response.message ?? (formMode === 'create' ? 'Saved successfully!' : 'Updated successfully!') });

                    if ($.fn.dataTable.isDataTable('#purchase_type_table')) {
                        var table = $('#purchase_type_table').DataTable(); 
                        table.draw(false); 
                    }


                },
                error: function(xhr) {
                    $('.text-danger').remove();
                    if(xhr.status === 422) {
                        $.each(xhr.responseJSON.errors, function(key, messages) {
                            let input = $(`#purchase_type_form [name="${key}"]`);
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
    });
    
    
    $('#specify_account').select2({
        dropdownParent: $('#purchase_type_modal')
    });

    $('#specify_account').on("select2:open", function () {
        let searchInput = $(this).data("select2").$dropdown.find(".select2-search__field");

        searchInput.on("keydown", function (event) {
            if (event.which === 13) {
                $('#specify_account').select2("close");
                if (typeof moveFocusToNextField === 'function') {
                    moveFocusToNextField($('#specify_account'));
                }
            }
        });
    });

    $('#taxation_type').select2({
            dropdownParent: $('#purchase_type_modal')
        });

    $('#taxation_type').on("select2:open", function () {
        let searchInput = $(this).data("select2").$dropdown.find(".select2-search__field");

        searchInput.on("keydown", function (event) {
            if (event.which === 13) {
                $('#taxation_type').select2("close");
                if (typeof moveFocusToNextField === 'function') {
                    moveFocusToNextField($('#taxation_type'));
                }
            }
        });
    });

    $('#region').select2({
            dropdownParent: $('#purchase_type_modal')
        });

    $('#region').on("select2:open", function () {
        let searchInput = $(this).data("select2").$dropdown.find(".select2-search__field");

        searchInput.on("keydown", function (event) {
            if (event.which === 13) {
                $('#region').select2("close");
                if (typeof moveFocusToNextField === 'function') {
                    moveFocusToNextField($('#region'));
                }
            }
        });
    });
    

    setTimeout(() => { $('#name').focus(); }, 400);

    // Run once on page load
        updateTaxFieldsByRegions();
    // Run every time region changes
    $('#region').on('change', updateTaxFieldsByRegion);
    

});


    function updateTaxFieldsByRegions() {
        // Cache jQuery objects for efficiency
        const $sgstInput = $('#sgst');
        const $igstInput = $('#igst');
        const $cgstInput = $('#cgst');
        const region = $('#region').val(); // Get the current value from the #region select

        if (region === 'local') {
            $sgstInput.prop('disabled', false);
            $igstInput.prop('disabled', true).val(); // Chain jQuery methods
            $cgstInput.prop('disabled', true).val();

        } else if (region === 'inter_state') {
            $sgstInput.prop('disabled', true).val();
            $igstInput.prop('disabled', false);
            $cgstInput.prop('disabled', false);
        }
    }
    
        
</script>