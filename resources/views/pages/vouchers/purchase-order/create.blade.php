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
        .purchase-order-container {
            max-width: 1400px;
            margin: auto;
        }

        .purchase-order-body {
            background-color: #fbf6d4 !important;
            border: 1px solid hsl(54, 68%, 33%) !important;
            border-radius: 0px;
        }

        .table,
        .grid,
        .input {
            background-color: #FFFFFF;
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
            border: 0 !important;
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
            font-size: 0.780rem !important;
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
    <div class="purchase-order-container">
        <div class="container-fluid py-1">

            <!-- Card Section -->
            <div class="card shadow-sm purchase-order-body p-0">
                <div class="d-flex justify-content-end align-items-center gap-1 pe-2"
                    style="background-color: hsl(54, 68%, 33%)">
                    <span class="fw-bold xxl-small text-white border border-1 border-white px-1  rounded-0"> Alt + S => Save
                    </span>
                    <span class="fw-bold xxl-small text-white border border-1 border-white px-1  rounded-0"> Alt + O => P.O.
                    </span>
                    <span class="fw-bold xxl-small text-white border border-1 border-white px-1  rounded-0"> Alt + G => GRN
                    </span>
                    <span class="fw-bold xxl-small text-white border border-1 border-white px-1  rounded-0"> Alt + L =>
                        Ledger
                    </span>
                    <span class="fw-bold xxl-small text-white border border-1 border-white px-1  rounded-0"> Alt + U => P.O
                        List </span>
                    <span class="fw-bold xxl-small text-white border border-1 border-white px-1  rounded-0"> Alt + U => GRN
                        List </span>
                    <span class="fw-bold xxl-small text-white border border-1 border-white px-1  rounded-0"> Alt + P =>
                        Invoice
                        List </span>
                </div>

                <div class="card-header text-center fw-bold p-0 rounded-0 m-1">
                    <h6 class="fw-bold m-0" style="color: #00695C;">
                        {{ __('titles.purchase_order.add') }}
                    </h6>
                </div>
                <div class="card-body">
                    <x-form id="item_form">
                        <x-input type="hidden" name="uuid" id="uuid"
                            value="{{ \Illuminate\Support\Str::uuid() }}" />

                        <div class="row">
                            <x-form-field-wrapper class="col-lg-2 col-12" :label="__('labels.purchase_order.po_number')">
                                <x-input type="text" name="po_number" id="po_number" :placeholder="__('placeholders.purchase_order.po_number')"
                                    value="{{ $voucherNumber }}" readonly />
                            </x-form-field-wrapper>

                            <x-form-field-wrapper class="col-lg-2 col-12" :label="__('labels.purchase_order.date')" :required="true">
                                <x-input type="text" name="date" id="date" class="date-format"
                                    :placeholder="__('placeholders.purchase_order.date')" />
                            </x-form-field-wrapper>

                            <x-form-field-wrapper class="col-lg-3 col-12" :label="__('labels.purchase_order.contract_number')">
                                <x-input type="text" name="contract_number" id="contract_number" :placeholder="__('placeholders.purchase_order.contract_number')" />
                            </x-form-field-wrapper>

                            <x-form-field-wrapper class="col-lg-3 col-12" :label="__('labels.purchase_order.broker_id')" :required="true">
                                <x-select id="broker_id" name="broker_id" :placeHolder="__('placeholders.purchase_order.broker_id')" :options="collect($brokers->pluck('name', 'id'))"
                                    class="" />
                            </x-form-field-wrapper>
                        </div>

                        <div class="row mt-2">
                            <x-form-field-wrapper class="col-lg-4 col-12" :label="__('labels.purchase_order.account_id')" :required="true">
                                <span class="ps-2 fw-bold small">
                                    City : <span class="fw-bold italic text-capitalize city-color small"
                                        id="account_id_city"> </span>
                                </span>
                                <span class="ps-2 fw-bold small">
                                    Type : <span class="fw-bold italic text-capitalize city-color small"
                                        id="account_id_city"> CENTRAL</span>
                                </span>


                                <x-select id="account_id" name="account_id" :placeHolder="__('placeholders.purchase_order.account_id')" :options="collect($suppliers->pluck('name', 'id'))"
                                    class="" />

                            </x-form-field-wrapper>


                            <x-form-field-wrapper class="col-lg-2 col-12" :label="__('labels.purchase_order.delivery_days')" :required="true">
                                <x-input type="number" name="delivery_days" id="delivery_days"
                                    value="{{ $defaultDeliveryDays }}" :placeholder="__('placeholders.purchase_order.delivery_days')" />
                            </x-form-field-wrapper>

                            <x-form-field-wrapper class="col-lg-2 col-12" :label="__('labels.purchase_order.destination_id')" :required="true">
                                <x-select name="destination_id" class="destination_id" :options="collect($conditions->pluck('name', 'id'))" />
                            </x-form-field-wrapper>


                        </div>

                        <div class="row mt-3">
                            <div class="col-lg-12">
                                @include('pages.vouchers.purchase-order._item-table', [
                                    'items' => $items,
                                    'conditions' => $conditions,
                                ])
                            </div>

                        </div>

                        <div class="row mt-3">

                            <div class="col-lg-4">
                                @include('pages.vouchers._gst-summary-container')
                            </div>
                            <div class="col-lg-2">
                            </div>
                            <div class="col-lg-5">
                                  @include('pages.vouchers._total-qty-and-total-amount')

                                <div class="mt-2">
                                    <textarea class="form-control bg-white non-selectable" name="po_remark" id="remark" rows="2" value=""
                                        autocomplete="off" spellcheck="false" placeholder="Enter Remark"></textarea>
                                </div>
                                <!-- Buttons -->
                                <div class="mt-4 d-flex gap-3">
                                    <x-button type="submit" icon="icon-base ti tabler-device-floppy icon-sm"
                                        :id="'save_btn'" class="btn btn-sm btn-primary" :spinner="true" />
                                    <x-button type="button" icon="icon-base ti tabler-refresh icon-sm" :id="'reset'"
                                        class="btn btn-sm btn-secondary" :spinner="true" />
                                </div>
                            </div>

                        </div>
                    </x-form>
                </div>
            </div>
        </div>
    </div>
</div @endsection
