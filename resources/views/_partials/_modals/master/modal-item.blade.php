@php
$data = $modalData['data'] ?? null;
$formMode = $modalData['form_mode'] ?? 'create'; // create | edit | view
@endphp

<!-- Modal Start -->
<x-modal 
    id="item_modal" 
    :title="$modalData['title'] ?? ''" 
    size="modal-xl"
    :footer-buttons="[
        [
            'type' => 'submit',
            'form' => 'item_form',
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
    <x-form id="item_form">
        {{-- <div class="row g-3"> --}}
            {{--  Hidden Inputs  --}}
            <x-input type="hidden" name="uuid" id="uuid" :data="$data" value="{{ $modalData['uuid'] ?? '' }}" />
            <x-input type="hidden" name="form_mode" id="form_mode" :data="$data" value="{{ $formMode }}" />

            <!-- Group Details -->
            <x-form-fieldset 
                title="{{ __('labels.item.group_details') }}"
                fieldset-class="border rounded p-3 mb-3"
                legend-class="float-none w-auto px-2 fw-bold fs-6 bg-primary-subtle"
                row-class="">
                <div class="row">
                    <x-form-field-wrapper class="col-lg-5 col-12"  :label="__('labels.item.name')" :required="true">
                        <x-input type="text" name="name" id="name"
                            :placeholder="__('placeholders.item.name')"
                            :data="$data"
                            data-key="name" :form-mode="$formMode" />
                    </x-form-field-wrapper>
                    <x-form-field-wrapper class="col-lg-4 col-12"  :label="__('labels.item.print_name')" :required="true">
                        <x-input type="text" name="print_name" id="print_name"
                            :placeholder="__('placeholders.item.print_name')"
                            :data="$data"
                            data-key="print_name" :form-mode="$formMode" />
                    </x-form-field-wrapper>
                    <x-form-field-wrapper class="col-lg-3 col-12"  :label="__('labels.item.item_group_id')" :required="true">
                    <x-select
                            id="item_group_id"
                            name="item_group_id"
                            :placeHolder="__('placeholders.item.item_group_id')"
                            :options="collect($modalData['itemGroups']->pluck('name', 'id'))"
                            :selected="$data->item_group_id ?? ''"
                            :required="true"
                            :disabled="$formMode === 'view'"
                            class=""
                        />
                    </x-form-field-wrapper>
                </div>
                <div class="row">
                    <x-form-field-wrapper class="col-lg-3 col-12"  :label="__('labels.item.unit_id')" :required="true">
                        <x-select
                                id="unit_id"
                                name="unit_id"
                                :placeHolder="__('placeholders.item.unit_id')"
                                :options="collect($modalData['units']->pluck('name', 'id'))"
                                :selected="$data->unit_id ?? ''"
                                :disabled="$formMode === 'view'"
                                class=""
                            />
                        </x-form-field-wrapper>
                    <x-form-field-wrapper class="col-lg-3 col-12"  :label="__('labels.item.opening_qty')" >
                        <x-input type="number" name="opening_qty" id="opening_qty"
                            :placeholder="__('placeholders.item.opening_qty')"
                            {{-- :data="$data" --}}
                            value="{{ $data?->currentYearBalance?->opening_qty ?? '0.00' }}"
                            data-key="opening_qty" :form-mode="$formMode" />
                    </x-form-field-wrapper>
                    <x-form-field-wrapper class="col-lg-3 col-12"  :label="__('labels.item.opening_value')" >
                        <x-input type="number" name="opening_value" id="opening_value"
                            :placeholder="__('placeholders.item.opening_value')"
                            {{-- :data="$data" --}}
                            value="{{ $data?->currentYearBalance?->opening_value ?? '0.00' }}"
                            class="decimal"
                            data-key="opening_value" :form-mode="$formMode" />
                    </x-form-field-wrapper>
                </div>
                
            </x-form-fieldset>
            <x-form-fieldset 
                title="{{ __('labels.item.tax_info') }}"
                fieldset-class="border rounded p-3 mb-3"
                legend-class="float-none w-auto px-2 fw-bold fs-6 bg-primary-subtle"
                row-class="">

                <div class="row">
                    <x-form-field-wrapper class="col-lg-3 col-12"  :label="__('labels.item.tax_category_id')" 
                    :required="true"
                    >
                    <x-select
                    id="tax_category_id"
                    name="tax_category_id"
                    :placeHolder="__('placeholders.item.tax_category_id')"
                    :options="collect($modalData['taxCategories']->pluck('name', 'id'))"
                    :selected="$data->tax_category_id ?? ''"
                    :disabled="$formMode === 'view'"
                    
                    />
                    </x-form-field-wrapper>
                    <x-form-field-wrapper class="col-lg-3 col-12"  :label="__('labels.item.hsn_sac_code')" >
                        <x-input type="text" name="hsn_sac_code" id="hsn_sac_code"
                            :placeholder="__('placeholders.item.hsn_sac_code')"
                            :data="$data"
                            data-key="hsn_sac_code" :form-mode="$formMode" />
                    </x-form-field-wrapper>
                    {{-- Is Bill Wise --}}
                    <x-form-field-wrapper class="col-lg-2 col-12"  :label="__('labels.item.is_maintain_stock_balance')">
                        @php
                            $isBillWise = config('constants.is_maintain_stock_balance');
                        @endphp
                        <x-select id="is_maintain_stock_balance" name="is_maintain_stock_balance" :options="$isBillWise" :placeHolder="__('placeholders.item.is_maintain_stock_balance')"
                        :selected="$data->is_maintain_stock_balance ?? 'yes' "  :disabled="$formMode === 'view'"
                        class="" />
                    </x-form-field-wrapper>
                </div>
            </x-form-fieldset>

    </x-form>
</x-modal>

<!-- Modal End -->

<script>
    $(document).ready(function() {
        const itemForm = document.getElementById('item_form');
        const formMode = $('#form_mode').val();
    
        if(formMode === 'view') return; // disable submit in view mode
    
        const itemFormValidation = FormValidation.formValidation(itemForm, {
            fields: {
                name: { validators: { notEmpty: { message: 'Please Enter Item Name' } } },
                print_name: { validators: { notEmpty: { message: 'Please Enter Item Print Name' } } },
                unit_id: { validators: { notEmpty: { message: 'Please Select Unit' } } },
                item_group_id: { validators: { notEmpty: { message: 'Please Select Item Group' } } },
                tax_category_id: { validators: { notEmpty: { message: 'Please Select Tax Category' } } },
                opening_value: { 
                    validators: {
                        callback: {
                            message: 'Please Enter Opening Value',
                            callback: function(value, validator, $field) {
                                const openingQty = parseFloat($('#opening_qty').val()) || 0;
                                const openingValue = parseFloat($('#opening_value').val()) || 0;
                                if (openingQty > 0) {
                                    return openingValue !== '' && !isNaN(parseFloat(openingValue)) && openingValue !== parseFloat(0);
                                }
                                return true; 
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
    
        $('#item_form').on('submit', function(e) {
            e.preventDefault();
            itemFormValidation.validate().then(function(status) {
                if (status !== 'Valid') return;
    
                let formData = $(itemForm).serializeArray();

                let uuid = $('#uuid').val();
                let url = formMode === 'create' ? itemStore : itemUpdate(uuid);
                let method = formMode === 'create' ? 'POST' : 'PUT';

                $.ajax({
                    url: url,
                    type: method,
                    data: formData,
                    beforeSend: function() {
                        setLoading("#saveBtn", true,
                            formMode === 'create' ? "Saving.." : "Updating..",
                            formMode === 'create' ? "Save" : "Update"
                        );
                    },
                    success: function(response) {

                        $('#item_modal').modal('hide');

                        notyf.open({ type: 'success', message: response.message ?? (formMode === 'create' ? 'Saved successfully!' : 'Updated successfully!') });

                        if ($.fn.dataTable.isDataTable('#item_table')) {
                            var table = $('#item_table').DataTable(); 
                            table.draw(false); 
                        }
                    },
                    error: function(xhr) {
                        $('.text-danger').remove();
                        if(xhr.status === 422) {
                            $.each(xhr.responseJSON.errors, function(key, messages) {
                                let input = $(`#item_form [name="${key}"]`);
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

        const select2Ids = ['item_group_id','tax_category_id','is_maintain_stock_balance','unit_id']

        select2Ids.forEach(element => {
            let id = `#${element}`;
            $(id).select2({
                dropdownParent: $('#item_modal')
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

        $(document).on('input', '#name', function () {
            let value = $(this).val();
            if(value){
                $('#print_name').val(value);
            }
            else{
                $('#print_name').val('');
            }
        });

        $(document).on('input change', '#opening_qty', function () {
            const qty = parseFloat($(this).val()) || 0;
            const openingValue = $('#opening_value');

            if (qty === 0) {
                openingValue.val('').prop('disabled', true);
            } else {
                openingValue.prop('disabled', false);
            }
        });

        $('#opening_qty').trigger('input');
        
        setTimeout(() => { $('#name').focus(); }, 400);
    });

 
</script>