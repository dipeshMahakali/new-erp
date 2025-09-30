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
        max-width: 1600px;
        margin: auto;
        background-color: #E3F2FD !important;
        color: #E65100 !important;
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
<div class="container-fluid p-0 m-0 py-1">
    <div class="d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center mx-auto">
            <h6 class="mb-1 p-1 bg-primary fw-bold text-white">{{ __('titles.purchase_order.add') }}</h6>
        </div>
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a href="#">
                            <i class="bi bi-people"></i> {{ __('breadcrumbs.dashboard') }}
                        </a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">{{ __('breadcrumbs.purchase_order.create') }}
                    </li>
                </ol>
            </nav>
        </div>

    </div>
</div>
<div class="card mb-3 shadow-sm purchase-order-container">
    <div class="card-body p-3">
        <div class="row">
                @php
                    use Illuminate\Support\Str;
                @endphp
            <x-form id="item_form">
                <x-input type="hidden" name="uuid" id="uuid" value="{{ Str::uuid() }}" />
                <x-form-field-wrapper class="col-lg-2 col-12" :label="__('labels.item.name')" :required="true">
                    <x-input type="text" name="name" id="name" :placeholder="__('placeholders.item.name')" />
                </x-form-field-wrapper>
            </x-form>

        </div>
    </div>
</div>
@endsection