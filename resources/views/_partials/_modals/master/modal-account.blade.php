@php
    $data = $modalData['data'] ?? null;
    $formMode = $modalData['form_mode'] ?? 'create'; // create | edit | view
@endphp

<!-- Modal Start -->
<x-modal 
    id="account_modal" 
    :title="$modalData['title'] ?? ''" 
    size="modal-fullscreen"
    :footer-buttons="[
        [
            'type' => 'submit',
            'form' => 'account_form',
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

 <x-form id="tax_category_form">
        {{-- <div class="row g-3"> --}}
            {{--  Hidden Inputs --}}
            <x-input type="hidden" name="uuid" id="uuid" :data="$data" value="{{ $modalData['uuid'] ?? '' }}" />
            <x-input type="hidden" name="form_mode" id="form_mode" :data="$data" value="{{ $formMode }}" />


            <div class="row">
                <div class="col-lg-6 col-12">
                    <x-form-fieldset 
                        title="{{ __('labels.account.general_info') }}"
                        fieldset-class="border rounded p-0 mb-3"
                        legend-class="float-none w-auto px-2 fw-bold fs-6 bg-primary-subtle"
                        row-class="">

                        <div class="row">
                            {{-- Account Name --}}
                            <x-form-field-wrapper class="col-lg-6 col-12"  :label="__('labels.account.name')" :required="true">
                                <x-input type="text" name="name" id="name"
                                    :placeholder="__('placeholders.tax_category.name')"
                                    :data="$data"
                                    data-key="name" :form-mode="$formMode" />
                            </x-form-field-wrapper>
                             {{-- Print Name --}}
                            <x-form-field-wrapper class="col-lg-6 col-12"  :label="__('labels.account.print_name')" :required="true">
                                <x-input type="text" name="print_name" id="print_name"
                                    :placeholder="__('placeholders.account.print_name')"
                                    :data="$data"
                                    data-key="print_name" :form-mode="$formMode" />
                            </x-form-field-wrapper>
                        </div>
                        <div class="row">
                            {{-- Account Group --}}
                               <x-form-field-wrapper class="col-lg-6 col-12"  :label="__('labels.account.group')" :required="true">
                                    <x-select id="account_group_id" name="account_group_id" :options="collect($modalData['accountGroups']->pluck('name', 'id'))" :placeHolder="__('placeholders.account.group')"
                                    :selected="$data->account_group_id ?? ''" :required="true" :disabled="$formMode === 'view'" class="" />
                                </x-form-field-wrapper> 
                                {{-- Account Balance --}}
                                <x-form-field-wrapper class="col-lg-6 col-12"  :required="true">
                                    <div class="d-flex align-items-center gap-1">
                                            <div class="col-9">
                                                <x-label for="opening_balance"  :text="__('labels.account.opening_balance')" /> <span class="small text-muted">(Rs.)</span>
                                            </div>
                                            <div class="col-3">
                                                <x-label for="balance_type"  text="Dr/Cr" />
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center gap-1">
                                            <!-- Opening Balance: 90% width -->
                                           <div class="col-9">
                                                <x-input type="number" name="opening_balance" id="opening_balance" class="balance-input"
                                                     :data="$data" :placeHolder="__('placeholders.account.opening_balance')"
                                                    data-key="opening_balance" :form-mode="$formMode" :disabled="$formMode === 'view'" />
                                            </div>

                                            <!-- Balance Type: 10% width -->
                                            <div class="col-3">
                                                <x-input type="text" name="balance_type" id="balance_type" class="balance-type text-center"
                                                    value="{{ $data->balance_type ?? 'D' }}" pattern="[DCdc]" maxlength="1"
                                                    :form-mode="$formMode" :disabled="$formMode === 'view'" title="Only D or C allowed" />
                                            </div>
                                        </div>
                                </x-form-field-wrapper> 

                        </div>
                        <div class="row">
                             <x-form-field-wrapper class="col-lg-6 col-12"  :label="__('labels.account.address_one')">
                                <x-input type="text" name="address_one" id="address_one"
                                    :placeholder="__('placeholders.account.address_one')"
                                    :data="$data"
                                    data-key="address_one" :form-mode="$formMode" />
                            </x-form-field-wrapper>
                             <x-form-field-wrapper class="col-lg-6 col-12"  :label="__('labels.account.address_two')">
                                <x-input type="text" name="address_two" id="address_two"
                                    :placeholder="__('placeholders.account.address_two')"
                                    :data="$data"
                                    data-key="address_two" :form-mode="$formMode" />
                            </x-form-field-wrapper>
                        </div>
                        <div class="row">
                            <x-form-field-wrapper class="col-lg-3 col-12"  :label="__('labels.account.country')">
                                 <x-select id="country" name="country" :options="$modalData['countries']->pluck('name', 'id')" :placeHolder="__('placeholders.account.country')"
                                :selected="$data->country_id ?? 1"  :disabled="$formMode === 'view'"
                                class="" />
                            </x-form-field-wrapper>

                             <x-form-field-wrapper class="col-lg-5 col-12"  :label="__('labels.account.state')">
                                 <x-select id="state" name="state" :options="$modalData['states']->pluck('name', 'id')" :placeHolder="__('placeholders.account.state')"
                                :selected="$data->state_id  ?? 13"  :disabled="$formMode === 'view'"
                                class="" />
                            </x-form-field-wrapper>

                            <x-form-field-wrapper class="col-lg-4 col-sm-6 col-md-6"  :label="__('labels.account.city')">
                                <x-input type="text" name="city" id="city"
                                    :placeholder="__('placeholders.account.city')"
                                    :data="$data"
                                    data-key="city" :form-mode="$formMode" />
                            </x-form-field-wrapper>
                        </div>
                    </x-form-fieldset>
                </div>
                <div class="col-lg-6 col-md-6 col-sm-12">
                </div>
            </div>
    </x-form>

</x-modal>

{{-- <x-form-field-wrapper class="col-lg-6 col-sm-6 col-md-6"  :label="__('labels.tax_category.type')" :required="true">
                    @php
                    $taxTypes = config('constants.tax_category_types');
                    @endphp
                    <x-select id="tax_category_type" name="type" :options="$taxTypes" :placeHolder="__('placeholders.tax_category.type')"
                        :selected="$data->type ?? ''" :required="true" :disabled="$formMode === 'view'"
                        class="" />
                </x-form-field-wrapper> --}}



                {{-- =====================8=8=8=8=8==8=8==8 --}}

                <div class="modal fade" id="accountModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-fullscreen">
        <div class="modal-content">
            <div class="modal-header bg-secondary-subtle border-1">
                <h5 class="text-primary-emphasis fw-bold font-monospace">
                    {{ $modalData['title'] ?? '' }}
                </h5>
            </div>

            <div class="modal-body border-1 bg-light-subtle">
                <form id="accountForm">
                    <input type="hidden" name="uuid" value="{{ $modalData['uuid'] ?? '' }}">
                    <input type="hidden" id="formMode" value="{{ $formMode }}">

                    <div class="row">
                        <div class="col-lg-6 col-md-6 col-sm-12">
                            <fieldset class="border rounded p-3 bg-white">
                                <legend class="float-none w-auto px-2 fw-bold fs-6 bg-primary-subtle">
                                    {{ __('labels.account.general_info') }}
                                </legend>
                                <div class="row">
                                    {{-- Account Name --}}
                                    <div class="col-lg-6 col-md-12 col-sm-12 form-control-validation">
                                        <x-label for="name" :required="true" :text="__('labels.account.name')" />
                                        <x-input type="text" name="name" id="name" placeholder="Enter Account Name"
                                            :data="$data" data-key="name" :form-mode="$formMode" :disabled="$formMode === 'view'" />
                                    </div>
        
                                    {{-- Print Name --}}
                                    <div class="col-lg-6 col-md-12 col-sm-12 form-control-validation">
                                        <x-label for="print_name" :required="true" :text="__('labels.account.print_name')" />
                                        <x-input type="text" name="print_name" id="printName" placeholder="Enter Print Name"
                                            :data="$data" data-key="print_name" :form-mode="$formMode" :disabled="$formMode === 'view'" />
                                    </div>
                                </div>
                                <div class="row">
                                    {{-- Account Group --}}
                                    <div class="col-lg-6 col-md-8 col-sm-12 form-control-validation">
                                        <x-label for="account_group_id" :required="true"  :text="__('labels.account.group')" />
                                        <x-select name="account_group_id" id="accountGroup" :options="$modalData['accountGroups']->pluck('name', 'id')"
                                            :selected="$data->account_group_id ?? ''" :disabled="$formMode === 'view'" />
                                    </div>

                                    {{-- Account Balance --}}
                                    <div class="col-lg-6 form-control-validation">
                                        <div class="d-flex align-items-center gap-1">
                                            <div style="flex: 0 0 80%;">
                                                <x-label for="opening_balance"  :text="__('labels.account.opening_balance')" /> <span class="small text-muted">(Rs.)</span>
                                            </div>
                                            <div style="flex: 0 0 20%;">
                                                <x-label for="balance_type"  text="Dr/Cr" />
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center gap-1">
                                            <!-- Opening Balance: 90% width -->
                                            <div style="flex: 0 0 80%;">
                                                <x-input type="number" name="opening_balance" id="openingBalance" class="balance-input"
                                                    placeholder="Enter Op. Bal." :data="$data"
                                                    data-key="opening_balance" :form-mode="$formMode" :disabled="$formMode === 'view'" />
                                            </div>

                                            <!-- Balance Type: 10% width -->
                                            <div style="flex: 0 0 20%;">
                                                <x-input type="text" name="balance_type" id="balanceType" class="balance-type text-center"
                                                    value="{{ $data->balance_type ?? 'D' }}" pattern="[DCdc]" maxlength="1"
                                                    :form-mode="$formMode" :disabled="$formMode === 'view'" title="Only D or C allowed" />
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-lg-6 form-control-validation">
                                        <x-label for="address_one"  :text="__('labels.account.address_one')" />
                                            <x-input type="text" name="address_one" id="addressOne" placeholder="Enter Address Line 1"
                                            :data="$data" data-key="name" :form-mode="$formMode" :disabled="$formMode === 'view'" />
                                    </div>
                                    <div class="col-lg-6 form-control-validation">
                                        <x-label for="address_two"  :text="__('labels.account.address_two')" />
                                            <x-input type="text" name="address_two" id="addressTwo" placeholder="Enter Address Line 2"
                                            :data="$data" data-key="name" :form-mode="$formMode" :disabled="$formMode === 'view'" />
                                    </div>
                                    <div class="col-lg-3 form-control-validation">
                                        <x-label for="country"  :text="__('labels.account.country')" />
                                        <x-select name="country" id="country" :options="$modalData['countries']->pluck('name', 'id')"
                                            :selected="$data->country_id ?? ''" :disabled="$formMode === 'view'" />
                                    </div>
                                    <div class="col-lg-5 form-control-validation">
                                        <x-label for="state"  :text="__('labels.account.state')" />
                                        <x-select name="state" id="state" :options="$modalData['states']->pluck('name', 'id')"
                                            :selected="$data->state_id ?? ''" :disabled="$formMode === 'view'" />
                                    </div>
                                    <div class="col-lg-4 form-control-validation">
                                        <x-label for="city"  :text="__('labels.account.city')" />
                                        <x-input type="text" name="city" id="city" placeholder="Enter City"
                                        :data="$data" data-key="city" :form-mode="$formMode" :disabled="$formMode === 'view'" />
                                    </div>
                                    <div class="col-lg-4 form-control-validation">
                                        <x-label for="type_of_dealer"  :text="__('labels.account.type_of_dealer')" />
                                        @php
                                            $typeOfDealer = config('constants.type_of_dealer');
                                        @endphp
                                        <x-select name="type_of_dealer" id="typeOfDealer" :options="$typeOfDealer"
                                            :selected="$data->type_of_dealer ?? ''" :disabled="$formMode === 'view'" />
                                    </div>
                                    <div class="col-lg-4 form-control-validation">
                                        <x-label for="type_of_dealer"  :text="__('labels.account.filing_frequency')" />
                                        @php
                                            $typeOfDealer = config('constants.filing_frequencies');
                                        @endphp
                                        <x-select name="filing_frequency" id="filingFrequency" :options="$typeOfDealer"
                                            :selected="$data->filing_frequency ?? ''" :disabled="$formMode === 'view'" />
                                    </div>
                                    <div class="col-lg-4 form-control-validation">
                                        <x-label for="gst_number"  :text="__('labels.account.gst_number')" />
                                        <div class="d-flex align-items-center gap-2">
                                            <div style="flex: 0 0 100%;">
                                                <x-input type="text" name="gst_number" id="gstNumber" placeholder="Enter GST Number"
                                                :data="$data" data-key="gst_number" :form-mode="$formMode" :disabled="$formMode === 'view'" />
                                            </div>


                                            {{-- <div style="flex: 0 0 30%;">
                                                    <x-button type="button" class="btn btn-sm btn-secondary" title="Validate GSTIN online"
                                                        :label="__('buttons.account.validate_online_gst')" data-bs-dismiss="modal">
                                                        <x-slot:icon>
                                                            @include('icons.check')
                                                        </x-slot:icon>
                                                    </x-button>
                                            </div> --}}
                                        </div>
                                        
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-4 col-md-6 col-md-12 form-control-validation">
                                        <x-label for="mobile_number"  :text="__('labels.account.mobile_number')" />
                                        <x-input type="text" name="mobile_number" id="mobileNumber" placeholder="Enter Mobile Number"
                                        :data="$data" data-key="mobile_number" :form-mode="$formMode" :disabled="$formMode === 'view'" />
                                    </div>
                                    <div class="col-lg-4 col-md-6 col-md-12 form-control-validation">
                                        <x-label for="pan_number"  :text="__('labels.account.pan_number')" />
                                        <x-input type="text" name="pan_number" id="panNumber" placeholder="Enter IT PAN"
                                        :data="$data" data-key="pan_number" :form-mode="$formMode" :disabled="$formMode === 'view'" />
                                    </div>

                                    <div class="col-lg-4 col-md-6 col-md-12 form-control-validation">
                                        <x-label for="tin_number"  :text="__('labels.account.tin_number')" />
                                        <x-input type="text" name="tin_number" id="tinNumber" placeholder="Enter TIN"
                                        :data="$data" data-key="tin_number" :form-mode="$formMode" :disabled="$formMode === 'view'" />
                                    </div>
                                    <div class="col-lg-4 col-md-6 col-md-12 form-control-validation">
                                        <x-label for="whatsapp_number"  :text="__('labels.account.whatsapp_number')" /> 
                                        <x-input type="text" name="whatsapp_number" id="whatsappNumber" placeholder="Use country code, e.g., 91 for India"
                                        :data="$data" data-key="whatsapp_number" :form-mode="$formMode" :disabled="$formMode === 'view'" />
                                    </div>
                                    <div class="col-lg-8 col-md-6 col-md-12 form-control-validation">
                                        <x-label for="email"  :text="__('labels.account.email')" />
                                        <x-input type="email" name="email" id="email" placeholder="Enter Email Id"
                                        :data="$data" data-key="email" :form-mode="$formMode" :disabled="$formMode === 'view'" />
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-lg-4 col-md-6 col-md-12 form-control-validation">
                                        <x-label for="station"  :text="__('labels.account.station')" />
                                        <x-input type="text" name="station" id="station" placeholder="Enter Station"
                                        :data="$data" data-key="station" :form-mode="$formMode" :disabled="$formMode === 'view'" />
                                    </div>
                                    <div class="col-lg-4 col-md-6 col-md-12 form-control-validation">
                                        <x-label for="pin_code"  :text="__('labels.account.pin_code')" />
                                        <x-input type="number" name="pin_code" id="pin_code" placeholder="Enter PIN Code"
                                        :data="$data" data-key="pin_code" :form-mode="$formMode" :disabled="$formMode === 'view'" />
                                    </div>
                                    <div class="col-lg-4 col-md-6 col-md-12 form-control-validation">
                                        <x-label for="distance"  :text="__('labels.account.distance')" />
                                        <x-input type="number" name="distance" id="distance" placeholder="Enter Distance (in Km)"
                                        :data="$data" data-key="distance" :form-mode="$formMode" :disabled="$formMode === 'view'" />
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-4 col-md-6 col-md-12 form-control-validation">
                                        <x-label for="transport"  :text="__('labels.account.transport')" />
                                        <x-input type="text" name="transport" id="transport" placeholder="Enter Transport"
                                        :data="$data" data-key="transport" :form-mode="$formMode" :disabled="$formMode === 'view'" />
                                    </div>
                                    <div class="col-lg-4 col-md-6 col-md-12 form-control-validation">
                                        <x-label for="contact_person"  :text="__('labels.account.contact_person')" />
                                        <x-input type="text" name="contact_person" id="contact_person" placeholder="Enter Contact Person"
                                        :data="$data" data-key="contact_person" :form-mode="$formMode" :disabled="$formMode === 'view'" />
                                    </div>
                                    <div class="col-lg-4 col-md-6 col-md-12 form-control-validation">
                                        <x-label for="transport_mode"  :text="__('labels.account.transport_mode')" />
                                        @php
                                            $transportMode = config('constants.transport_modes');
                                        @endphp
                                        <x-select name="type_of_dealer" id="transportMode" :options="$transportMode"
                                            :selected="$data->transport_mode ?? ''" :disabled="$formMode === 'view'" />
                                    </div>
                                </div>
                            </fieldset>
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-12">
                            <fieldset class="border rounded p-3 bg-white">
                                <legend class="float-none w-auto px-2 fw-bold fs-6 bg-primary-subtle">
                                    {{ __('labels.account.bank_info') }}
                                </legend>

                                <div class="row">
                                    <div class="col-lg-6 col-md-12 col-md-12 form-control-validation">
                                        <x-label for="bank_beneficiary_name"  :text="__('labels.account.bank_beneficiary_name')" />
                                        <x-input type="text" name="bank_beneficiary_name" id="bankBeneficiaryName" placeholder="Enter Bank Beneficiary Name"
                                        :data="$data" data-key="bank_beneficiary_name" :form-mode="$formMode" :disabled="$formMode === 'view'" />
                                    </div>
                                    <div class="col-lg-6 col-md-12 col-md-12 form-control-validation">
                                        <x-label for="bank_name"  :text="__('labels.account.bank_name')" />
                                        <x-input type="text" name="bank_name" id="bankName" placeholder="Enter Bank Name"
                                        :data="$data" data-key="bank_name" :form-mode="$formMode" :disabled="$formMode === 'view'" />
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-md-12 form-control-validation">
                                        <x-label for="bank_branch_name"  :text="__('labels.account.bank_branch_name')" />
                                        <x-input type="text" name="bank_branch_name" id="bankBranchName" placeholder="Enter Bank Branch Name"
                                        :data="$data" data-key="bank_branch_name" :form-mode="$formMode" :disabled="$formMode === 'view'" />
                                    </div>
                                     
                                    <div class="col-lg-4 col-md-4 col-md-12 form-control-validation">
                                        <x-label for="bank_account_number"  :text="__('labels.account.bank_account_number')" />
                                        <x-input type="text" name="bank_account_number" id="bankAccountNumber" placeholder="Enter Bank A/C Number"
                                        :data="$data" data-key="bank_account_number" :form-mode="$formMode" :disabled="$formMode === 'view'" />
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-md-12 form-control-validation">
                                        <x-label for="bank_ifsc"  :text="__('labels.account.bank_ifsc')" />
                                        <x-input type="text" name="bank_ifsc" id="bankIfsc" placeholder="Enter Bank A/C Number"
                                        :data="$data" data-key="bank_ifsc" :form-mode="$formMode" :disabled="$formMode === 'view'" />
                                    </div>
                                   
                                </div>
                            </fieldset>
                            <fieldset class="border rounded p-3 bg-white mt-2">
                                 <legend class="float-none w-auto px-2 fw-bold fs-6 bg-primary-subtle">
                                    {{ __('labels.account.voucher_info') }}
                                </legend>
                                <div class="row">
                                    <div class="col-lg-3 col-md-4 col-md-12 form-control-validation">
                                        <x-label for="is_billwise"  :text="__('labels.account.is_billwise')" />
                                        <select name="is_billwise" class="form-select select2" id="isBillWise">
                                            <option value="yes">Yes</option>
                                            <option value="no">No</option>
                                        </select>
                                    </div>
    
                                    <div class="col-lg-4 col-md-4 col-md-12 form-control-validation">
                                        <x-label for="default_sale_type"  :text="__('labels.account.default_sale_type')" />
                                        <select name="default_sale_type" class="form-select select2" id="defaultSaleType">
                                            <option value="yes">Yes</option>
                                            <option value="no">No</option>
                                        </select>
                                    </div>
                                    <div class="col-lg-5 col-md-4 col-md-12 form-control-validation">
                                        <x-label for="default_purchase_type"  :text="__('labels.account.default_purchase_type')" />
                                        <select name="default_purchase_type" class="form-select select2" id="defaultPurchaseType">
                                            <option value="yes">Yes</option>
                                            <option value="no">No</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-lg-5 col-md-4 col-md-12 form-control-validation">
                                        <x-label for="credit_days_for_purchase"  :text="__('labels.account.credit_days_for_purchase')" />
                                        <x-input type="text" name="credit_days_for_purchase" id="contact_person" placeholder="Enter Credit Days"
                                        :data="$data" data-key="credit_days_for_purchase" :form-mode="$formMode" :disabled="$formMode === 'view'" />
                                        </select>
                                    </div>
                                </div>

                            </fieldset>
                        </div>
                    </div>
                </form>
            </div>

            <div class="modal-footer bg-secondary-subtle p-3">
                @if ($formMode !== 'view')
                    <x-button type="submit" form="accountForm" id="saveBtn" class="btn btn-primary btn-sm"
                        :icon="$formMode === 'edit'
                            ? 'icon-base ti tabler-edit icon-sm'
                            : 'icon-base ti tabler-device-floppy icon-sm'" :save-label="__('buttons.common.save')" :edit-label="__('buttons.common.update')" />
                @endif

                <x-button type="button" class="btn btn-sm btn-danger"
                    icon="icon-base ti tabler-x icon-sm" :label="__('buttons.common.close')" data-bs-dismiss="modal" />
            </div>
        </div>
    </div>
</div>

{{-- =8=8=8==8=8=8==8==8==8=8=8==8=88= --}}

<script>
    $(document).ready(function() {
        const accountForm = document.getElementById('account_form');
        const formMode = $('#form_mode').val();
        if (formMode === 'view') return;

        // // Form Validation
        // const fv = FormValidation.formValidation(accountForm, {
        //     fields: {
        //         name: {
        //             validators: {
        //                 notEmpty: {
        //                     message: 'Please enter Account Name'
        //                 }
        //             }
        //         },
        //         account_group_id: {
        //             validators: {
        //                 notEmpty: {
        //                     message: 'Select Account Group'
        //                 }
        //             }
        //         },
        //         code: {
        //             validators: {
        //                 notEmpty: {
        //                     message: 'Code is required'
        //                 }
        //             }
        //         },
        //     },
        //     plugins: {
        //         trigger: new FormValidation.plugins.Trigger(),
        //         bootstrap5: new FormValidation.plugins.Bootstrap5({
        //             rowSelector: '.form-control-validation'
        //         }),
        //         autoFocus: new FormValidation.plugins.AutoFocus(),
        //         submitButton: new FormValidation.plugins.SubmitButton()
        //     }
        // });

        $('#account_form').on('submit', function(e) {
            e.preventDefault();
            fv.validate().then(function(status) {
                if (status !== 'Valid') return;

                let formData = $(accountForm).serialize();
                let uuid = $('input[name="uuid"]').val();
                let url = formMode === 'create' ? accountStoreUrl : accountUpdateUrl(uuid);
                let method = formMode === 'create' ? 'POST' : 'PUT';

                $.ajax({
                    url,
                    type: method,
                    data: formData,
                    beforeSend: () => setLoading('#save_btn', true, formMode ===
                        'create' ? 'Saving..' : 'Updating..'),
                    success: function(res) {
                        $('#accountModal').modal('hide');
                        notyf.open({
                            type: 'success',
                            message: res.message ?? 'Saved successfully!'
                        });
                        if ($.fn.dataTable.isDataTable('#account_table')) $(
                            '#account_table').DataTable().draw(false);
                    },
                    error: function(xhr) {
                        $('.text-danger').remove();
                        if (xhr.status === 422) {
                            $.each(xhr.responseJSON.errors, function(k, v) {
                                let input = $(`#account_form [name="${k}"]`);
                                if (input.length) input.after(
                                    `<span class="text-danger">${v[0]}</span>`
                                    );
                            });
                        } else {
                            notyf.open({
                                type: 'error',
                                message: xhr.responseJSON?.message ??
                                    'Something went wrong!'
                            });
                        }
                    },
                    complete: () => setLoading('#save_btn', false, formMode ===
                        'create' ? 'Save' : 'Update')
                });
            });
        });

        $(document).on('input', '.balance-input', function() {
            let value = $(this).val();

            // Remove negative sign
            if (value < 0) {
                $(this).val(Math.abs(value));
            }
        });

      $(document).on('input', '.balance-type', function() {
            let value = $(this).val().toUpperCase(); // convert to uppercase
            if (value !== 'D' && value !== 'C') {
                value = '';
                 notyf.open({
                    type: 'warning',
                    message: 'only D or C allowed!'
                });
            }
            $(this).val(value);
        });


        // Initialize select2 for dropdowns
        $('#account_group_id').select2({
            dropdownParent: $('#account_modal')
        });

        $('#account_group_id').on("select2:open", function() {
            let searchInput = $(this).data("select2").$dropdown.find(".select2-search__field");

            searchInput.on("keydown", function(event) {
                if (event.which === 13) {
                    $('#account_group_id').select2("close");
                    if (typeof moveFocusToNextField === 'function') {
                        moveFocusToNextField($('#account_group_id'));
                    }
                }
            });
        });
        $('#state').select2({
            dropdownParent: $('#account_modal')
        });

        $('#state').on("select2:open", function() {
            let searchInput = $(this).data("select2").$dropdown.find(".select2-search__field");

            searchInput.on("keydown", function(event) {
                if (event.which === 13) {
                    $('#state').select2("close");
                    if (typeof moveFocusToNextField === 'function') {
                        moveFocusToNextField($('#state'));
                    }
                }
            });
        });
        $('#country').select2({
            dropdownParent: $('#account_modal')
        });

        $('#country').on("select2:open", function() {
            let searchInput = $(this).data("select2").$dropdown.find(".select2-search__field");

            searchInput.on("keydown", function(event) {
                if (event.which === 13) {
                    $('#country').select2("close");
                    if (typeof moveFocusToNextField === 'function') {
                        moveFocusToNextField($('#country'));
                    }
                }
            });
        });

         $('#type_of_dealer').select2({
            dropdownParent: $('#account_modal')
        });

        $('#type_of_dealer').on("select2:open", function() {
            let searchInput = $(this).data("select2").$dropdown.find(".select2-search__field");

            searchInput.on("keydown", function(event) {
                if (event.which === 13) {
                    $('#type_of_dealer').select2("close");
                    if (typeof moveFocusToNextField === 'function') {
                        moveFocusToNextField($('#type_of_dealer'));
                    }
                }
            });
        });

         $('#filing_frequency').select2({
            dropdownParent: $('#accountModal')
        });

        $('#filing_frequency').on("select2:open", function() {
            let searchInput = $(this).data("select2").$dropdown.find(".select2-search__field");

            searchInput.on("keydown", function(event) {
                if (event.which === 13) {
                    $('#filing_frequency').select2("close");
                    if (typeof moveFocusToNextField === 'function') {
                        moveFocusToNextField($('#filing_frequency'));
                    }
                }
            });
        });

         $('#transport_mode').select2({
            dropdownParent: $('#account_modal')
        });

        $('#transport_mode').on("select2:open", function() {
            let searchInput = $(this).data("select2").$dropdown.find(".select2-search__field");

            searchInput.on("keydown", function(event) {
                if (event.which === 13) {
                    $('#transport_mode').select2("close");
                    if (typeof moveFocusToNextField === 'function') {
                        moveFocusToNextField($('#transport_mode'));
                    }
                }
            });
        });
         $('#is_bill_wise').select2({
            dropdownParent: $('#account_modal')
        });

        $('#is_bill_wise').on("select2:open", function() {
            let searchInput = $(this).data("select2").$dropdown.find(".select2-search__field");

            searchInput.on("keydown", function(event) {
                if (event.which === 13) {
                    $('#is_bill_wise').select2("close");
                    if (typeof moveFocusToNextField === 'function') {
                        moveFocusToNextField($('#is_bill_wise'));
                    }
                }
            });
        });

    });
</script>
