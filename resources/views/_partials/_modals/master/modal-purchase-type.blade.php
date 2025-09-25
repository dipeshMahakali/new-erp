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
                        @php
                            $specifyAccount = config('constants.specify_account');
                        @endphp
                        <x-select id="specify_account" name="specify_account" :options="$specifyAccount" :placeHolder="__('placeholders.purchase_type.specify_account')"
                            :selected="$data->type ?? ''" :required="true" :disabled="$formMode === 'view'"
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
                            :placeHolder="__('placeholders.purchase_type.specify_account')" :selected="$data->type ?? ''" :required="true"
                            :disabled="$formMode === 'view'" class="" />
                    </x-form-field-wrapper>

                    <x-form-field-wrapper class="col-lg-6 col-12 mb-3" :label="__('labels.purchase_type.region')" :required="true">
                        @php
                            $taxTypes = config('constants.region');
                        @endphp
                        <x-select id="region" name="region" :options="$taxTypes"
                            :placeHolder="__('placeholders.purchase_type.specify_account')" :selected="$data->type ?? ''" :required="true"
                            :disabled="$formMode === 'view'" class="" />
                    </x-form-field-wrapper>

                    <x-form-field-wrapper class="col-lg-4 col-12 "  :label="__('labels.purchase_type.igst')" :required="true">
                        <x-input type="number" name="igst" id="igst" class="decimal"
                            :placeholder="__('placeholders.tax_category.igst')"
                            :data="$data"
                            data-key="igst" :form-mode="$formMode"/>
                    </x-form-field-wrapper>
                    <x-form-field-wrapper class="col-lg-4 col-12 "  :label="__('labels.purchase_type.cgst')" :required="true">
                        <x-input type="number" name="cgst" id="cgst" class="decimal"
                            :placeholder="__('placeholders.tax_category.cgst')"
                            :data="$data"
                            data-key="cgst" :form-mode="$formMode" />
                    </x-form-field-wrapper>
                    <x-form-field-wrapper class="col-lg-4 col-12 "  :label="__('labels.purchase_type.sgst')" :required="true">
                        <x-input type="number" name="sgst" id="sgst" class="decimal"
                            :placeholder="__('placeholders.tax_category.sgst')"
                            :data="$data"
                            data-key="sgst" :form-mode="$formMode" />
                    </x-form-field-wrapper>
                    
                </div>
                {{-- <x-form-field-wrapper 
                    id="zero_tax_type_section"
                    class="col-lg-4 "
                    :label="__('labels.tax_category.zero_tax_type')" 
                    :required="false"
                    >

                    @php
                        $zero_tax_types = config('constants.zero_rate_tax_type');
                    @endphp

                    <x-select id="zero_tax_type" name="zero_tax_type" :placeHolder="__('placeholders.tax_category.zero_tax_type')" :options="$zero_tax_types" :selected="$data->zero_tax_type ?? ''" :disabled="$formMode === 'view'" />
                </x-form-field-wrapper> --}}

            </x-form-fieldset>
    </x-form>
</x-modal>

<!-- Modal End -->



<script>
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

     

//     // toggleZeroTaxTypeSection();
//     $('#igst, #cgst, #sgst').on('input change', toggleZeroTaxTypeSection);
// //     // select2 
//     $('#purchase_type').select2({
//         dropdownParent: $('#tax_category_modal')
//     });

//     $('#purchase_type').on("select2:open", function () {
//         let searchInput = $(this).data("select2").$dropdown.find(".select2-search__field");

//         searchInput.on("keydown", function (event) {
//             if (event.which === 13) {
//                 $('#purchase_type').select2("close");
//                 if (typeof moveFocusToNextField === 'function') {
//                     moveFocusToNextField($('#purchase_type'));
//                 }
//             }
//         });
//     });

    // $('#zero_tax_type').select2({
    //     dropdownParent: $('#tax_category_modal')
    // });

    // $('#zero_tax_type').on("select2:open", function () {
    //     let searchInput = $(this).data("select2").$dropdown.find(".select2-search__field");

    //     searchInput.on("keydown", function (event) {
    //         if (event.which === 13) {
    //             $('#zero_tax_type').select2("close");
    //             if (typeof moveFocusToNextField === 'function') {
    //                 moveFocusToNextField($('#zero_tax_type'));
    //             }
    //         }
    //     });
    // });

    setTimeout(() => { $('#name').focus(); }, 400);
});

    // toggleZeroTaxTypeSection();
    // function toggleZeroTaxTypeSection() {
    //     const igst = parseFloat($('#igst').val()) || 0;
    //     const cgst = parseFloat($('#cgst').val()) || 0;
    //     const sgst = parseFloat($('#sgst').val()) || 0;

    //     console.log(igst, cgst, sgst);
        

    //     if (igst === 0 && cgst === 0 && sgst === 0) {
    //         $('#zero_tax_type_section').show();
    //     } else {
    //         console.log("calll hear");
            
    //         $('#zero_tax_type_section').hide();
    //         $('#zero_tax_type').val('').trigger('change');
    //     }
    // }
</script>