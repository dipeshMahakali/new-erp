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

        <!-- Card Section -->
        <div class="card mb-3 shadow-sm purchase-order-body">
            <div class="card-body p-3">
                <x-form id="item_form">
                    <x-input type="hidden" name="uuid" id="uuid" value="{{ \Illuminate\Support\Str::uuid() }}" />

                    <div class="row">
                        <x-form-field-wrapper class="col-lg-2 col-12" :label="__('labels.purchase_order.po_number')" :required="true">
                            <x-input type="number" name="po_number" id="po_number" :placeholder="__('placeholders.purchase_order.po_number')" />
                        </x-form-field-wrapper>

                        <x-form-field-wrapper class="col-lg-2 col-12" :label="__('labels.purchase_order.date')" :required="true">
                            {{-- <x-input type="date" name="date" id="date-mask" :placeholder="__('placeholders.purchase_order.date')" /> --}}
                            <input type="text" id="date-mask" class="form-control date-mask" placeholder="DD-MM-YYYY" />
                        </x-form-field-wrapper>
                        {{-- <label class="form-label" for="date-mask">Date</label>
              <input type="text" id="date-mask" class="form-control date-mask" placeholder="YYYY-MM-DD" /> --}}
                    </div>
                </x-form>
            </div>
        </div>
    </div>
</div>

@endsection