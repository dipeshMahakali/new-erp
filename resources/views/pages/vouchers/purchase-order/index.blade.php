@extends('layouts.layoutMaster')
@section('title', __('titles.purchase_order.list_page_title'))

@section('vendor-style')
@vite([
//select2
'resources/assets/vendor/libs/select2/select2.scss',
//sweetalert2
'resources/assets/vendor/libs/sweetalert2/sweetalert2.scss',
//datatables
'resources/assets/vendor/libs/datatables-bs5/datatables.bootstrap5.scss',
'resources/assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.scss',
'resources/assets/vendor/libs/datatables-select-bs5/select.bootstrap5.scss',
'resources/assets/vendor/libs/datatables-fixedcolumns-bs5/fixedcolumns.bootstrap5.scss',
'resources/assets/vendor/libs/datatables-fixedheader-bs5/fixedheader.bootstrap5.scss',
//form validation
'resources/assets/vendor/libs/@form-validation/form-validation.scss',
])
<style>
    .form-check-input {
    transform: scale(1.0);
    cursor: pointer;
}

input[type="checkbox"]:indeterminate {
  appearance: auto !important;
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
@vite(['resources/js/voucher/purchase-order-list.js'])
@endsection
@section('content')
<div class="container-fluid p-0 m-0 py-1">
    <div class="d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center">
            <h5 class="mb-1 fw-bold p-1 rounded ">{{ __('titles.purchase_order.list') }}</h5>
        </div>
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a href="#">
                            <i class="bi bi-people"></i> {{ __('breadcrumbs.dashboard') }}
                        </a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">{{ __('breadcrumbs.purchase_order.index') }}
                    </li>
                </ol>
            </nav>
        </div>

    </div>
</div>
@canany(['purchase_order.create', 'purchase_order.print', 'purchase_order.export'])
<div class="card mb-3 shadow-sm">
    <div class="card-body p-3">
        <div class="row align-items-center">

            <!-- Left side: Filters -->
            <div class="col-md-10">
                <form action="" id="purchase_order_filter_form">
                    <div class="row">
                        <div class="col-lg-1">
                            <label for="">Po No</label>
                            <select name="" id="po_id" class="form-select select2">
                                <option value=""> -- Po -- </option>
                                
                                @foreach ($orderSerials as $serial)
                                    <option value="{{ $serial->id }}">{{ $serial->order_serial }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-lg-3">
                            <label for="">Supplier</label>
                            <select name="" id="account_id" class="form-select select2">
                                <option value="">
                                    --Select Supplier --
                                </option>
                                @foreach ($suppliers as $supplier)
                                    <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-lg-2">
                            <label for="">Broker</label>
                            <select name="" id="broker_id" class="form-select select2">
                                <option value=""> --Select Broker -- </option>
                                @foreach ($brokers as $broker)
                                    <option value="{{ $broker->id }}">{{ $broker->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-lg-2">
                            <label for="">Item</label>
                            <select name="" id="item_id" class="form-select select2">
                                <option value=""> --Select Item -- </option>
                                @foreach ($items as $item)
                                    <option value="{{ $item->id }}">{{ $item->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-lg-2">
                            <label for="">Destination</label>
                            <select name="" id="destination_id" class="form-select select2">
                                <option value=""> --Select Destination -- </option>
                                @foreach ($destinations as $destination)
                                    <option value="{{ $destination->id }}">{{ $destination->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-lg-2 d-flex align-items-end mt-2">
                            <!-- Filter button with filter icon -->
                            <button type="submit" class="btn btn-dark btn-md me-2" data-bs-toggle="tooltip" data-bs-placement="top"
                            title="Apply Filter">
                                <i class="fas fa-filter"></i>
                            </button>
                        
                            <!-- Advanced Filter button with sliders icon -->
                            <button type="button" class="btn btn-primary btn-md me-2"  id="advanced_filter_btn" data-bs-placement="top"
                            title="Advance Filter" data-bs-toggle="offcanvas" data-bs-target="#offcanvasResponsive" aria-controls="offcanvasResponsive">
                                <i class="fas fa-sliders-h"></i>
                            </button>
                            <div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasResponsive" aria-labelledby="offcanvasResponsiveLabel" style="width: 30rem;">
                                @include('pages.vouchers.purchase-order._filter-offcanvas')
                            </div>

                            <button type="reset" class="btn btn-secondary btn-md" id="reset_filter_btn" data-bs-toggle="tooltip" data-bs-placement="top"
                            title="Reset Filter">
                                <i class="fas fa-rotate-left"></i>
                            </button>
                            
                        </div>
                    </div>
                </form>
                
            </div>

            <!-- Right side: Add button -->
            <div class="col-md-2  mt-md-0">
                <div class="row">
                    @can('purchase_order.create')
                    <div class="col-lg-6 text-end mt-5">
                
                    <x-button :label="__('buttons.common.add')" icon="icon-base ti tabler-plus icon-sm" id="add_purchase_order"
                        class="btn btn-primary btn-sm fw-bold" />
                    
                    @endcan
                    </div>
                    <div class="col-lg-6 text-start mt-5">
                    @canany(['purchase_order.print', 'purchase_order.export', 'purchase_order.csv'])
                    
                    <x-export-dropdown :permissions="['purchase_order.print', 'purchase_order.export', 'purchase_order.csv']" label="Export"
                        :actions="[
                                [
                                    'label' => 'Print',
                                    'permission' => 'purchase_order.print',
                                    'id' => 'export_print_btn',
                                    'format' => 'print',
                                ],
                                [
                                    'label' => 'Excel',
                                    'permission' => 'purchase_order.export',
                                    'id' => 'export_xlsx_btn',
                                    'format' => 'xlsx',
                                ],
                            ]" />
                    </div>
                    @endcanany
                </div>
            </div>
        </div>
    </div>
</div>
@endcanany

{{-- Data Table --}}
<div class="card">
    <div class="card-datatable table-responsive pt-0">
        <table id="purchase_order_table" class="erp-datatable compact display nowrap table-responsive">
            <thead>
                <tr>
                    <th>
                        <input type="checkbox" id="allCheck" class="form-check-input" autocomplete="off">
                    </th>
                    <th>Action</th>
                    <th class="text-center">Po No.</th>
                    <th class="text-center">Date</th>
                    <th class="text-center">Due Date</th>
                    <th class="text-start ps-0">Account Name</th>
                    <th class="text-start ps-0">Broker Name</th>
                    <th class="text-start ps-0">Contract No.</th>
                    <th class="text-start ps-0">Item</th>
                    {{-- <th class="text-start ps-0">Unit</th> --}}
                    <th class="text-start ps-0">Destination</th>
                    <th>Order Qty.</th>
                    <th>Rec. Qty.</th>
                    <th>Rem. Qty.</th>
                    <th>Status</th>
                    <th class="text-nowrap ps-0">Created By</th>
                    <th class="text-nowrap ps-0">Updated By</th>
                </tr>
            </thead>
            <tfoot>
                <tr>
                    <td></td>
                </tr>
                <tr>
                    @for ($i =0 ; $i <9 ; $i++)
                        <th></th>  
                    @endfor
                    <th>Total</th>  
                    <th class="fw-semibold bg-info-subtle p-2">
                        <div id="total_order_qty">0.000</div>
                    </th>
                    <th class="fw-semibold bg-info-subtle p-2">
                        <div id="total_rec_qty">0.000</div>
                    </th>
                    <th class="fw-semibold bg-info-subtle p-2">
                        <div id="total_rem_qty">0.000</div>
                    </th>
                    @for ($i =0 ; $i <3 ; $i++)
                        <th></th>  
                    @endfor
                </tr>
            </tfoot>
        </table>
    </div>
</div>

@endsection