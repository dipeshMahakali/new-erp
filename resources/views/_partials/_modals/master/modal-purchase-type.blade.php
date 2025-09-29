@php
$data = $modalData['data'] ?? null;
$formMode = $modalData['form_mode'] ?? 'create'; // create | edit | view

$hideSectionArray = [];


$hideSectionArray['cgst_section'] = true;
$hideSectionArray['sgst_section'] = true;
$hideSectionArray['igst_section'] = true;
$hideSectionArray['gst_detail_section'] = true;

if (in_array($formMode, ['edit', 'view'])) {
    if ($data?->taxation_type === 'taxable') {
        // Show GST detail section
        $hideSectionArray['gst_detail_section'] = false;

        if ($data?->region === 'local') {
            // Local/Intrastate → CGST + SGST visible
            $hideSectionArray['gst_detail_section'] = false;
            $hideSectionArray['cgst_section'] = false;
            $hideSectionArray['sgst_section'] = false;
            $hideSectionArray['igst_section'] = true;
        } elseif ($data?->region === 'interstate') {
            // Interstate → IGST visible
            $hideSectionArray['gst_detail_section'] = false;
            $hideSectionArray['cgst_section'] = true;
            $hideSectionArray['sgst_section'] = true;
            $hideSectionArray['igst_section'] = false;
        } else {
            // Fallback → show all
            $hideSectionArray['cgst_section'] = false;
            $hideSectionArray['sgst_section'] = false;
            $hideSectionArray['igst_section'] = false;
        }
    }
}

$hideSection = array_keys(array_filter($hideSectionArray, fn($v) => $v === true));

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

            
            <x-form-fieldset 
                title="{{ __('labels.purchase_type.general_details') }}"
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

                    <x-form-field-wrapper class="col-lg-6 col-12"  :label="__('labels.purchase_type.account_id')" :required="true">
                        <x-select id="account_id" name="account_id" :options="collect($modalData['accounts']->pluck('name', 'id'))" :placeHolder="__('placeholders.purchase_type.account_id')"
                            :selected="$data->account_id ?? ''" :required="true" :disabled="$formMode === 'view'"
                            class="" />
                    </x-form-field-wrapper>
                </div>

            </x-form-fieldset>

            <x-form-fieldset 
            title="{{ __('labels.purchase_type.taxation_type_detail') }}"
            fieldset-class="border rounded p-3 mb-3"
            legend-class="float-none w-auto px-2 fw-bold fs-6 bg-primary-subtle"
            row-class="">
                <div class="row">
                    <x-form-field-wrapper class="col-lg-4 col-12"  :label="__('labels.purchase_type.taxation_type')" :required="true">
                        @php
                        $taxationType = config('constants.purchase_taxation_types');
                        @endphp
                        <x-select id="taxation_type" name="taxation_type" :options="$taxationType" :placeHolder="__('placeholders.purchase_type.taxation_type')"
                            :selected="$data->taxation_type ?? ''" :required="true" :disabled="$formMode === 'view'"
                            class="" />
                    </x-form-field-wrapper>

                    <x-form-field-wrapper class="col-lg-4 col-12"  :label="__('labels.purchase_type.region')" :required="true">
                        @php
                        $regions = config('constants.purchase_regions');
                        @endphp
                        <x-select id="region" name="region" :options="$regions" :placeHolder="__('placeholders.purchase_type.region')"
                            :selected="$data->region ?? ''" :required="true" :disabled="$formMode === 'view'"
                            class="" />
                    </x-form-field-wrapper>

                    <x-form-field-wrapper class="col-lg-4 col-12"  :label="__('labels.purchase_type.transaction_type')" :required="true">
                        @php
                        $transactionTypes = config('constants.purchase_transaction_types');
                        @endphp
                        <x-select id="transaction_type" name="transaction_type" :options="$transactionTypes" :placeHolder="__('placeholders.purchase_type.transaction_type')"
                            :selected="$data->transaction_type ?? ''" :required="true" :disabled="$formMode === 'view'"
                            class="" />
                    </x-form-field-wrapper>
                </div>
            </x-form-fieldset>

            <x-form-fieldset 
            title="{{ __('labels.purchase_type.gst_detail') }}"
            fieldset-class="border rounded p-3 mb-3"
            legend-class="float-none w-auto px-2 fw-bold fs-6 bg-primary-subtle"
            row-class="" id="gst_detail_section">
                <div class="row">
                    <x-form-field-wrapper class="col-lg-4 col-12"  :label="__('labels.purchase_type.cgst')"  id="cgst_section">
                        <x-input type="number" name="cgst" id="cgst"
                            :placeholder="__('placeholders.purchase_type.cgst')"
                            {{-- :data="$data" --}}
                            value="{{ $data?->cgst ?? '0.00' }}"
                            data-key="cgst" :form-mode="$formMode" class="decimal"/>
                    </x-form-field-wrapper>
                    <x-form-field-wrapper class="col-lg-4 col-12"  :label="__('labels.purchase_type.sgst')"  id="sgst_section">
                        <x-input type="number" name="sgst" id="sgst"
                            :placeholder="__('placeholders.purchase_type.sgst')"
                            value="{{ $data?->sgst ?? '0.00' }}"
                            {{-- :data="$data" --}}
                            data-key="sgst" :form-mode="$formMode" class="decimal"/>
                    </x-form-field-wrapper>
                    <x-form-field-wrapper class="col-lg-4 col-12"  :label="__('labels.purchase_type.igst')"  id="igst_section">
                        <x-input type="number" name="igst" id="igst"
                            :placeholder="__('placeholders.purchase_type.igst')"
                            value="{{ $data?->igst ?? '0.00' }}"
                            {{-- :data="$data" --}}
                            data-key="igst" :form-mode="$formMode" class="decimal"/>
                    </x-form-field-wrapper>
                </div>
            </x-form-fieldset>
    </x-form>
</x-modal>

<!-- Modal End -->

<script>
    $(document).ready(function() {
    const hideSections = @json($hideSection);
    
    hideSections.forEach(id => {
        const section = $(`#${id}`);
        section.hide(); 
    });
    
    const purchaseTypeForm = document.getElementById('purchase_type_form');
       if (!purchaseTypeForm) {
        console.error('Form not found: purchase_type_form');
        return;
    }
    
    const formMode = $('#form_mode').val();

    if(formMode === 'view') return; // disable submit in view mode

    const purchaseTypeFormValidation = FormValidation.formValidation(purchaseTypeForm, {
        fields: {
            name: { validators: { notEmpty: { message: 'Please enter Tax Category name' } } },
            type: { validators: { notEmpty: { message: 'Please Select Tax Type' } } },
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
    

    // Initialize select2 for dropdowns

    const select2Ids = ['account_id','taxation_type','region','transaction_type'];

    select2Ids.forEach(element => {
        let id = `#${element}`;
        $(id).select2({
            dropdownParent: $('#purchase_type_modal')
        });

        $(id).on("select2:open", function() {
            let searchInput = $(this).data("select2").$dropdown.find(".select2-search__field");

            searchInput.on("keydown", function(event) {
                if (event.which === 13) {
                    $(id).select2("close");
                    if (typeof moveFocusToNextField === 'function') {
                        moveFocusToNextField($(id));
                    }
                }
            });
        });
    });

    // Show/Hide GST fields based on Taxation Type
    $(document).on('change', '#region', function(){
        regionBasedGST();
        
    });
    $(document).on('change', '#taxation_type', function(){
        toggleGSTSection();
    });

    setTimeout(() => { $('#name').focus(); }, 400);
});

function regionBasedGST(){
    let region = $('#region').val();
    if(region === 'interstate'){
        $('#cgst_section').hide();
        $('#sgst_section').hide();
        $('#igst_section').show();
        $('#cgst').val(0);
        $('#sgst').val(0);
    } else if(region === 'local'){
        $('#cgst_section').show();
        $('#sgst_section').show();
        $('#igst_section').hide();
        $('#igst').val(0);
    } else {
        $('#cgst_section').show();
        $('#sgst_section').show();
        $('#igst_section').show();
    }
}

function toggleGSTSection(){
    let taxationType = $('#taxation_type').val();
    if(taxationType !== 'taxable'){
        $('#gst_detail_section').hide();
        $('#cgst').val(0);
        $('#sgst').val(0);
        $('#igst').val(0);
    } else {
        $('#gst_detail_section').show();
        regionBasedGST();
    }
}

</script>  