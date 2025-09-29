@php
    $data = $modalData['data'] ?? null;
    $accountGroupsFV = isset($modalData['accountGroupsFV']) && !empty($modalData['accountGroupsFV']) ? $modalData['accountGroupsFV']->toArray() : null;    
    $formMode = $modalData['form_mode'] ?? 'create'; // create | edit | view
    $accountGroupId = !empty($data) ? $data->account_group_id : null;
    $sectionValues = [];

    $sections = [
        'tax_type_section',
        'gst_type_section',
        'tax_category_id_section',
        'hsn_sac_code_section',
        'itc_eligibility_section',
        'rcm_nature_section',
        'voucher_info',
        'country_id_section',
        'state_id_section',
        'city_section',
        'type_of_dealer_section',
        'filing_frequency_section',
        'gst_number_section',
        'bank_beneficiary_name_section',
    ];
    
  
    if (!empty($accountGroupsFV) && $accountGroupId && in_array($formMode, ['edit', 'view'])) {

        foreach ($sections as $section) {
            $$section = false;
        }
        $fv = $accountGroupsFV[$accountGroupId] ?? null;
          
        foreach ($sections as $section) {
            $$section = false;
        }

        // Define which sections should be true for each case
        $map = [
            'f_v_1' => ['tax_type_section', 'gst_number_section'],
            'f_v_2' => [
                'country_id_section', 'state_id_section', 'city_section',
                'type_of_dealer_section', 'filing_frequency_section',
                'voucher_info', 'gst_number_section', 'bank_beneficiary_name_section'
            ],
            'f_v_3' => [
                'gst_type_section', 'tax_category_id_section',
                'hsn_sac_code_section', 'itc_eligibility_section', 'rcm_nature_section'
            ],
            'default' => [
                'country_id_section', 'state_id_section', 'city_section',
                'type_of_dealer_section', 'filing_frequency_section', 'gst_number_section'
            ]
        ];

        $selectedSections = $map[$fv] ?? $map['default'];

        foreach ($selectedSections as $section) {
            $$section = true;
        }

        
        foreach ($sections as $section) {
            $sectionValues[$section] = $$section;
        }
    }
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
    ]">

    <x-form id="account_form">
        {{--  Hidden Inputs --}}
        <x-input type="hidden" name="uuid" id="uuid" :data="$data" value="{{ $modalData['uuid'] ?? '' }}" />
        <x-input type="hidden" name="form_mode" id="form_mode" :data="$data" value="{{ $formMode }}" />

        <div class="row">
            {{-- Left Side Start --}}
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
                                :placeholder="__('placeholders.account.name')"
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
                        <x-form-field-wrapper class="col-lg-4 col-12"  :label="__('labels.account.account_group_id')" :required="true">
                            <x-select id="account_group_id" name="account_group_id" :options="collect($modalData['accountGroups']->pluck('name', 'id'))" :placeHolder="__('placeholders.account.group')"
                            :selected="$data->account_group_id ?? ''" :required="true" :disabled="$formMode === 'view'" class="" />
                        </x-form-field-wrapper> 

                        <x-form-field-wrapper class="col-lg-3 col-12"  :label="__('labels.account.party_type')" id="party_type_section">
                            @php
                                $partyType = config('constants.party_type');
                            @endphp
                            <x-select id="party_type" name="party_type" :options="$partyType" :placeHolder="__('placeholders.account.party_type')"
                                :selected="$data->party_type ?? 'account'"  :disabled="$formMode === 'view'" 
                                class="" />
                        </x-form-field-wrapper>

                        {{-- Account Balance --}}
                        <x-form-field-wrapper class="col-lg-5 col-12"  :required="true">
                            <div class="d-flex align-items-center gap-1">
                                    <div class="col-9">
                                        <x-label for="opening_balance"  :text="__('labels.account.opening_balance')" /> <span class="small text-muted">(Rs.)</span>
                                    </div>
                                    <div class="col-3">
                                        <x-label for="opening_type"  text="Dr/Cr" />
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
                                             pattern="[DCdc]" maxlength="1" value="{{ $data?->currentYearBalance?->opening_type ?? 'D' }}"
                                             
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
                </x-form-fieldset>
                <x-form-fieldset 
                    title="{{ __('labels.account.gst_info') }}"
                    fieldset-class="border rounded p-0 mb-3"
                    legend-class="float-none w-auto px-2 fw-bold fs-6 bg-primary-subtle"
                    row-class="">
                    <div class="row">
                        <x-form-field-wrapper class="col-lg-4 col-12"  :label="__('labels.account.tax_type')" id="tax_type_section">
                            @php
                                $gstType = config('constants.tax_type');
                            @endphp
                            <x-select id="tax_type" name="tax_type" :options="$gstType" :placeHolder="__('placeholders.account.tax_type')"
                                :selected="$data?->taxDetail->tax_type ?? ''"  :disabled="$formMode === 'view'" 
                                class="" />
                        </x-form-field-wrapper>
                    </div>
                    <div class="row">
                        <x-form-field-wrapper class="col-lg-3 col-12"  :label="__('labels.account.country_id')" id="country_id_section">
                                <x-select id="country_id" name="country_id" :options="$modalData['countries']->pluck('name', 'id')" :placeHolder="__('placeholders.account.country_id')"
                            :selected="$data->country_id ?? 1"  :disabled="$formMode === 'view'"
                            class="" />
                        </x-form-field-wrapper>

                            <x-form-field-wrapper class="col-lg-5 col-12"  :label="__('labels.account.state_id')" id="state_id_section">
                                <x-select id="state_id" name="state_id" :options="$modalData['states']->pluck('name', 'id')" :placeHolder="__('placeholders.account.state_id')"
                            :selected="$data->state_id  ?? session('company_state_id')"  :disabled="$formMode === 'view'"
                            class="" />
                        </x-form-field-wrapper>

                        <x-form-field-wrapper class="col-lg-4 col-12"  :label="__('labels.account.city')" id="city_section">
                            <x-input type="text" name="city" id="city"
                                :placeholder="__('placeholders.account.city')"
                                :data="$data"
                                data-key="city" :form-mode="$formMode" />
                        </x-form-field-wrapper>
                    </div>
                    <div class="row">
                        {{-- Dealer Type --}}
                        <x-form-field-wrapper class="col-lg-3 col-12"  :label="__('labels.account.type_of_dealer')" id="type_of_dealer_section">
                            @php
                                $typeOfDealer = config('constants.type_of_dealer');
                            @endphp
                            <x-select id="type_of_dealer" name="type_of_dealer" :options="$typeOfDealer" :placeHolder="__('placeholders.account.type_of_dealer')"
                            :selected="$data?->taxDetail->type_of_dealer ?? '' "  :disabled="$formMode === 'view'"
                            class="" />
                        </x-form-field-wrapper>

                        {{-- Filing Frequency --}}
                        <x-form-field-wrapper class="col-lg-3 col-12"  :label="__('labels.account.filing_frequency')" id="filing_frequency_section">
                            @php
                                $filingFrequency = config('constants.filing_frequency');
                            @endphp
                            <x-select id="filing_frequency" name="filing_frequency" :options="$filingFrequency" :placeHolder="__('placeholders.account.filing_frequency')"
                            :selected="$data->filing_frequency ?? 'not_known' "  :disabled="$formMode === 'view'"
                            class="" />
                        </x-form-field-wrapper>

                        {{-- GST Number --}}
                        <x-form-field-wrapper class="col-lg-6 col-12" :label="__('labels.account.gst_number')" id="gst_number_section">
                            <div class="row">
                                <div class="col-9">
                                    <x-input type="text" name="gst_number" id="gst_number"
                                        :placeholder="__('placeholders.account.gst_number')"
                                        :data="$data?->taxDetail"
                                        data-key="gst_number"
                                        :form-mode="$formMode" />
                                </div>
                                <div class="col-3 mx-auto">
                                    {{-- <x-button type="button" class="btn btn-sm btn-secondary" 
                                        title="Validate GSTIN online"
                                        :label="__('buttons.account.validate_online_gst')" 
                                        data-bs-dismiss="modal">
                                        <x-slot:icon>
                                            @include('icons.check')
                                        </x-slot:icon>
                                    </x-button> --}}
                                </div>
                            </div>
                        </x-form-field-wrapper>
                    </div> 
                    <div class="row">
                        <x-form-field-wrapper class="col-lg-4 col-12"  :label="__('labels.account.gst_type')" id="gst_type_section">
                            @php
                                $gstType = config('constants.gst_type');
                            @endphp
                            <x-select id="gst_type" name="gst_type" :options="$gstType" :placeHolder="__('placeholders.account.gst_type')"
                                :selected="$data?->taxDetail->gst_type ?? 'gst_not_applicable'"  :disabled="$formMode === 'view'" 
                                class="" />
                        </x-form-field-wrapper>
                    </div>
                    <div class="row">
                        <x-form-field-wrapper class="col-lg-3 col-12"  :label="__('labels.account.tax_category_id')" id="tax_category_id_section">
                                <x-select id="tax_category_id" name="tax_category_id" :options="$modalData['taxCategories']->pluck('name', 'id')" 
                            :selected="$data?->taxDetail->tax_category_id ?? ''"  :disabled="$formMode === 'view'" :placeHolder="__('placeholders.account.tax_category')"
                            class="" />
                        </x-form-field-wrapper>
                        <x-form-field-wrapper class="col-lg-3 col-12"  :label="__('labels.account.hsn_sac_code')" id="hsn_sac_code_section">
                            <x-input type="text" name="hsn_sac_code" id="hsn_sac_code"
                            :placeholder="__('placeholders.account.hsn_sac_code')"
                            :data="$data?->taxDetail"
                            data-key="hsn_sac_code" :form-mode="$formMode" />
                        </x-form-field-wrapper>

                        <x-form-field-wrapper class="col-lg-3 col-12"  :label="__('labels.account.itc_eligibility')" id="itc_eligibility_section">
                            @php
                                $itcEligibility = config('constants.itc_eligibility');
                            @endphp
                            <x-select id="itc_eligibility" name="itc_eligibility" :options="$itcEligibility" :placeHolder="__('placeholders.account.itc_eligibility')"
                                :selected="$data?->taxDetail->itc_eligibility ?? ''"  :disabled="$formMode === 'view'" 
                                class="" />
                        </x-form-field-wrapper>

                        <x-form-field-wrapper class="col-lg-3 col-12"  :label="__('labels.account.rcm_nature')" id="rcm_nature_section">
                            @php
                                $rcmNature = config('constants.rcm_nature');
                            @endphp
                            <x-select id="rcm_nature" name="rcm_nature" :options="$rcmNature" :placeHolder="__('placeholders.account.rcm_nature')"
                                :selected="$data?->taxDetail->rcm_nature ?? ''"  :disabled="$formMode === 'view'" 
                                class="" />
                        </x-form-field-wrapper>
                    </div> 
                </x-form-fieldset>
                {{-- <x-form-fieldset 
                    title="{{ __('labels.account.gst_info') }}"
                    fieldset-class="border rounded p-0 mb-3"
                    legend-class="float-none w-auto px-2 fw-bold fs-6 bg-primary-subtle"
                    row-class="">

                    <div class="row">
                        <x-form-field-wrapper class="col-lg-3 col-12"  :label="__('labels.account.tax_category_id')">
                                <x-select id="tax_category_id" name="tax_category_id" :options="$modalData['taxCategories']->pluck('name', 'id')" 
                            :selected="$data?->taxDetail->tax_category_id ?? ''"  :disabled="$formMode === 'view'" :placeHolder="__('placeholders.account.tax_category')"
                            class="" />
                        </x-form-field-wrapper>
                        <x-form-field-wrapper class="col-lg-3 col-12"  :label="__('labels.account.hsn_sac_code')">
                            <x-input type="text" name="hsn_sac_code" id="hsn_sac_code"
                            :placeholder="__('placeholders.account.hsn_sac_code')"
                            :data="$data?->taxDetail"
                            data-key="hsn_sac_code" :form-mode="$formMode" />
                        </x-form-field-wrapper>

                        <x-form-field-wrapper class="col-lg-3 col-12"  :label="__('labels.account.itc_eligibility')">
                            @php
                                $itcEligibility = config('constants.itc_eligibility');
                            @endphp
                            <x-select id="itc_eligibility" name="itc_eligibility" :options="$itcEligibility" :placeHolder="__('placeholders.account.itc_eligibility')"
                                :selected="$data?->taxDetail->itc_eligibility ?? ''"  :disabled="$formMode === 'view'" 
                                class="" />
                        </x-form-field-wrapper>

                        <x-form-field-wrapper class="col-lg-3 col-12"  :label="__('labels.account.rcm_nature')">
                            @php
                                $rcmNature = config('constants.rcm_nature');
                            @endphp
                            <x-select id="rcm_nature" name="rcm_nature" :options="$rcmNature" :placeHolder="__('placeholders.account.rcm_nature')"
                                :selected="$data?->taxDetail->rcm_nature ?? ''"  :disabled="$formMode === 'view'" 
                                class="" />
                        </x-form-field-wrapper>
                    </div>
                  
                </x-form-fieldset> --}}
                <x-form-fieldset 
                    title="{{ __('labels.account.communication') }}"
                    fieldset-class="border rounded p-0 mb-3"
                    legend-class="float-none w-auto px-2 fw-bold fs-6 bg-primary-subtle"
                    row-class="">

                    <div class="row">
                        {{-- Mobile Number --}}
                        <x-form-field-wrapper class="col-lg-4 col-12"  :label="__('labels.account.mobile_number')">
                            <x-input type="number" name="mobile_number" id="mobile_number"
                                :placeholder="__('placeholders.account.mobile_number')"
                                :data="$data"
                                data-key="mobile_number" :form-mode="$formMode" />
                        </x-form-field-wrapper>

                        {{--PAN  Number --}}
                        <x-form-field-wrapper class="col-lg-4 col-12"  :label="__('labels.account.pan')">
                            <x-input type="text" name="pan" id="pan"
                                :placeholder="__('placeholders.account.pan')"
                                :data="$data?->taxDetail"
                                data-key="pan" :form-mode="$formMode" />
                        </x-form-field-wrapper>

                        {{--TIN  Number --}}
                        <x-form-field-wrapper class="col-lg-4 col-12"  :label="__('labels.account.tin')">
                            <x-input type="text" name="tin" id="tin"
                                :placeholder="__('placeholders.account.tin')"
                                :data="$data?->taxDetail"
                                data-key="tin" :form-mode="$formMode" />
                        </x-form-field-wrapper>
                    </div>
                    <div class="row">
                        {{-- Whatsapp Number --}}
                        <x-form-field-wrapper class="col-lg-4 col-12"  :label="__('labels.account.whatsapp_number')">
                        <x-input type="number" name="whatsapp_number" id="whatsapp_number"
                            :placeholder="__('placeholders.account.whatsapp_number')"
                            :data="$data"
                            data-key="whatsapp_number" :form-mode="$formMode" />
                        </x-form-field-wrapper>

                        {{-- Email --}}
                        <x-form-field-wrapper class="col-lg-8 col-12"  :label="__('labels.account.email')">
                            <x-input type="email" name="email" id="email"
                                :placeholder="__('placeholders.account.email')"
                                :data="$data"
                                data-key="email" :form-mode="$formMode" />
                        </x-form-field-wrapper>
                    </div>
                </x-form-fieldset>
            </div>
            {{-- Left Side End --}}

            {{-- Right Side Start --}}
            <div class="col-lg-6 col-12">
                <x-form-fieldset 
                        title="{{ __('labels.account.transport') }}"
                        fieldset-class="border rounded p-0 mb-3"
                        legend-class="float-none w-auto px-2 fw-bold fs-6 bg-primary-subtle"
                        row-class="">

                    <div class="row">
                        {{-- Station --}}
                        <x-form-field-wrapper class="col-lg-4 col-12"  :label="__('labels.account.station')">
                            <x-input type="text" name="station" id="station"
                                :placeholder="__('placeholders.account.station')"
                                :data="$data?->preference"
                                data-key="station" :form-mode="$formMode" />
                        </x-form-field-wrapper>

                        {{-- Postal Code --}}
                        <x-form-field-wrapper class="col-lg-4 col-12"  :label="__('labels.account.postal_code')">
                            <x-input type="number" name="postal_code" id="postal_code"
                                :placeholder="__('placeholders.account.postal_code')"
                                :data="$data"
                                data-key="postal_code" :form-mode="$formMode" />
                        </x-form-field-wrapper>

                        {{-- Distance --}}
                        <x-form-field-wrapper class="col-lg-4 col-12"  :label="__('labels.account.distance')">
                            <x-input type="text" name="distance" id="distance"
                                :placeholder="__('placeholders.account.distance')"
                                value="{{ $data?->preference?->distance ?? '0' }}"
                                data-key="distance" :form-mode="$formMode" />
                        </x-form-field-wrapper>
                    </div>
                    <div class="row">
                        {{-- Contact Person --}}
                        <x-form-field-wrapper class="col-lg-4 col-12"  :label="__('labels.account.contact_person')">
                            <x-input type="text" name="contact_person" id="contact_person"
                                :placeholder="__('placeholders.account.contact_person')"
                                :data="$data?->preference"
                                data-key="contact_person" :form-mode="$formMode" />
                        </x-form-field-wrapper>

                        {{-- Transporter --}}
                        <x-form-field-wrapper class="col-lg-4 col-12"  :label="__('labels.account.transport')">
                            <x-input type="text" name="transport" id="transport"
                                :placeholder="__('placeholders.account.transport')"
                                :data="$data?->preference"
                                data-key="transport" :form-mode="$formMode" />
                        </x-form-field-wrapper>

                        {{-- Transport Mode --}}
                        <x-form-field-wrapper class="col-lg-4 col-12"  :label="__('labels.account.transport_mode')">
                            @php
                                $transportMode = config('constants.transport_modes');
                            @endphp
                            <x-select id="transport_mode" name="transport_mode" :options="$transportMode" :placeHolder="__('placeholders.account.transport_modes')"
                            :selected="$data?->preference->transport_mode ?? 'road' "  :disabled="$formMode === 'view'"
                            class="" />
                        </x-form-field-wrapper>
                    </div>
                </x-form-fieldset>
                <x-form-fieldset 
                    title="{{ __('labels.account.bank_info') }}"
                    fieldset-class="border rounded p-0 mb-3"
                    legend-class="float-none w-auto px-2 fw-bold fs-6 bg-primary-subtle"
                    row-class="">

                    <div class="row">
                        {{-- Bank Beneficiary Name --}}
                        {{-- <x-form-field-wrapper class="col-lg-6 col-12"  :label="__('labels.account.bank_beneficiary_name')" id="bank_beneficiary_name_section">
                            <x-input type="text" name="bank_beneficiary_name" id="bank_beneficiary_name"
                                :placeholder="__('placeholders.account.bank_beneficiary_name')"
                                :data="$data?->bankDetail"
                                data-key="bank_beneficiary_name" :form-mode="$formMode" />
                        </x-form-field-wrapper> --}}

                        {{-- Bank Name --}}
                        <x-form-field-wrapper class="col-lg-6 col-12"  :label="__('labels.account.bank_name')">
                            <x-input type="text" name="bank_name" id="bank_name"
                                :placeholder="__('placeholders.account.bank_name')"
                                :data="$data?->bankDetail"
                                data-key="bank_name" :form-mode="$formMode" />
                        </x-form-field-wrapper>
                    </div>
                    <div class="row">
                        {{-- Bank Branch Name --}}
                        <x-form-field-wrapper class="col-lg-4 col-12"  :label="__('labels.account.bank_branch_name')">
                            <x-input type="text" name="bank_branch_name" id="bank_branch_name"
                                :placeholder="__('placeholders.account.bank_branch_name')"
                                :data="$data?->bankDetail"
                                data-key="bank_branch_name" :form-mode="$formMode" />
                        </x-form-field-wrapper>

                        {{-- Bank A/C Number --}}
                        <x-form-field-wrapper class="col-lg-4 col-12"  :label="__('labels.account.bank_account_number')">
                            <x-input type="number" name="bank_account_number" id="bank_account_number"
                                :placeholder="__('placeholders.account.bank_account_number')"
                                :data="$data?->bankDetail"
                                data-key="bank_account_number" :form-mode="$formMode" />
                        </x-form-field-wrapper>

                        {{-- Bank IFSC --}}
                        <x-form-field-wrapper class="col-lg-4 col-12"  :label="__('labels.account.bank_ifsc')">
                            <x-input type="text" name="bank_ifsc" id="bank_ifsc"
                                :placeholder="__('placeholders.account.bank_ifsc')"
                                :data="$data?->bankDetail"
                                data-key="bank_ifsc" :form-mode="$formMode" />
                        </x-form-field-wrapper>

                    </div>
                </x-form-fieldset>
                <x-form-fieldset 
                    title="{{ __('labels.account.voucher_info') }}"
                    fieldset-class="border rounded p-0 mb-3"
                    legend-class="float-none w-auto px-2 fw-bold fs-6 bg-primary-subtle"
                    row-class="" id="voucher_info">

                    <div class="row">
                        {{-- Is Bill Wise --}}
                        <x-form-field-wrapper class="col-lg-2 col-12"  :label="__('labels.account.is_billwise')">
                            @php
                                $isBillWise = config('constants.is_bill_wise');
                            @endphp
                            <x-select id="is_billwise" name="is_billwise" :options="$isBillWise" :placeHolder="__('placeholders.account.is_billwise')"
                            :selected="$data->is_billwise ?? 'yes' "  :disabled="$formMode === 'view'"
                            class="" />
                        </x-form-field-wrapper>

                        {{-- Default Sale Type --}}
                        <x-form-field-wrapper class="col-lg-5 col-12"  :label="__('labels.account.default_sale_type')">
                            @php
                                $isBillWise = config('constants.is_bill_wise');
                            @endphp
                                <x-select id="sale_type_id" name="sale_type_id" :options="$isBillWise" :placeHolder="__('placeholders.account.default_sale_type')"
                                :selected="$data->sale_type_id ?? ''"  :disabled="$formMode === 'view'"
                                class="" />
                        </x-form-field-wrapper>

                        {{-- Default Purchase Type --}}
                        <x-form-field-wrapper class="col-lg-5 col-12"  :label="__('labels.account.default_purchase_type')">
                            @php
                                $isBillWise = config('constants.is_bill_wise');
                            @endphp
                                <x-select id="purchase_type_id" name="purchase_type_id" :options="$isBillWise" :placeHolder="__('placeholders.account.default_purchase_type')"
                                :selected="$data->purchase_type_id ?? ''"  :disabled="$formMode === 'view'"
                                class="" />
                        </x-form-field-wrapper>
                    </div>
                </x-form-fieldset>
            </div>
            {{-- Right Side End --}}
        </div>
        
    </x-form>
</x-modal>

<script>
    
    $(document).ready(function() {

        const formMode = $('#form_mode').val();

        const accountGroupFV = @json($accountGroupsFV);
        const accountGroupId = @json($accountGroupId);
        const sections = @json($sectionValues);
            
        console.log("section", sections);
        

        const gstFields = $('#tax_category_id, #hsn_sac_code, #itc_eligibility, #rcm_nature');

        gstFields.prop('disabled', true);

        $(document).on('change', '#gst_type', function () {
            gstFields.prop('disabled', $(this).val() !== 'gst_applicable');
        })

        if (Object.keys(sections).length > 0) {
            const hideKeys = Object.keys(sections).filter(key => sections[key] === false);
            const showKeys = Object.keys(sections).filter(key => sections[key] === true);
            
            toggleSections([],hideKeys)
            
            console.log("showKeys", showKeys);
            
       
            if (showKeys.includes('gst_type_section')) {
                $('#gst_type').trigger('change');
            }
        }

        const accountForm = document.getElementById('account_form');
        
        if (formMode === 'view') return;

        // // Form Validation
        const accountFormValidation = FormValidation.formValidation(accountForm, {
            fields: {
                name: { validators: { notEmpty: { message: 'Please enter Account name' } } },
                print_name: { validators: { notEmpty: { message: 'Please enter Account name' } } },
                account_group_id: { validators: { notEmpty: { message: 'Please Select Group Type' } } },
                opening_type: { validators: { notEmpty: { message: 'Enter Type' } } },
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
                gst_number: {
                    validators: {
                        callback: {
                            message: 'GST Number is required for Registered, Composition and UIN Holder dealers',
                            callback: function(input) {
                                const gstNumber = input.value;

                                const value = document.getElementById('type_of_dealer').value; 
                                
                                if (value === 'registered' || value === 'composition' || value === 'uni_holder') {
                                    
                                    if (!gstNumber || gstNumber.trim() === '') {
                                        return {
                                            valid: false, 
                                            message: 'Please enter GST Number for selected dealer type'
                                        };
                                    }
                                }

                                return { valid: true }; 
                            }
                        }
                    }
                },
                party_type: { validators: { notEmpty: { message: 'Please Select Party Type' } } },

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

        let interToggleIds = [
            'tax_type_section', 'gst_type_section', 'tax_category_id_section',
            'hsn_sac_code_section', 'itc_eligibility_section',
            'rcm_nature_section', 'voucher_info','country_id_section', 'state_id_section', 'city_section', 'type_of_dealer_section', 'filing_frequency_section','gst_number_section'
        ]
        
        $(document).on('change', '#account_group_id', function () {
            let accountGroupId = $(this).val();
            let selectedFV = accountGroupFV[accountGroupId]; 

            switch (selectedFV) {
                case 'f_v_1':
                    toggleSections(
                        ['tax_type_section','gst_number_section'],interToggleIds // show
                    );
                    break;

                case 'f_v_2':
                    toggleSections(
                        ['country_id_section', 'state_id_section', 'city_section', 'type_of_dealer_section', 'filing_frequency_section', 'voucher_info','gst_number_section','bank_beneficiary_name_section'],interToggleIds
                    );
                    break;
                case 'f_v_3':
                    toggleSections(
                        ['gst_type_section', 'tax_category_id_section','hsn_sac_code_section','itc_eligibility_section','rcm_nature_section'],interToggleIds
                    );
                    break;
                default:
                    toggleSections(
                        ['country_id_section', 'state_id_section', 'city_section', 'type_of_dealer_section', 'filing_frequency_section','gst_number_section'],
                        ['tax_type_section', 'gst_type_section', 'tax_category_id_section', 'hsn_sac_code_section', 'itc_eligibility_section', 'rcm_nature_section', 'voucher_info']
                    );
                    break;
            }
        });

        $('#account_form').on('submit', function(e) {
            e.preventDefault();
            accountFormValidation.validate().then(function(status) {
                if (status !== 'Valid') return;

                let formData = $(accountForm).serializeArray();

                let uuid = $('input[name="uuid"]').val();
                let url = formMode === 'create' ? accountStore : accountUpdate(uuid);
                let method = formMode === 'create' ? 'POST' : 'PUT';

                $.ajax({
                    url,
                    type: method,
                    data: formData,
                    beforeSend: () => setLoading('#save_btn', true, formMode ===
                        'create' ? 'Saving..' : 'Updating..'),
                    success: function(res) {
                        $('#account_modal').modal('hide');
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

        $(document).on('input', '#opening_balance', function() {
            let value = $(this).val();

            // Remove negative sign
            if (value < 0) {
                $(this).val(Math.abs(value));
            }
        });

        $(document).on("input", "#gst_number", function () {
            let gstNumber = $(this).val();
            if (gstNumber) {
            gstNumber = gstNumber.toUpperCase();
            $(this).val(gstNumber);
            }
            var pan = gstNumber.substring(2, gstNumber.length - 3);
            $("#pan").val(pan);
        });

          $(document).on("input", "#pan", function () {
                let value = $(this).val();

                if (value) {
                value = value.toUpperCase();
                $(this).val(value);
                }
            });

        $(document).on('change', '#type_of_dealer', function() {
            let value = $(this).val();
            if(value == 'unregistered'){
                $('#gst_number').val('');
                $('#gst_number').attr('readonly',true);
            }else{
                $('#gst_number').attr('readonly',false);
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

        $(document).on('input', '#mobile_number', function () {
            let value = $(this).val();
            let whatsappNumber = $('#whatsapp_number'); 

            if (value) {
                whatsappNumber.val(`91${value}`); 
            } else {
                whatsappNumber.val('');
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

        // Initialize select2 for dropdowns

        const select2Ids = ['purchase_type_id','gst_type','sale_type_id','tax_type','tax_category_id','itc_eligibility','is_billwise','transport_mode','filing_frequency','type_of_dealer','country_id','state_id','account_group_id','rcm_nature','party_type']

        select2Ids.forEach(element => {
            let id = `#${element}`;
            $(id).select2({
                dropdownParent: $('#account_modal')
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

        if(formMode == 'create'){
            toggleSections([], [
                'tax_type_section', 'gst_type_section', 'tax_category_id_section',
                'hsn_sac_code_section', 'itc_eligibility_section',
                'rcm_nature_section', 'voucher_info'
            ]);
        }
        
        setTimeout(() => { $('#name').focus(); }, 400);
    });

    function toggleSections(show = [], hide = []) {
        // interToggleIds.forEach(id => $(`#${id}`).hide());
        hide.forEach(id => {
            const section = $(`#${id}`);
            section.hide();

            
            section.find('input, select, textarea').each(function () {
                const $field = $(this);
                
                if ($field.is(':checkbox') || $field.is(':radio')) {
                    $field.prop('checked', false);
                } else {
                    $field.val('');
                }

                
                if ($field.hasClass('select2-hidden-accessible')) {
                    $field.val(null).trigger('change');
                }
            });
        });
        show.forEach(id => $(`#${id}`).show());
    }

    

</script>
