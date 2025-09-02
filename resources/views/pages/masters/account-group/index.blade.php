@extends('layouts/layoutMaster')
@section('title', __('titles.account_group.page_title'))

@section('vendor-style')
@vite(['resources/assets/vendor/libs/select2/select2.scss',
'resources/assets/vendor/libs/sweetalert2/sweetalert2.scss',
'resources/assets/vendor/libs/datatables/datatable.min.css','resources/assets/vendor/libs/@form-validation/form-validation.scss'
])
@endsection

<!-- Vendor Script -->
@section('vendor-script')
@vite(['resources/assets/vendor/libs/select2/select2.js','resources/assets/vendor/libs/datatables/datatable.min.js','resources/assets/vendor/libs/@form-validation/popular.js','resources/assets/vendor/libs/@form-validation/bootstrap5.js','resources/assets/vendor/libs/@form-validation/auto-focus.js',"resources/assets/vendor/libs/sweetalert2/sweetalert2.js"
])
@endsection

@section('page-script')
@vite(['resources/js/master/account-group.js'])
{!! $dataTable->scripts() !!}
@endsection


@section('content')
<div class="container-fluid p-0 m-0 py-1">
    <div class="d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center">
            <h5 class="mb-1 fw-bold p-1 rounded ">{{ __('titles.account_group.list') }}</h5>
        </div>
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a href="#">
                            <i class="bi bi-people"></i> {{ __('breadcrumbs.dashboard') }}
                        </a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">{{ __('breadcrumbs.account_group.index') }}
                    </li>
                </ol>
            </nav>
        </div>

    </div>
</div>
@canany(['account_groups.create'])
<div class="card mb-3 shadow-sm">
    <div class="card-body p-3">
        <div class="row align-items-center">

            <!-- Left side: Filters -->
            <div class="col-md-9 d-flex flex-wrap align-items-end gap-3">


            </div>

            <!-- Right side: Add button -->
            @can('account_groups.create')
            <div class="col-md-3 d-flex flex-column align-items-md-end align-items-start mt-2 mt-md-0">
                <label class="form-label fw-semibold mb-1">&nbsp;</label>
                <button class="btn btn-primary btn-sm" type="button" id="addAccountGroup">
                    <i class="icon-base ti tabler-plus me-1"></i> Add
                </button>
            </div>
            @endcan

        </div>
    </div>
</div>
@endcanany


<div class="card">
    <div class="card-datatable table-responsive pt-0 p-3">
        <div class="mb-2" class="advance-search">
        </div>
        {!! $dataTable->table(['id' => 'account-group-table', 'class' => 'table data-table
        '])
        !!}
    </div>
</div>
<div id="accountGroupModalSection"></div>
@endsection