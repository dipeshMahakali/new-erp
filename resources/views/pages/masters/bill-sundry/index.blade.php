@extends('layouts/layoutMaster')
@section('title', __('titles.bill_sundry.page_title'))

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
@vite(['resources/js/master/bill-sundry.js'])
@endsection
@section('content')
<div class="container-fluid p-0 m-0 py-1">
    <div class="d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center">
            <h5 class="mb-1 fw-bold p-1 rounded ">{{ __('titles.bill_sundry.list') }}</h5>
        </div>
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a href="#">
                            <i class="bi bi-people"></i> {{ __('breadcrumbs.dashboard') }}
                        </a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">{{ __('breadcrumbs.bill_sundry.index') }}
                    </li>
                </ol>
            </nav>
        </div>

    </div>
</div>
@canany(['bill_sundry.create', 'bill_sundry.print', 'bill_sundry.export'])
<div class="card mb-3 shadow-sm">
    <div class="card-body p-3">
        <div class="row align-items-center">

            <!-- Left side: Filters -->
            <div class="col-md-9 d-flex flex-wrap align-items-end gap-3">

            </div>

            <!-- Right side: Add button -->
            <div class="col-md-3 d-flex justify-content-md-end gap-2 mt-md-0 mt-2">
                @can('bill_sundry.create')
                <x-button :label="__('buttons.common.add')" icon="icon-base ti tabler-plus icon-sm" id="add_bill_sundry"
                    class="btn btn-primary btn-sm fw-bold" />
                @endcan
                @canany(['bill_sundry.print', 'bill_sundry.export', 'bill_sundry.csv'])
                <x-export-dropdown :permissions="['bill_sundry.print', 'bill_sundry.export', 'bill_sundry.csv']" label="Export"
                    :actions="[
                            [
                                'label' => 'Print',
                                'permission' => 'bill_sundry.print',
                                'id' => 'export_print_btn',
                                'format' => 'print',
                            ],
                            [
                                'label' => 'Excel',
                                'permission' => 'bill_sundry.export',
                                'id' => 'export_xlsx_btn',
                                'format' => 'xlsx',
                            ],
                        ]" />
                @endcanany
            </div>
        </div>
    </div>
</div>
@endcanany

{{-- Data Table --}}
<div class="card">
    <div class="card-datatable table-responsive pt-0">
        <table id="bill_sundry_table" class="table data-table">
            <thead>
                <tr>
                    <th class="text-nowrap">Sr No.</th>
                    <th>Action</th>
                    <th>Name</th>
                    <th>City</th>
                    <th class="text-nowrap">Parent Group</th>
                    <th class="text-nowrap">Opening Bal.(Dr)</th>
                    <th class="text-nowrap">Opening Bal.(Cr)</th>
                    <th class="text-nowrap">Type Of Dealer</th>
                    <th>STATUS</th>
                    <th class="text-nowrap">Created By</th>
                    <th class="text-nowrap">Updated By</th>
                </tr>
            </thead>
        </table>
    </div>
</div>

{{-- Modal Section --}}
<div id="bill_sundry_modal_section"></div>

@endsection