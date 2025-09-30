@php
$data = $modalData['data'] ?? null;
$formMode = $modalData['form_mode'] ?? 'create'; // create | edit | view
$selectedBrokerGroupeId = $modalData['selected_broker_group_id'] ?? null;
@endphp

<!-- Modal Start -->
<x-modal id="broker_modal" :title="$modalData['title'] ?? ''" size="modal-fullscreen" :footer-buttons="[
        [
            'type' => 'submit',
            'form' => 'broker_form',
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
    <x-form id="broker_form">
        {{-- <div class="row g-3"> --}}
        {{-- Hidden Inputs  --}}
        <x-input type="hidden" name="uuid" id="uuid" :data="$data" value="{{ $modalData['uuid'] ?? '' }}" />
        <x-input type="hidden" name="form_mode" id="form_mode" :data="$data" value="{{ $formMode }}" />

        <!-- Group Details -->
        <x-form-fieldset title="{{ __('labels.broker.general_details') }}" fieldset-class="border rounded p-3 mb-3"
            legend-class="float-none w-auto px-2 fw-bold fs-6 bg-primary-subtle" row-class="">
            <div class="row">
                <x-form-field-wrapper class="col-lg-3 col-12" :label="__('labels.broker.name')" :required="true">
                    <x-input type="text" name="name" id="name" :placeholder="__('placeholders.broker.name')"
                        :data="$data" data-key="name" :form-mode="$formMode" />
                </x-form-field-wrapper>
                <x-form-field-wrapper class="col-lg-3 col-12" :label="__('labels.broker.print_name')" :required="true">
                    <x-input type="text" name="print_name" id="print_name"
                        :placeholder="__('placeholders.broker.print_name')" :data="$data" data-key="print_name"
                        :form-mode="$formMode" />
                </x-form-field-wrapper>
                <x-form-field-wrapper class="col-lg-1 col-12" :label="__('labels.account.party_type')"
                :required="true">
                    <x-select id="party_type" name="party_type"
                        :placeHolder="__('placeholders.account.party_type')"
                        :options="collect(['broker' => 'Broker'])"
                        :selected="$data->party_type ?? 'broker'"  :disabled="$formMode === 'view'"
                        class="" />
                </x-form-field-wrapper>
                <x-form-field-wrapper class="col-lg-2 col-12" :label="__('labels.broker.account_group_id')"
                :required="true">
                    <x-select id="account_group_id" name="account_group_id"
                        :placeHolder="__('placeholders.broker.account_group_id')"
                        :options="collect($modalData['accountGroups']->pluck('name', 'id'))"
                        :selected="$data->account_group_id ?? $selectedBrokerGroupeId"  :disabled="$formMode === 'view'"
                        class="" />
                </x-form-field-wrapper>
                <x-form-field-wrapper class="col-lg-3 col-12">
                    <div class="d-flex align-items-center gap-1">
                        <div class="col-9">
                            <x-label for="opening_balance" :text="__('labels.account.opening_balance')" :required="true"/> <span
                                class="small text-muted">(Rs.)</span>
                        </div>
                        <div class="col-3">
                            <x-label for="opening_type" :required="true" text="Dr/Cr" />
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-1">
                        <!-- Opening Balance: 90% width -->
                        <div class="col-9">
                            <x-input type="number" name="opening_balance" id="opening_balance" class="balance-input"
                                value="{{ $data?->currentYearBalance?->opening_balance ?? '0.00' }}"
                                :placeHolder="__('placeholders.account.opening_balance')" class="decimal"
                                data-key="opening_balance" :form-mode="$formMode" :disabled="$formMode === 'view'" />
                        </div>

                        <!-- Balance Type: 10% width -->
                        <div class="col-3">
                            <x-input type="text" name="opening_type" id="opening_type" class="balance-type text-center"
                                pattern="[DCdc]" maxlength="1"
                                value="{{ $data?->currentYearBalance?->opening_type ?? 'D' }}" :form-mode="$formMode"
                                :disabled="$formMode === 'view'" title="Only D or C allowed" />
                        </div>
                    </div>
                </x-form-field-wrapper>
            </div>
            <div class="row">
                <x-form-field-wrapper class="col-lg-2 col-12" :label="__('labels.broker.pan')" >
                    <x-input type="text" name="pan" id="pan" :placeholder="__('placeholders.broker.pan')" :data="$data?->taxDetail"
                        data-key="pan" :form-mode="$formMode" />
                </x-form-field-wrapper>
                <x-form-field-wrapper class="col-lg-2 col-12" :label="__('labels.broker.mobile_number')"
                    >
                    <x-input type="number" name="mobile_number" id="mobile_number"
                        :placeholder="__('placeholders.broker.mobile_number')" :data="$data" data-key="mobile_number"
                        :form-mode="$formMode" />
                </x-form-field-wrapper>
                <x-form-field-wrapper class="col-lg-3 col-12" :label="__('labels.broker.email')" :required="true">
                    <x-input type="text" name="email" id="email" :placeholder="__('placeholders.broker.email')"
                        :data="$data" data-key="email" :form-mode="$formMode" />
                </x-form-field-wrapper>
                <x-form-field-wrapper class="col-lg-1 col-12" :label="__('labels.broker.is_billwise')" :required="true">
                    @php
                    $isBillWise = config('constants.is_bill_wise');
                    @endphp
                    <x-select id="is_billwise" name="is_billwise" :options="$isBillWise"
                        :placeHolder="__('placeholders.broker.is_billwise')" :selected="$data->is_billwise ?? 'yes' "
                        :disabled="$formMode === 'view'" class="" />
                </x-form-field-wrapper>
                <x-form-field-wrapper class="col-lg-2 col-12" :label="__('labels.broker.country_id')" >
                    <x-select id="country_id" name="country_id" :placeHolder="__('placeholders.broker.country_id')"
                        :options="collect($modalData['countries']->pluck('name', 'id'))"
                        :selected="$data->country_id ?? 1"  :disabled="$formMode === 'view'"
                        class="" />
                </x-form-field-wrapper>
                <x-form-field-wrapper class="col-lg-2 col-12" :label="__('labels.broker.state_id')" >
                    <x-select id="state_id" name="state_id" :placeHolder="__('placeholders.broker.state_id')"
                        :options="collect($modalData['states']->pluck('name', 'id'))" :selected="$data->state_id  ?? session('company_state_id')"
                         :disabled="$formMode === 'view'" class="" />
                </x-form-field-wrapper>
            </div>
            <div class="row">
                <x-form-field-wrapper class="col-lg-2 col-12" :label="__('labels.broker.city')" >
                    <x-input type="text" name="city" id="city" :placeholder="__('placeholders.broker.city')"
                        :data="$data" data-key="city" :form-mode="$formMode" />
                </x-form-field-wrapper>
                <x-form-field-wrapper class="col-lg-2 col-12" :label="__('labels.broker.postal_code')" >
                    <x-input type="number" name="postal_code" id="postal_code"
                        :placeholder="__('placeholders.broker.postal_code')" :data="$data" data-key="postal_code"
                        :form-mode="$formMode" />
                </x-form-field-wrapper>
                <x-form-field-wrapper class="col-lg-4 col-12" :label="__('labels.broker.address_one')" >
                    <x-input type="text" name="address_one" id="address_one"
                        :placeholder="__('placeholders.broker.address_one')" :data="$data" data-key="address_one"
                        :form-mode="$formMode" />
                </x-form-field-wrapper>
                <x-form-field-wrapper class="col-lg-4 col-12" :label="__('labels.broker.address_two')" >
                    <x-input type="text" name="address_two" id="address_two"
                        :placeholder="__('placeholders.broker.address_two')" :data="$data" data-key="address_two"
                        :form-mode="$formMode" />
                </x-form-field-wrapper>
            </div>
        </x-form-fieldset>
        <x-form-fieldset title="{{ __('labels.broker.commission_details') }}" fieldset-class="border rounded p-3 mb-3"
            legend-class="float-none w-auto px-2 fw-bold fs-6 bg-primary-subtle" row-class="">
            <div class="row">
                <x-form-field-wrapper class="col-lg-2 col-12" :label="__('labels.broker.sale_commission_rate')"
                    >
                    <x-input type="number" name="sale_commission_rate" id="sale_commission_rate"
                        :placeholder="__('placeholders.broker.sale_commission_rate')" class="decimal" 
                        value="{{ $data?->preference?->sale_commission_rate ?? '0.00' }}"
                        data-key="sale_commission_rate" :form-mode="$formMode" />
                </x-form-field-wrapper>
                <x-form-field-wrapper class="col-lg-2 col-12" :label="__('labels.broker.sale_unit_id')"
                    >
                    <x-select id="sale_unit_id" name="sale_unit_id"
                        :placeHolder="__('placeholders.broker.sale_unit_id')"
                        :options="collect($modalData['units']->pluck('name', 'id'))"
                        :selected="$data->sale_unit_id ?? ''"  :disabled="$formMode === 'view'"
                        class="" />
                </x-form-field-wrapper>
                <x-form-field-wrapper class="col-lg-2 col-12" :label="__('labels.broker.purchase_commission_rate')"
                    >
                    <x-input type="number" name="purchase_commission_rate" id="purchase_commission_rate"
                        :placeholder="__('placeholders.broker.purchase_commission_rate')" class="decimal"
                        value="{{ $data?->preference?->purchase_commission_rate ?? '0.00' }}"
                        data-key="purchase_commission_rate" :form-mode="$formMode" />
                </x-form-field-wrapper>
                <x-form-field-wrapper class="col-lg-2 col-12" :label="__('labels.broker.purchase_unit_id')"
                    >
                    <x-select id="purchase_unit_id" name="purchase_unit_id"
                        :placeHolder="__('placeholders.broker.purchase_unit_id')"
                        :options="collect($modalData['units']->pluck('name', 'id'))"
                        :selected="$data->purchase_unit_id ?? ''"  :disabled="$formMode === 'view'"
                        class="" />
                </x-form-field-wrapper>
            </div>
        </x-form-fieldset>
        <x-form-fieldset title="{{ __('labels.broker.bank_details') }}" fieldset-class="border rounded p-3 mb-3"
            legend-class="float-none w-auto px-2 fw-bold fs-6 bg-primary-subtle" row-class="">
            <div class="row">
                <x-form-field-wrapper class="col-lg-3 col-12" :label="__('labels.broker.bank_name')" >
                    <x-input type="text" name="bank_name" id="bank_name"
                        :placeholder="__('placeholders.broker.bank_name')" :data="$data?->bankDetail" data-key="bank_name"
                        :form-mode="$formMode" />
                </x-form-field-wrapper>

                <x-form-field-wrapper class="col-lg-3 col-12" :label="__('labels.broker.bank_branch_name')"
                    >
                    <x-input type="text" name="bank_branch_name" id="bank_branch_name"
                        :placeholder="__('placeholders.broker.bank_branch_name')" :data="$data?->bankDetail"
                        data-key="bank_branch_name" :form-mode="$formMode" />
                </x-form-field-wrapper>

                <x-form-field-wrapper class="col-lg-3 col-12" :label="__('labels.broker.bank_account_number')"
                    >
                    <x-input type="number" name="bank_account_number" id="bank_account_number"
                        :placeholder="__('placeholders.broker.bank_account_number')" :data="$data?->bankDetail"
                        data-key="bank_account_number" :form-mode="$formMode" />
                </x-form-field-wrapper>

                <x-form-field-wrapper class="col-lg-3 col-12" :label="__('labels.broker.bank_ifsc')" >
                    <x-input type="text" name="bank_ifsc" id="bank_ifsc"
                        :placeholder="__('placeholders.broker.bank_ifsc')" :data="$data?->bankDetail" data-key="bank_ifsc"
                        :form-mode="$formMode" />
                </x-form-field-wrapper>
            </div>
        </x-form-fieldset>

    </x-form>
</x-modal>

<!-- Modal End -->

<script>
    $(document).ready(function() {
        const brokerForm = document.getElementById('broker_form');
        const formMode = $('#form_mode').val();
    
        if(formMode === 'view') return; // disable submit in view mode
    
        // // Form Validation
        const brokerFormValidation = FormValidation.formValidation(brokerForm, {
            fields: {
                name: { validators: { notEmpty: { message: 'Please enter Broker name' } } },
                print_name: { validators: { notEmpty: { message: 'Please enter broker name' } } },
                account_group_id: { validators: { notEmpty: { message: 'Please Select Group Type' } } },
                opening_type: { validators: { notEmpty: { message: 'Enter Type' } } },
                party_type: { validators: { notEmpty: { message: 'Select Party Type' } } },
                mobile_number: {
                    validators: {
                            regexp: {
                                regexp: /^[6-9]\d{9}$/,
                                message: 'Enter a valid 10-digit mobile number'
                            },
                            stringLength: {
                                min: 10,
                                max: 10,
                                message: 'Mobile number must be exactly 10 digits'
                            }
                    }
                },
                email: {
                    validators: {
                        emailAddress: {
                            message: 'Enter a valid email address'
                        },
                        regexp: {
                            regexp: /^[^\s@]+@[^\s@]+\.[^\s@]+$/,
                            message: 'Email format is not valid'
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

    
        $('#broker_form').on('submit', function(e) {
            e.preventDefault();
            brokerFormValidation.validate().then(function(status) {
                if (status !== 'Valid') return;
    
                let formData = $(brokerForm).serializeArray();

                let uuid = $('#uuid').val();
                let url = formMode === 'create' ? brokerStore : brokerUpdate(uuid);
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

                        $('#broker_modal').modal('hide');

                        notyf.open({ type: 'success', message: response.message ?? (formMode === 'create' ? 'Saved successfully!' : 'Updated successfully!') });

                        if ($.fn.dataTable.isDataTable('#broker_table')) {
                            var table = $('#broker_table').DataTable(); 
                            table.draw(false); 
                        }
                    },
                    error: function(xhr) {
                        $('.text-danger').remove();
                        if(xhr.status === 422) {
                            $.each(xhr.responseJSON.errors, function(key, messages) {
                                let input = $(`#broker_form [name="${key}"]`);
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

        const select2Ids = ['country_id','account_group_id','state_id','is_billwise','sale_unit_id','purchase_unit_id'];

        select2Ids.forEach(element => {
            let id = `#${element}`;
            $(id).select2({
                dropdownParent: $('#broker_modal')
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
        $(document).on('input', '#opening_balance', function() {
            let value = $(this).val();

            // Remove negative sign
            if (value < 0) {
                $(this).val(Math.abs(value));
            }
        });

          $(document).on("input", "#pan", function () {
                let value = $(this).val();

                if (value) {
                value = value.toUpperCase();
                $(this).val(value);
                }
            });


        $(document).on('input', '.balance-type', function() {
                let value = $(this).val().toUpperCase(); 
            if (value !== 'D' && value !== 'C') {
                value = '';
                 notyf.open({
                    type: 'warning',
                    message: 'only D or C allowed!'
                });
            }
            $(this).val(value);
            $(this).select();
        });

        $(document).on('input', '#email', function () {
            let value = $(this).val();

            if (value) {
                value = value.toLowerCase();
                $(this).val(value);
            }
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

        setTimeout(() => { $('#name').focus(); }, 400);
    });

 
</script>