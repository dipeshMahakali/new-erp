@extends('layouts/layoutMaster')
@section('title', __('titles.account.page_title'))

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
   

    /* .erp-datatable td.numeric, .erp-datatable th.numeric {
      text-align: right;
      font-variant-numeric: tabular-nums;
    }

    .erp-actions {
      display:flex;
      gap:6px;
      justify-content: flex-end;
      align-items: center;
    }

    .erp-actions .btn-icon {
      display:inline-flex;
      align-items:center;
      justify-content:center;
      width:28px;
      height:28px;
      border-radius:6px;
      border:1px solid transparent;
      background:transparent;
      cursor:pointer;
    }

    .erp-actions .btn-icon:hover {
      background:#f1f5f9;
      border-color:#e2e8f0;
    }

    .badge {
      display:inline-block;
      padding:3px 8px;
      border-radius:999px;
      font-size:11px;
      font-weight:600;
      line-height:1;
    }

    .table-responsive {
      width:100%;
      overflow:auto;
      -webkit-overflow-scrolling:touch;
      border: 1px solid #e6eef6;
      border-radius:8px;
      background: #ffffff;
      padding:6px;
    }

    .erp-datatable.compact td { padding:5px 8px; font-size:12px; }

    @media print {
      .no-print, .dataTables_filter, .dataTables_length, .dataTables_info, .dataTables_paginate {
        display:none !important;
      }
      .erp-datatable { border:none; font-size:11px; }
      thead th { position:static; }
    } */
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
@vite(['resources/js/master/account.js'])
@endsection
@section('content')
<div class="container-fluid p-0 m-0 py-1">
    <div class="d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center">
            <h5 class="mb-1 fw-bold p-1 rounded ">{{ __('titles.account.list') }}</h5>
        </div>
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a href="#">
                            <i class="bi bi-people"></i> {{ __('breadcrumbs.dashboard') }}
                        </a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">{{ __('breadcrumbs.account.index') }}
                    </li>
                </ol>
            </nav>
        </div>

    </div>
</div>
@canany(['account.create', 'account.print', 'account.export'])
<div class="card mb-3 shadow-sm">
    <div class="card-body p-3">
        <div class="row align-items-center">

            <!-- Left side: Filters -->
            <div class="col-md-9 d-flex flex-wrap align-items-end gap-3">

            </div>

            <!-- Right side: Add button -->
            <div class="col-md-3 d-flex justify-content-md-end gap-2 mt-md-0 mt-2">
                @can('account.create')
                <x-button :label="__('buttons.common.add')" icon="icon-base ti tabler-plus icon-sm" id="add_account"
                    class="btn btn-primary btn-sm fw-bold" />
                @endcan
                @canany(['account.print', 'account.export', 'account.csv'])
                <x-export-dropdown :permissions="['account.print', 'account.export', 'account.csv']" label="Export"
                    :actions="[
                            [
                                'label' => 'Print',
                                'permission' => 'account.print',
                                'id' => 'export_print_btn',
                                'format' => 'print',
                            ],
                            [
                                'label' => 'Excel',
                                'permission' => 'account.export',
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
        <table id="account_table" class="erp-datatable compact display nowrap">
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
<div id="account_modal_section"></div>

@endsection