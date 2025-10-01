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
        background-color: #E3F2FD !important;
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
    <div class="container py-1">
        <!-- Header Section -->
        <div class="d-flex justify-content-between align-items-center mb-2">
            <div class="d-flex align-items-center">
                <h6 class="mb-0 p-1 bg-danger fw-bold text-white">
                    {{ __('titles.purchase_order.add') }}
                </h6>
            </div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a href="#">
                            <i class="bi bi-people"></i> {{ __('breadcrumbs.dashboard') }}
                        </a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">
                        {{ __('breadcrumbs.purchase_order.create') }}
                    </li>
                </ol>
            </nav>
        </div>
        @php
            use App\Models\PurchaseOrder;
        @endphp
        <!-- Card Section -->
        <div class="card mb-3 shadow-sm purchase-order-body">
            <div class="card-body p-3">
                <x-form id="item_form">
                    <x-input type="hidden" name="uuid" id="uuid" value="{{ \Illuminate\Support\Str::uuid() }}" />

                    <div class="row">
                        <x-form-field-wrapper class="col-lg-2 col-12" :label="__('labels.purchase_order.po_number')"
                            :required="true">
                            <x-input type="text" name="po_number" id="po_number"
                                :placeholder="__('placeholders.purchase_order.po_number')" value="{{ $voucherNumber }}" />
                        </x-form-field-wrapper>

                        <x-form-field-wrapper class="col-lg-3 col-12" :label="__('labels.purchase_order.date')"
                            :required="true">
                            <x-input type="text" name="date" id="date" class="date-format"
                                :placeholder="__('placeholders.purchase_order.date')" />
                        </x-form-field-wrapper>

                        <x-form-field-wrapper class="col-lg-3 col-12"
                            :label="__('labels.purchase_order.contract_number')" :required="true">
                            <x-input type="text" name="contract_number" id="contract_number"
                                :placeholder="__('placeholders.purchase_order.contract_number')" />
                        </x-form-field-wrapper>

                        <x-form-field-wrapper class="col-lg-4 col-12" :label="__('labels.purchase_order.broker_id')"
                            :required="true">
                            <x-select id="broker_id" name="broker_id"
                                :placeHolder="__('placeholders.purchase_order.broker_id')"
                                :options="collect($brokers->pluck('name', 'id'))"
                                class="" />
                        </x-form-field-wrapper>
                    </div>

                    <div class="row">
                        <x-form-field-wrapper class="col-lg-3 col-12" :label="__('labels.purchase_order.account_id')"
                            :required="true"> <span class="ps-2 fw-bold small">City : <span class="fw-bold italic text-capitalize city-color font-monospace" id="account_id_city"> </span></span>
                            <x-select id="account_id" name="account_id"
                                :placeHolder="__('placeholders.purchase_order.account_id')"
                                :options="collect($suppliers->pluck('name', 'id'))"
                                class="" />
                                
                        </x-form-field-wrapper>

                        
                        <x-form-field-wrapper class="col-lg-3 col-12"
                        :label="__('labels.purchase_order.delivery_days')" :required="true">
                            <x-input type="text" name="delivery_days" id="delivery_days" value="{{ $defaultDeliveryDays }}"
                            :placeholder="__('placeholders.purchase_order.delivery_days')" />
                        </x-form-field-wrapper>

                        


                    </div>
                </x-form>
            </div>
        </div>
    </div>
</div>

@endsection