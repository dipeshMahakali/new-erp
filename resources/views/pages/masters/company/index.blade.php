@extends('layouts/layoutMaster')
@section('title', __('titles.company.page_title'))

<!-- Vendor Style -->
@section('vendor-style')
    @vite([
        //select2
        'resources/assets/vendor/libs/select2/select2.scss',
        //sweetalert2
        'resources/assets/vendor/libs/sweetalert2/sweetalert2.scss',
        //datatables
        'resources/assets/vendor/libs/datatables-bs5/datatables.bootstrap5.scss',
        'resources/assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.scss',
        //form validation
        'resources/assets/vendor/libs/@form-validation/form-validation.scss',
        //stepper
        'resources/assets/vendor/libs/bs-stepper/bs-stepper.scss',
    ])
@endsection

<!-- Vendor Script -->
@section('vendor-script')
    @vite([
        //select2
        'resources/assets/vendor/libs/select2/select2.js',
        //datatables
        'resources/assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js',
        //form validation
        'resources/assets/vendor/libs/@form-validation/popular.js',
        'resources/assets/vendor/libs/@form-validation/bootstrap5.js',
        'resources/assets/vendor/libs/@form-validation/auto-focus.js',
        //sweetalert2
        'resources/assets/vendor/libs/sweetalert2/sweetalert2.js',
        //stepper
        'resources/assets/vendor/libs/bs-stepper/bs-stepper.js',
        'resources/assets/vendor/libs/moment/moment.js',
        'resources/assets/vendor/libs/cleave-zen/cleave-zen.js'
    ])
@endsection
<!-- Page Script -->
@section('page-script')
    @vite(['resources/js/master/company.js'])
@endsection

@section('content')
@section('content')
    <div class="container d-flex justify-content-center align-items-center" style="min-height: 80vh;" >
        <div class="card w-100" id="company_form_container"> 
            <div class="card-header d-flex justify-content-between">
                <div class="card-title mb-0">
                    <h5 class="">Crate New Company</h5>
                </div>
                <div class="dropdown">
                    <a href="{{ route('company-selection.index') }}"
                    class="btn btn-sm fw-bold btn-info waves-effect waves-light"><span
                        class="tf-icons icon-base ti tabler-login scaleX-n1-rtl me-md-1"></span><span
                        class="d-none d-md-block">Back to List</span></a>
                </div>
            </div>
            <div class="card-body border border-1" >
                @php
                    use Illuminate\Support\Str;
                @endphp
                <x-form id="company_form">
                    {{--  Hidden Inputs --}}
                    <x-input type="hidden" name="uuid" id="uuid" value="{{ Str::uuid() }}" />
                    <x-input type="hidden" name="form_mode" id="form_mode" value="create" />

                    <x-form-fieldset title="{{ __('labels.company.details') }}" fieldset-class="border rounded p-3 mb-3"
                        legend-class="float-none w-auto px-2 fw-bold fs-6 bg-primary-subtle" row-class="">
                        <div class="row">
                            <x-form-field-wrapper class="col-lg-4 col-12" :label="__('labels.company.name')" :required="true">
                                <x-input type="text" name="name" id="name" :placeholder="__('placeholders.company.name')" data-key="name" data-transform="name"/>
                            </x-form-field-wrapper>
                            <x-form-field-wrapper class="col-lg-4 col-12" :label="__('labels.company.print_name')" :required="true">
                                <x-input type="text" name="print_name" id="print_name" :placeholder="__('placeholders.company.print_name')"
                                    data-key="print_name" />
                            </x-form-field-wrapper>
                            <x-form-field-wrapper class="col-lg-4 col-12" :label="__('labels.company.legal_name')" :required="true">
                                <x-input type="text" name="legal_name" id="legal_name" :placeholder="__('placeholders.company.legal_name')"
                                    data-key="legal_name" />
                            </x-form-field-wrapper>
                        </div>
                        <div class="row">
                            <x-form-field-wrapper class="col-lg-2 col-12" :label="__('labels.company.country_id')" id="country_id_section" :required="true">
                                <x-select id="country_id" name="country_id" :options="$countries->pluck('name', 'id')" :placeHolder="__('placeholders.company.country_id')"
                                    class="" />
                            </x-form-field-wrapper>
                            <x-form-field-wrapper class="col-lg-3 col-12" :label="__('labels.company.state_id')" :required="true">
                                <x-select id="state_id" name="state_id" :options="$states->pluck('name', 'id')" :placeHolder="__('placeholders.company.state_id')"
                                    class="" />
                            </x-form-field-wrapper>
                            <x-form-field-wrapper class="col-lg-7 col-12" :label="__('labels.company.address_one')">
                                <x-input type="text" name="address_one" id="address_one" :placeholder="__('placeholders.company.address_one')"
                                    data-key="address_one" />
                            </x-form-field-wrapper>
                        </div>
                        <div class="row mt-2">
                            <x-form-field-wrapper class="col-lg-4 col-12" :label="__('labels.company.address_two')">
                                <x-input type="text" name="address_two" id="address_two" :placeholder="__('placeholders.company.address_two')"
                                    data-key="address_two" />
                            </x-form-field-wrapper>
                             
                             <x-form-field-wrapper class="col-lg-2 col-12" :label="__('labels.company.mobile_number')">
                                <x-input type="number" name="mobile_number" id="mobile_number" :placeholder="__('placeholders.company.mobile_number')"
                                    data-key="mobile_number" data-transform="mobile_number"/>
                            </x-form-field-wrapper>
                            
                                  
                            <x-form-field-wrapper class="col-lg-4 col-12" :label="__('labels.company.email')">
                                <x-input type="text" name="email" id="email" :placeholder="__('placeholders.company.email')"
                                    data-key="email"  data-transform="lower"/>
                            </x-form-field-wrapper>
                              <x-form-field-wrapper class="col-lg-2 col-12" :label="__('labels.company.financial_year_start')" :required="true">
                                <x-input 
                                    type="text" 
                                    name="financial_year_start" 
                                    class="financial_year_start"
                                    id="financial_year_start" 
                                    :placeholder="__('placeholders.company.financial_year_start')" 
                                    data-key="financial_year_start" 
                                    value="{{ date('d-m-Y') }}" 
                                />
                            </x-form-field-wrapper> 

                             <x-form-field-wrapper class="col-lg-3 col-12"  :label="__('labels.company.type_of_dealer')" :required="true">
                            @php
                                $typeOfDealer = config('constants.type_of_dealer');
                            @endphp
                            <x-select id="type_of_dealer" name="type_of_dealer" :options="$typeOfDealer" :placeHolder="__('placeholders.company.type_of_dealer')"
                                
                                class="" />
                        </x-form-field-wrapper>
                            <x-form-field-wrapper class="col-lg-3 col-12" :label="__('labels.company.gst_number')">
                                <x-input type="text" name="gst_number" id="gst_number" :placeholder="__('placeholders.company.gst_number')"
                                    data-key="gst_number" data-transform="gst_number"/>
                            </x-form-field-wrapper>
                            <x-form-field-wrapper class="col-lg-3 col-12" :label="__('labels.company.pan')">
                                <x-input type="text" name="pan" id="pan" :placeholder="__('placeholders.company.pan')"
                                    data-key="pan" data-transform="pan"/>
                            </x-form-field-wrapper>
                            <x-form-field-wrapper class="col-lg-3 col-12" :label="__('labels.company.cin')">
                                <x-input type="text" name="cin" id="cin" :placeholder="__('placeholders.company.cin')"
                                    data-key="cin" />
                            </x-form-field-wrapper>
                        </div>
                    </x-form-fieldset>
                    <div class="d-flex justify-content-end mt-5">
                        <x-button 
                            type="submit"
                            icon="icon-base ti tabler-device-floppy icon-sm"
                            :id="'save_btn' ?? null"
                            :class="$button['class'] ?? 'btn btn-sm btn-primary'"
                            :spinner="$button['spinner'] ?? true"
                        />
                    </div>
                    
                </x-form>
            </div>
        </div>
    </div>
@endsection

@endsection
