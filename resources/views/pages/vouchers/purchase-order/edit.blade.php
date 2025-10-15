@extends('layouts/layoutMaster')
@section('title', __('titles.purchase_order.page_title'))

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
    ])
  
    <style>
           /* --- Base Voucher Theme --- */
        body.voucher {
            font-family: "Inter", "Segoe UI", sans-serif;
            font-size: 0.9rem;
            background-color: #f8faf9;
        }

        /* --- Purchase Voucher Theme --- */
        body.purchase-voucher {
            --primary-color: #00695C;
            --primary-light: #E8F5E9;
            --text-dark: #1B5E20;
        }

        /* --- Toolbar --- */
        .voucher-toolbar {
            background-color: var(--primary-color);
            color: #fff;
            border-radius: 8px;
        }

        .voucher-body {
            background-color: var(--primary-light);
            color: var(--primary-light);
            border : 1px solid  var(--primary-color) !important;
        }
        

        .city-color {
            color: rgb(137, 9, 137);
        }

        table thead tr th {
            background-color: #efefef85 !important;
            padding: 5px !important;
            font-size: 14px !important;
            border: 1px solid #BFBFBF !important;
            font-weight: 600 !important;
            padding-left: 3px !important;
            padding-right: 3px !important;
            text-transform: capitalize !important;

        }

        table tbody tr td {
            padding: 0px !important;
            /* font-size: 13px !important; */
            border: 1px solid #BFBFBF !important;
            /* line-height: 1.2rem !important; */

        }

        .x-small {
            font-size: 0.7825rem !important;
        }

        input {
            padding-left: 3px !important;
            padding-right: 3px !important;
            padding-top: 3px !important;
            padding-bottom: 3px !important;
        }

        /* Select2 single selection box */
        .select2-container .select2-selection--single {
            height: 28px !important;
            border-radius: 0 !important;
            font-family: Arial, Helvetica, sans-serif !important;
            font-weight: 600 !important;
            padding: 0 3px !important;
            background-color: #fff !important;
            border: 1px solid #ccc !important;
            color: #05468c !important;
            /* keep consistent look */
            display: flex;
            align-items: center;
            /* vertically center text */
        }

        /* Text inside select box */
        .select2-container .select2-selection--single .select2-selection__rendered {
            padding: 0 !important;
            margin: 0 !important;
            font-size: 0.9rem !important;
            font-weight: 600 !important;
            line-height: normal !important;
            color: #05468c !important;
            padding-left: 35px !important;
            /* avoid mismatch */
        }


        /* Arrow on the left */
        .select2-selection__arrow {
            left: 5px !important;
            /* distance from left edge */
            right: auto !important;
            /* disable right positioning */
            height: 100%;
            /* full height of select box */
            top: 0;
        }


        /* Dropdown options */
        .select2-results__option {
            padding: 4px 6px !important;
            font-size: 0.9600rem !important;
        }

        .select2-results__option--highlighted {
            background: #f0f0f0 !important;
            color: #000 !important;
        }

        .select2-selection--single {
            display: flex !important;
            align-items: center !important;
        }

        .select2-container--default.select2-container--focus .select2-selection--single {
            background-color: #000 !important;
            color: #fff !important;
            border-color: #666 !important;
        }

        .select2-container--default.select2-container--focus .select2-selection--single .select2-selection__arrow {
            color: #fff !important;
        }

        .select2-container--default.select2-container--focus .select2-selection__rendered {
            color: #fff !important;
        }


        #item_table .select2-container {
            width: 100% !important;
            max-width: 100% !important;

        }

        #item_table td:first-child {
            max-width: 250px;
        }

        #item_table td:nth-child(3) {
            max-width: 250px;
        }


        /* Text inside Select2 */
        #item_table .select2-selection__rendered {
            display: block;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            padding-left: 30px !important;
            /* space for arrow */
            padding-right: 10px !important;
            /* extra breathing room on right */
            line-height: 1.6;
            /* vertically centered text */
        }

        /* Arrow on the left */
        #item_table .select2-selection__arrow {
            left: 2px !important;
            /* distance from left edge */
            right: auto !important;
            /* disable right positioning */
            height: 100%;
            /* full height of select box */
            top: 0;
        }

        /* Optional: vertically center arrow if needed */
        #item_table .select2-selection--single {
            display: flex !important;
            align-items: center !important;
        }

        .xxl-small {
            font-size: 0.880rem !important;
        }

    </style>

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
        //Date
        'resources/assets/vendor/libs/cleave-zen/cleave-zen.js',
        'resources/assets/vendor/libs/moment/moment.js',
    ])
@endsection

@section('page-script')
    @vite(['resources/js/voucher/purchase-order.js'])
@endsection
@section('content')

    <body class="voucher purchase-voucher">
        <div class="voucher-container container">
            <!-- Toolbar -->
            <div
                class="voucher-toolbar d-flex justify-content-between align-items-center px-3 py-2 shadow-sm rounded-3 position-relative">
                <div>
                    <a href="" class="btn btn-sm btn-light"> 
                        <i class="fas fa-edit me-2"></i>
                         Edit </a>
                </div>

                <!-- Center: Page Title -->
                <h6 class="fw-bold m-0 text-center flex-grow-1 text-white">
                    {{ __('titles.purchase_order.add') }}
                </h6>

                <!-- Right: Shortcut Dropdown -->
                <div class="dropdown">
                    <button id="shortcutDropdownBtn" class="btn btn-sm btn-light dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fas fa-keyboard text-secondary me-1"></i>Shortcuts
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end" style="max-height: 400px; overflow-y: auto;">
                        <li><span class="dropdown-item"><kbd>Alt</kbd> + <kbd>S</kbd> → Save</span></li>
                        <li><span class="dropdown-item"><kbd>Alt</kbd> + <kbd>O</kbd> → P.O.</span></li>
                        <li><span class="dropdown-item"><kbd>Alt</kbd> + <kbd>G</kbd> → GRN</span></li>
                        <li><span class="dropdown-item"><kbd>Alt</kbd> + <kbd>L</kbd> → Ledger</span></li>
                        <li><span class="dropdown-item"><kbd>Alt</kbd> + <kbd>U</kbd> → P.O List</span></li>
                        <li><span class="dropdown-item"><kbd>Alt</kbd> + <kbd>R</kbd> → GRN List</span></li>
                        <li><span class="dropdown-item"><kbd>Alt</kbd> + <kbd>P</kbd> → Invoice List</span></li>
                    </ul>
                </div>
            </div>
            <!-- Voucher Card -->
            <div class="card voucher-card border-0 shadow-sm mt-3 rounded-4 voucher-body">
                <div class="card-body px-4 py-3">
                    <x-form id="purchase_order_form">
                        <x-input type="hidden" name="uuid" id="uuid"
                            value="{{ \Illuminate\Support\Str::uuid() }}" />
                        <x-input type="hidden" name="form_mode" id="form_mode"
                            value="create" />

                        <!-- Row 1 -->
                        <div class="row g-3">
                            {{-- <x-form-field-wrapper class="col-lg-2 col-12" :label="__('labels.purchase_order.po_number')">
                                <x-input type="text" name="po_number" id="po_number" value="{{ $orderSerial ?? '' }}"
                                    readonly />
                            </x-form-field-wrapper> --}}
                            {{-- orderSerials --}}
                            {{-- <x-form-field-wrapper class="col-lg-2 col-12" :label="__('labels.purchase_order.broker_id')">
                                <x-select id="order_serial" name="order_serial"  :options="collect($orderSerials->pluck('order_serial', 'id'))" />
                            </x-form-field-wrapper> --}}
                            <x-form-field-wrapper class="col-lg-2 col-12" :label="__('labels.purchase_order.broker_id')" :required="true">
                                <x-select id="order_serial" name="order_serial"   :options="collect($orderSerials->pluck('order_serial', 'id'))" :placeHolder="__('placeholders.purchase_order.broker_id')"/>
                            </x-form-field-wrapper>
                            
                            <x-form-field-wrapper class="col-lg-2 col-12" :label="__('labels.purchase_order.order_date')" :required="true">
                                <x-input type="text" name="order_date" id="order_date" class="date-format voucher_date"
                                    :placeholder="__('placeholders.purchase_order.order_date')" />
                            </x-form-field-wrapper>

                            <x-form-field-wrapper class="col-lg-3 col-12" :label="__('labels.purchase_order.contract_number')">
                                <x-input type="text" name="contract_number" id="contract_number" :placeholder="__('placeholders.purchase_order.contract_number')" />
                            </x-form-field-wrapper>

                            <x-form-field-wrapper class="col-lg-3 col-12" :label="__('labels.purchase_order.broker_id')" :required="true">
                                <x-select id="broker_id" name="broker_id" :placeHolder="__('placeholders.purchase_order.broker_id')" :options="collect($brokers->pluck('name', 'id'))" />
                            </x-form-field-wrapper>
                        </div>

                        <!-- Row 2 -->
                        <div class="row g-3 mt-2">
                            <x-form-field-wrapper class="col-lg-3 col-12" :label="__('labels.purchase_order.account_id')" :required="true">

                                <x-select id="account_id" name="account_id" :placeHolder="__('placeholders.purchase_order.account_id')" :options="collect($suppliers->pluck('name', 'id'))" />
                                <div class="small mt-1 text-primary-emphasis">
                                    <span>City: <strong id="account_id_city" class="city-color">--</strong></span> |
                                    <span>Type: <strong id="account_id_type" class="city-color">--</strong></span>
                                </div>
                            </x-form-field-wrapper>

                            <x-form-field-wrapper class="col-lg-2 col-6" :label="__('labels.purchase_order.delivery_days')" :required="true">
                                <x-input type="number" name="delivery_days" id="delivery_days"
                                    value="" />
                            </x-form-field-wrapper>

                            <x-form-field-wrapper class="col-lg-2 col-6" :label="__('labels.purchase_order.due_date')" :required="true">
                                <x-input type="text" name="due_date" id="due_date" readonly/>
                            </x-form-field-wrapper>

                            <x-form-field-wrapper class="col-lg-2 col-6" :label="__('labels.purchase_order.destination_id')" :required="true">
                                <x-select name="destination_id" class="destination_id" :options="collect($destinations->pluck('name', 'id'))" />
                            </x-form-field-wrapper>
                        </div>

                        <!-- Items -->
                        <div class="row mt-3">
                            <div class="">
                                @include('pages.vouchers.purchase-order._item-table', [
                                    'items' => $items,
                                    'conditions' => $conditions,
                                ])
                            </div>
                        </div>

                        <!-- GST + Totals -->
                        <div class="row mt-4 g-3">
                            <div class="col-lg-5">
                                @include('pages.vouchers._gst-summary-container')
                            </div>

                            <div class="col-lg-1"></div>

                            <div class="col-lg-5">
                                @include('pages.vouchers._total-qty-and-total-amount')

                                <div class="mt-3">
                                    <textarea class="form-control bg-white non-selectable" name="remarks" id="remark" rows="2" placeholder="Enter Remark"></textarea>
                                </div>

                                <div class="mt-4 d-flex gap-3">
                                    <x-button type="submit" icon="icon-base ti tabler-device-floppy icon-sm"
                                        :id="'save_btn'" class="btn btn-primary btn-sm" :spinner="true"
                                        :label="'Save'" />
                                    <x-button type="button" icon="icon-base ti tabler-refresh icon-sm" :id="'reset'"
                                        class="btn btn-secondary btn-sm" :spinner="true" :label="'Reset'"/>
                                </div>
                            </div>
                        </div>
                    </x-form>
                </div>
            </div>
        </div>
    </body>

@endsection
