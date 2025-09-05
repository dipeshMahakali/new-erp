@php
$data = $modalData['data'] ?? null;
$formMode = $modalData['form_mode'] ?? 'create'; // create | edit | view
@endphp

<div class="modal fade" id="accountModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-fullscreen">
        <div class="modal-content">
            <div class="modal-header bg-secondary-subtle border-1">
                <h5 class="text-primary-emphasis fw-bold font-monospace">
                    {{ $modalData['title'] ?? '' }}
                </h5>
            </div>

            <div class="modal-body border-1">
                <form id="accountForm">
                    <input type="hidden" name="uuid" value="{{ $modalData['uuid'] ?? '' }}">
                    <input type="hidden" id="formMode" value="{{ $formMode }}">

                    <div class="row">
                        
                        <div class="col-lg-2 col-md-6 col-sm-12">
                            {{-- Account Name --}}
                            <div class="col form-control-validation">
                                <x-label for="name" :required="true" :text="__('labels.account.name')" />
                                <x-input type="text" name="name" id="name" placeholder="Enter Account Name" :data="$data"
                                    data-key="name" :form-mode="$formMode" :disabled="$formMode==='view'" />
                            </div>

                            {{-- Print Name --}}
                            <div class="col form-control-validation">
                                <x-label for="print_name" :text="__('labels.account.print_name')" />
                                <x-input type="text" name="print_name" id="printName" placeholder="Enter Print Name" :data="$data"
                                    data-key="print_name" :form-mode="$formMode" :disabled="$formMode==='view'" />
                            </div>

                             {{-- Account Group --}}
                            <div class="col form-control-validation">
                                <x-label for="account_group_id" :required="true" :text="__('labels.account.group')" />
                                <x-select name="account_group_id" id="account_group_id"
                                    :options="$modalData['accountGroups']->pluck('name','id')"
                                    :selected="$data->account_group_id ?? ''" :disabled="$formMode==='view'" />
                            </div>


                            @php
                                $balanceType = ['Dr','Cr']
                            @endphp
                              {{-- Account Group --}}
                              <div class="col form-control-validation">
                                <div class="d-flex align-items-center gap-1">
                                    <div style="flex: 0 0 80%;">
                                        <x-label for="opening_balance" :required="true" :text="__('labels.account.opening_balance')" />
                                    </div>
                                    <div style="flex: 0 0 20%;">
                                        <x-label for="balance_type" :required="true" text="Dr/Cr" />
                                    </div>
                                </div>
                                <div class="d-flex align-items-center gap-1">
                                    <!-- Opening Balance: 90% width -->
                                    <div style="flex: 0 0 80%;">
                                        <x-input 
                                            type="number" 
                                            name="opening_balance" 
                                            id="openingBalance" 
                                            placeholder="Enter Opening Balance" 
                                            :data="$data"
                                            data-key="opening_balance" 
                                            :form-mode="$formMode" 
                                            :disabled="$formMode==='view'" 
                                        />
                                    </div>
                            
                                    <!-- Balance Type: 10% width -->
                                    <div style="flex: 0 0 20%;">
                                        <x-input 
                                        type="text" 
                                        name="balance_type" 
                                        id="balanceType"
                                        value="{{ $data->balance_type ?? 'D' }}"  
                                        pattern="[DCdc]"                          
                                        maxlength="1"                             
                                        :form-mode="$formMode" 
                                        :disabled="$formMode==='view'" 
                                        title="Only D or C allowed"
                                    />
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col form-control-validation">
                                <x-label for="opening_balance" :required="true" :text="__('labels.account.opening_balance')" />
                                <x-input type="number" name="opening_balance" id="openingBalance" placeholder="Enter Opening Balance" :data="$data"
                                    data-key="opening_balance" :form-mode="$formMode" :disabled="$formMode==='view'" />
                            </div>

                        </div>

                        {{-- Code --}}
                        <div class="col-md-6 form-control-validation">
                            <x-label for="code" :required="true" :text="__('labels.account.code')" />
                            <x-input type="text" name="code" id="code" placeholder="Auto Generated" :data="$data"
                                data-key="code" :form-mode="$formMode" :disabled="true" />
                        </div>

                        {{-- Bill-wise --}}
                        <div class="col-md-6 form-control-validation">
                            <x-label for="is_billwise" :text="__('labels.account.is_billwise')" />
                            <x-checkbox name="is_billwise" id="is_billwise" :checked="$data->is_billwise ?? false"
                                :disabled="$formMode==='view'" />
                        </div>

                        {{-- Bank Details --}}
                        <div class="col-md-6 form-control-validation">
                            <x-label for="bank_name" :text="__('labels.account.bank_name')" />
                            <x-input type="text" name="bank_name" id="bank_name" :data="$data" data-key="bank_name"
                                :form-mode="$formMode" :disabled="$formMode==='view'" />
                        </div>

                        <div class="col-md-6 form-control-validation">
                            <x-label for="bank_account_number" :text="__('labels.account.bank_account_number')" />
                            <x-input type="text" name="bank_account_number" id="bank_account_number" :data="$data"
                                data-key="bank_account_number" :form-mode="$formMode" :disabled="$formMode==='view'" />
                        </div>

                        <div class="col-md-6 form-control-validation">
                            <x-label for="bank_ifsc" :text="__('labels.account.bank_ifsc')" />
                            <x-input type="text" name="bank_ifsc" id="bank_ifsc" :data="$data" data-key="bank_ifsc"
                                :form-mode="$formMode" :disabled="$formMode==='view'" />
                        </div>

                        <div class="col-md-6 form-control-validation">
                            <x-label for="bank_account_type" :text="__('labels.account.bank_account_type')" />
                            @php
                            $bankTypes = [
                            'saving'=>'Saving', 'current'=>'Current', 'od'=>'Overdraft', 'fd'=>'Fixed Deposit',
                            'rd'=>'Recurring Deposit','cc'=>'Cash Credit','nro'=>'NRO','nre'=>'NRE','fcnr'=>'FCNR',
                            'ppf'=>'PPF','escrow'=>'Escrow','loan'=>'Loan','salary'=>'Salary','demat'=>'Demat'
                            ];
                            @endphp
                            <x-select name="bank_account_type" id="bank_account_type" :options="$bankTypes"
                                :selected="$data->bank_account_type ?? ''" :disabled="$formMode==='view'" />
                        </div>

                        {{-- GST & Tax --}}
                        <div class="col-md-6 form-control-validation">
                            <x-label for="gst_number" :text="__('labels.account.gst_number')" />
                            <x-input type="text" name="gst_number" id="gst_number" :data="$data" data-key="gst_number"
                                :form-mode="$formMode" :disabled="$formMode==='view'" />
                        </div>

                        <div class="col-md-6 form-control-validation">
                            <x-label for="tax_category" :text="__('labels.account.tax_category')" />
                            <x-select name="tax_category" id="tax_category"
                                :options="$modalData['taxCategories']->pluck('name','id')"
                                :selected="$data->tax_category ?? ''" :disabled="$formMode==='view'" />
                        </div>

                        {{-- Contact --}}
                        <div class="col-md-6 form-control-validation">
                            <x-label for="mobile_number" :text="__('labels.account.mobile_number')" />
                            <x-input type="text" name="mobile_number" id="mobile_number" :data="$data"
                                data-key="mobile_number" :form-mode="$formMode" :disabled="$formMode==='view'" />
                        </div>

                        <div class="col-md-6 form-control-validation">
                            <x-label for="email" :text="__('labels.account.email')" />
                            <x-input type="email" name="email" id="email" :data="$data" data-key="email"
                                :form-mode="$formMode" :disabled="$formMode==='view'" />
                        </div>

                        <div class="col-md-12 form-control-validation">
                            <x-label for="address" :text="__('labels.account.address')" />
                            <x-textarea name="address" id="address" :data="$data" data-key="address"
                                :form-mode="$formMode" :disabled="$formMode==='view'" />
                        </div>

                        {{-- Location --}}
                        <div class="col-md-6 form-control-validation">
                            <x-label for="country_id" :text="__('labels.account.country')" />
                            <x-select name="country_id" id="country_id"
                                :options="$modalData['countries']->pluck('name','id')"
                                :selected="$data->country_id ?? ''" :disabled="$formMode==='view'" />
                        </div>

                        <div class="col-md-6 form-control-validation">
                            <x-label for="state_id" :text="__('labels.account.state')" />
                            <x-select name="state_id" id="state_id" :options="$modalData['states']->pluck('name','id')"
                                :selected="$data->state_id ?? ''" :disabled="$formMode==='view'" />
                        </div>

                    </div>
                </form>
            </div>

            <div class="modal-footer mt-2">
                @if($formMode !== 'view')
                <x-button type="submit" form="accountForm" id="saveBtn" class="btn btn-primary btn-sm"
                    :icon="$formMode==='edit' ? 'icon-base ti tabler-edit icon-sm' : 'icon-base ti tabler-device-floppy icon-sm'"
                    :save-label="__('buttons.common.save')" :edit-label="__('buttons.common.update')" />
                @endif

                <x-button type="button" class="btn btn-sm btn-outline-secondary" icon="icon-base ti tabler-x icon-sm"
                    :label="__('buttons.common.close')" data-bs-dismiss="modal" />
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
    const accountForm = document.getElementById('accountForm');
    const formMode = $('#formMode').val();
    if(formMode==='view') return;

    const fv = FormValidation.formValidation(accountForm, {
        fields: {
            name: { validators: { notEmpty: { message: 'Please enter Account Name' } } },
            account_group_id: { validators: { notEmpty: { message: 'Select Account Group' } } },
            code: { validators: { notEmpty: { message: 'Code is required' } } },
        },
        plugins: {
            trigger: new FormValidation.plugins.Trigger(),
            bootstrap5: new FormValidation.plugins.Bootstrap5({ rowSelector: '.form-control-validation' }),
            autoFocus: new FormValidation.plugins.AutoFocus(),
            submitButton: new FormValidation.plugins.SubmitButton()
        }
    });

    $('#accountForm').on('submit', function(e){
        e.preventDefault();
        fv.validate().then(function(status){
            if(status!=='Valid') return;

            let formData = $(accountForm).serialize();
            let uuid = $('input[name="uuid"]').val();
            let url = formMode==='create' ? accountStoreUrl : accountUpdateUrl(uuid);
            let method = formMode==='create' ? 'POST' : 'PUT';

            $.ajax({
                url, type: method, data: formData,
                beforeSend: ()=> setLoading('#saveBtn', true, formMode==='create'?'Saving..':'Updating..'),
                success: function(res){
                    $('#accountModal').modal('hide');
                    notyf.open({ type:'success', message: res.message ?? 'Saved successfully!' });
                    if($.fn.dataTable.isDataTable('#accountTable')) $('#accountTable').DataTable().draw(false);
                },
                error: function(xhr){
                    $('.text-danger').remove();
                    if(xhr.status===422){
                        $.each(xhr.responseJSON.errors, function(k,v){
                            let input = $(`#accountForm [name="${k}"]`);
                            if(input.length) input.after(`<span class="text-danger">${v[0]}</span>`);
                        });
                    } else {
                        notyf.open({ type:'error', message: xhr.responseJSON?.message ?? 'Something went wrong!' });
                    }
                },
                complete: ()=> setLoading('#saveBtn', false, formMode==='create'?'Save':'Update')
            });
        });
    });

    // Initialize select2 for dropdowns
    $('#account_group_id,#country_id,#state_id,#tax_category,#bank_account_type').select2({ dropdownParent: $('#accountModal') });
});
</script>