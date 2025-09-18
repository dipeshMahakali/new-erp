@php
$data = $modalData['data'] ?? null;
$formMode = $modalData['form_mode'] ?? 'create'; // create | edit | view
@endphp

<!-- Modal Start -->
<x-modal id="bill_sundry_modal" :title="$modalData['title'] ?? ''" size="modal-xl" :footer-buttons="[
        [
            'type' => 'submit',
            'form' => 'bill_sundry_form',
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
    <x-form id="bill_sundry_form">
        {{-- <div class="row g-3"> --}}
        {{-- Hidden Inputs --}}
        <x-input type="hidden" name="uuid" id="uuid" :data="$data" value="{{ $modalData['uuid'] ?? '' }}" />
        <x-input type="hidden" name="form_mode" id="form_mode" :data="$data" value="{{ $formMode }}" />
        
        
        <x-form-fieldset title="{{ __('labels.bill_sundry.general_details') }}" fieldset-class="border rounded p-3 mb-3"
            legend-class="float-none w-auto px-2 fw-bold fs-6 bg-primary-subtle" row-class="">
            <div class="row">
                <x-form-field-wrapper class="col-lg-3 col-12" :label="__('labels.bill_sundry.name')" :required="true">
                    <x-input type="text" name="name" id="name" :placeholder="__('placeholders.bill_sundry.name')"
                        :data="$data" data-key="name" :form-mode="$formMode" />
                </x-form-field-wrapper>
                <x-form-field-wrapper class="col-lg-3 col-12" :label="__('labels.bill_sundry.print_name')"
                    :required="true">
                    <x-input type="text" name="print_name" id="print_name"
                        :placeholder="__('placeholders.bill_sundry.print_name')" :data="$data" data-key="print_name"
                        :form-mode="$formMode" />
                </x-form-field-wrapper>
                <x-form-field-wrapper class="col-lg-2 col-12" :label="__('labels.bill_sundry.bill_sundry_type')"
                    :required="true">
                    @php
                    $gstType = config('constants.bill_sundry_type');
                    @endphp
                    <x-select id="bill_sundry_type" name="bill_sundry_type" :options="$gstType"
                        :placeHolder="__('placeholders.bill_sundry.bill_sundry_type')"
                        :selected="$data?->bill_sundry_type ?? 'additive'" :disabled="$formMode === 'view'" class="" />
                </x-form-field-wrapper>
                <x-form-field-wrapper class="col-lg-2 col-12" :label="__('labels.bill_sundry.default_value')"
                    :required="true">
                    <x-input type="text" name="default_value" id="default_value"
                        :placeholder="__('placeholders.bill_sundry.default_value')" :data="$data"
                        data-key="default_value" :form-mode="$formMode" />
                </x-form-field-wrapper>
                <x-form-field-wrapper class="col-lg-2    col-12"
                    :label="__('labels.bill_sundry.bill_sundry_amount_round_off')" :required="true">
                    @php
                    $gstType = config('constants.bill_sundry_amount_round_off');
                    @endphp
                    <x-select id="bill_sundry_amount_round_off" name="bill_sundry_amount_round_off" :options="$gstType"
                        :placeHolder="__('placeholders.bill_sundry.bill_sundry_amount_round_off')"
                        :selected="$data?->bill_sundry_amount_round_off ?? 'yes'" :disabled="$formMode === 'view'"
                        class="" />
                </x-form-field-wrapper>
            </div>
        </x-form-fieldset>
        <x-form-fieldset title="{{ __('labels.bill_sundry.purchase_voucher') }}"
            fieldset-class="border rounded p-3 mb-3"
            legend-class="float-none w-auto px-2 fw-bold fs-6 bg-primary-subtle" row-class="">
            <div class="row">
                <x-form-field-wrapper class="col-lg-3 col-12"
                    :label="__('labels.bill_sundry.purchase_adjust_in_amount')" :required="true">
                    @php
                    $adjustInPurchase = config('constants.purchase_adjust_in_amount');
                    @endphp
                    <x-select id="purchase_adjust_in_amount" name="purchase_adjust_in_amount"
                        :options="$adjustInPurchase"
                        :placeHolder="__('placeholders.bill_sundry.purchase_adjust_in_amount')"
                        :selected="$data?->purchase_adjust_in_amount ?? 'yes'" :disabled="$formMode === 'view'"
                        class="" />
                </x-form-field-wrapper>

                <x-form-field-wrapper class="col-lg-3 col-12"
                    :label="__('labels.bill_sundry.purchase_account_type')" :required="true"
                    id="purchase_account_type_section">
                    @php
                    $adjustInPurchase = config('constants.purchase_account_type');
                    @endphp
                    <x-select id="purchase_account_type" name="purchase_account_type"
                        :options="$adjustInPurchase"
                        :placeHolder="__('placeholders.bill_sundry.purchase_account_type')"
                        :selected="$data?->purchase_account_type ?? ''" :disabled="$formMode === 'view'"
                        class="" />
                </x-form-field-wrapper>

                <x-form-field-wrapper class="col-lg-4 col-12"
                    :label="__('labels.bill_sundry.purchase_account_id')" :required="true"
                    id="purchase_account_id_section">
                    <x-select id="purchase_account_id" name="purchase_account_id"
                        :options="$modalData['accounts']->pluck('name', 'id')"
                        :placeHolder="__('placeholders.bill_sundry.purchase_account_id')"
                        :selected="$data?->purchase_account_id ?? ''" :disabled="$formMode === 'view'"
                        class="" />
                </x-form-field-wrapper>
            </div>
            <div class="row mt-1">
                <x-form-field-wrapper class="col-lg-3 col-12"
                    :label="__('labels.bill_sundry.purchase_adjust_in_party_amount')" :required="true">
                    @php
                    $adjustInPurchase = config('constants.purchase_adjust_in_party_amount');
                    @endphp
                    <x-select id="purchase_adjust_in_party_amount" name="purchase_adjust_in_party_amount"
                        :options="$adjustInPurchase"
                        :placeHolder="__('placeholders.bill_sundry.purchase_adjust_in_party_amount')"
                        :selected="$data?->purchase_adjust_in_party_amount ?? 'yes'" :disabled="$formMode === 'view'"
                        class="" />
                </x-form-field-wrapper>

                <x-form-field-wrapper class="col-lg-3 col-12"
                    :label="__('labels.bill_sundry.purchase_party_account_type')" :required="true"
                    id="purchase_party_account_type_section">
                    @php
                    $adjustInPurchase = config('constants.purchase_party_account_type');
                    @endphp
                    <x-select id="purchase_party_account_type" name="purchase_party_account_type"
                        :options="$adjustInPurchase"
                        :placeHolder="__('placeholders.bill_sundry.purchase_party_account_type')"
                        :selected="$data?->purchase_party_account_type ?? ''" :disabled="$formMode === 'view'"
                        class="" />
                </x-form-field-wrapper>

                <x-form-field-wrapper class="col-lg-4 col-12"
                    :label="__('labels.bill_sundry.purchase_party_account_id')" :required="true"
                    id="purchase_party_account_id_section">
                    <x-select id="purchase_party_account_id" name="purchase_party_account_id"
                        :options="$modalData['accounts']->pluck('name', 'id')"
                        :placeHolder="__('placeholders.bill_sundry.purchase_party_account_id')"
                        :selected="$data?->purchase_party_account_id ?? ''" :disabled="$formMode === 'view'"
                        class="" />
                </x-form-field-wrapper>
            </div>
            <div class="row mt-1">
                <x-form-field-wrapper class="col-lg-3 col-12"
                    :label="__('labels.bill_sundry.purchase_post_over_and_above')" :required="true">
                    @php
                    $adjustInPurchase = config('constants.purchase_post_over_and_above');
                    @endphp
                    <x-select id="purchase_post_over_and_above" name="purchase_post_over_and_above"
                        :options="$adjustInPurchase"
                        :placeHolder="__('placeholders.bill_sundry.purchase_post_over_and_above')"
                        :selected="$data?->purchase_post_over_and_above ?? 'no'" :disabled="$formMode === 'view'"
                        class="" />
                </x-form-field-wrapper>
            </div>
        </x-form-fieldset>
        <x-form-fieldset title="{{ __('labels.bill_sundry.sale_voucher') }}" fieldset-class="border rounded p-3 mb-3"
            legend-class="float-none w-auto px-2 fw-bold fs-6 bg-primary-subtle" row-class="">
            <div class="row">
                <x-form-field-wrapper class="col-lg-3 col-12" :label="__('labels.bill_sundry.sale_adjust_in_amount')"
                    :required="true">
                    @php
                    $adjustInPurchase = config('constants.sale_adjust_in_amount');
                    @endphp
                    <x-select id="sale_adjust_in_amount" name="sale_adjust_in_amount" :options="$adjustInPurchase"
                        :placeHolder="__('placeholders.bill_sundry.sale_adjust_in_amount')"
                        :selected="$data?->sale_adjust_in_amount ?? 'yes'" :disabled="$formMode === 'view'" class="" />
                </x-form-field-wrapper>

                <x-form-field-wrapper class="col-lg-3 col-12"
                    :label="__('labels.bill_sundry.sale_account_type')" :required="true"
                    id="sale_account_type_section">
                    @php
                    $adjustInSale = config('constants.sale_account_type');
                    @endphp
                    <x-select id="sale_account_type" name="sale_account_type" :options="$adjustInSale"
                        :placeHolder="__('placeholders.bill_sundry.sale_account_type')"
                        :selected="$data?->sale_account_type ?? ''" :disabled="$formMode === 'view'" class="" />
                </x-form-field-wrapper>

                <x-form-field-wrapper class="col-lg-4 col-12" :label="__('labels.bill_sundry.sale_account_id')"
                    :required="true" id="sale_account_id_section">
                    <x-select id="sale_account_id" name="sale_account_id"
                        :options="$modalData['accounts']->pluck('name', 'id')"
                        :placeHolder="__('placeholders.bill_sundry.sale_account_id')"
                        :selected="$data?->sale_account_id ?? ''" :disabled="$formMode === 'view'" class="" />
                </x-form-field-wrapper>
            </div>
            <div class="row mt-1">
                <x-form-field-wrapper class="col-lg-3 col-12"
                    :label="__('labels.bill_sundry.sale_adjust_in_party_amount')" :required="true">
                    @php
                    $adjustInPurchase = config('constants.sale_adjust_in_party_amount');
                    @endphp
                    <x-select id="sale_adjust_in_party_amount" name="sale_adjust_in_party_amount"
                        :options="$adjustInPurchase"
                        :placeHolder="__('placeholders.bill_sundry.sale_adjust_in_party_amount')"
                        :selected="$data?->sale_adjust_in_party_amount ?? 'yes'" :disabled="$formMode === 'view'"
                        class="" />
                </x-form-field-wrapper>

                <x-form-field-wrapper class="col-lg-3 col-12" id="sale_party_account_type_section"
                    :label="__('labels.bill_sundry.sale_party_account_type')" :required="true">
                    @php
                    $adjustInSale = config('constants.sale_party_account_type');
                    @endphp
                    <x-select id="sale_party_account_type" name="sale_party_account_type"
                        :options="$adjustInSale"
                        :placeHolder="__('placeholders.bill_sundry.sale_party_account_type')"
                        :selected="$data?->sale_party_account_type ?? ''" :disabled="$formMode === 'view'"
                        class="" />
                </x-form-field-wrapper>

                <x-form-field-wrapper class="col-lg-4 col-12"
                    :label="__('labels.bill_sundry.sale_party_account_id')" :required="true"
                    id="sale_party_account_id_section">
                    <x-select id="sale_party_account_id" name="sale_party_account_id"
                        :options="$modalData['accounts']->pluck('name', 'id')"
                        :placeHolder="__('placeholders.bill_sundry.sale_party_account_id')"
                        :selected="$data?->sale_party_account_id ?? ''" :disabled="$formMode === 'view'"
                        class="" />
                </x-form-field-wrapper>
            </div>
            <div class="row mt-1">
                <x-form-field-wrapper class="col-lg-3 col-12" :label="__('labels.bill_sundry.sale_post_over_and_above')"
                    :required="true">
                    @php
                    $adjustInPurchase = config('constants.sale_post_over_and_above');
                    @endphp
                    <x-select id="sale_post_over_and_above" name="sale_post_over_and_above" :options="$adjustInPurchase"
                        :placeHolder="__('placeholders.bill_sundry.sale_post_over_and_above')"
                        :selected="$data?->sale_post_over_and_above ?? 'no'" :disabled="$formMode === 'view'"
                        class="" />
                </x-form-field-wrapper>
            </div>
        </x-form-fieldset>
    </x-form>
</x-modal>

<!-- Modal End -->



<script>
    $(document).ready(function() {
    const taxCategoryForm = document.getElementById('bill_sundry_form');
       if (!taxCategoryForm) {
        console.error('Form not found: bill_sundry_form');
        return;
    }
    
    const formMode = $('#form_mode').val();

    if(formMode === 'view') return; // disable submit in view mode

    const taxCategoryFormValidation = FormValidation.formValidation(taxCategoryForm, {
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
                zero_tax_type: {
                    validators: {
                        callback: {
                            message: 'Please select Zero Tax Type',
                            callback: function(input) {
                                const value = input.value;
                                const igst = parseFloat($('#igst').val()) || 0;
                                const cgst = parseFloat($('#cgst').val()) || 0;
                                const sgst = parseFloat($('#sgst').val()) || 0;

                                if (igst === 0 && cgst === 0 && sgst === 0) {
                                    return {
                                        valid: value !== null && value !== ''
                                    };
                                }

                                return { valid: true }; // otherwise always valid
                            }
                        }
                    }
                }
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

    $('#bill_sundry_form').on('submit', function(e) {
        e.preventDefault();
        taxCategoryFormValidation.validate().then(function(status) {
            if (status !== 'Valid') return;

            let formArray = $(taxCategoryForm).serializeArray();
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
            let url = formMode === 'create' ? taxCategoryStore : taxCategoryUpdate(uuid);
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
                    $('#bill_sundry_modal').modal('hide');
                    notyf.open({ type: 'success', message: response.message ?? (formMode === 'create' ? 'Saved successfully!' : 'Updated successfully!') });

                    if ($.fn.dataTable.isDataTable('#bill_sundry_table')) {
                        var table = $('#bill_sundry_table').DataTable(); 
                        table.draw(false); 
                    }


                },
                error: function(xhr) {
                    $('.text-danger').remove();
                    if(xhr.status === 422) {
                        $.each(xhr.responseJSON.errors, function(key, messages) {
                            let input = $(`#bill_sundry_form [name="${key}"]`);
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

    $(document).on('input', '#name', function () {
        let value = $(this).val();
        if(value){
            $('#print_name').val(value);
        }
        else{
            $('#print_name').val('');
        }
    });

    let hideSection = ['sale_party_account_id_section','sale_account_id_section','purchase_party_account_id_section','purchase_account_id_section','purchase_party_account_type_section','purchase_account_type_section','sale_party_account_type_section','sale_account_type_section'];

    hideSection.forEach(id => {
        const section = $(`#${id}`);
        section.hide(); 
    });

    const toggleConfig = [
        {
            element: '#purchase_adjust_in_amount',
            value: 'no',
            show: [$('#purchase_account_type_section')],
            hide: [$('#purchase_account_type_section'), $('#purchase_account_id_section')]
        },
        {
            element: '#purchase_account_type',
            value: 'specify_account',
            show: [$('#purchase_account_id_section')],
            hide: [$('#purchase_account_id_section')]
        },
        {
            element: '#purchase_adjust_in_party_amount',
            value: 'no',
            show: [$('#purchase_party_account_type_section')],
            hide: [$('#purchase_party_account_id_section')]
        },
        {
            element: '#purchase_party_account_type',
            value: 'specify_account',
            show: [$('#purchase_party_account_id_section')],
            hide: [$('#purchase_party_account_id_section')]
        },
        //========= Sale ========================
        {
            element: '#sale_adjust_in_amount',
            value: 'no',
            show: [$('#sale_account_type_section')],
            hide: [$('#sale_account_type_section'), $('#sale_account_id_section')]
        },
        {
            element: '#sale_account_type',
            value: 'specify_account',
            show: [$('#sale_account_id_section')],
            hide: [$('#sale_account_id_section')]
        },
        {
            element: '#sale_adjust_in_party_amount',
            value: 'no',
            show: [$('#sale_party_account_type_section')],
            hide: [$('#sale_party_account_id_section')]
        },
        {
            element: '#sale_party_account_type',
            value: 'specify_account',
            show: [$('#sale_party_account_id_section')],
            hide: [$('#sale_party_account_id_section')]
        },
    ];

    toggleConfig.forEach(cfg => {
        $(document).on('change', cfg.element, function () {
            toggleElement($(this).val(), cfg.value, cfg.show, cfg.hide);
        });
    });

    const select2Ids = ['bill_sundry_type','purchase_adjust_in_amount','sale_adjust_in_amount','purchase_account_id','purchase_adjust_in_party_amount','purchase_party_account_id','sale_account_id','sale_adjust_in_party_amount','sale_party_account_id','bill_sundry_amount_round_off','purchase_post_over_and_above','sale_post_over_and_above','sale_party_account_type','purchase_party_account_type','purchase_account_type','sale_account_type']

        select2Ids.forEach(element => {
            let id = `#${element}`;
            $(id).select2({
                dropdownParent: $('#bill_sundry_modal')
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

    setTimeout(() => { $('#name').focus(); }, 400);
});

function toggleElement(selectedValue, value, showSections, hideSections) {
    // console.log(selectedValue ,value);
        console.log("showSections", showSections);
        console.log("hideSections", hideSections);
        
    // Compare value
    if (selectedValue === value) {
        // Show sections
        showSections.forEach(section => {
            section.show();
            section.find('select').val(null).trigger('change');
        });
    } else {
        // Hide sections
        hideSections.forEach(section => {
            section.hide();
            section.find('select').val(null).trigger('change');
        });
    }
}


</script>