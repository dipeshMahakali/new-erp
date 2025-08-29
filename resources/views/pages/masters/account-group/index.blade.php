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
<script>
    window.addEventListener("load", function () {
    if (typeof LaravelDataTables !== "undefined" && LaravelDataTables["account-group-table"]) {
        let table = window.accountGroupTable = LaravelDataTables["account-group-table"];

        // --- Load saved state ---
        const savedData = JSON.parse(localStorage.getItem('Account_Group')) || {};
        if (savedData.filter) {
         // console.log("call this");
         // console.log(savedData.filter.status);
         
            $('#statusFilter').val(savedData.filter.status).trigger('change');
            $('#typeFilter').val(savedData.filter.type).trigger('change');

            // Apply filters to DataTable
            table.column(4).search(savedData.filter.status);
            table.column(2).search(savedData.filter.type);
        }

        table.draw(); // apply searches

        // --- On filter change ---
        $('#statusFilter').on('change', function () {
            table.column(4).search(this.value).draw();
            saveState();
        });

        $('#typeFilter').on('change', function () {
            table.column(2).search(this.value).draw();
            saveState();
        });

        // --- Reset Filters ---
        $('#resetFilters').on('click', function () {
            $('#statusFilter').val('');
            $('#typeFilter').val('');
            localStorage.removeItem('Account_Group');
            table.search('').columns().search('').draw();
            location.reload();
        });

        // --- Save State Function ---
        function saveState() {
            const data = {
                filter: {
                    status: $('#statusFilter').val(),
                    type: $('#typeFilter').val(),
                }
            };
            localStorage.setItem('Account_Group', JSON.stringify(data));
        }
    } else {
        console.error("LaravelDataTables not ready yet");
    }
});


</script>


{{-- Load your custom JS --}}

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
<div class="card mb-3 shadow-sm">
    <div class="card-body p-3">
        <div class="row align-items-center">

            <!-- Left side: Filters -->
            <div class="col-md-9 d-flex flex-wrap align-items-end gap-3">

                <!-- Status Filter -->
                {{-- <div class="form-group d-flex flex-column mb-0">
           <label for="statusFilter" class="form-label fw-semibold mb-1">Status</label>
           <select id="statusFilter" class="form-select form-select-sm select2">
             <option value="">All Status</option>
             <option value="1">Active</option>
             <option value="0">Inactive</option>
           </select>
         </div> --}}

                <div class="col-12 col-sm-6 col-md-4 form-control-validation ">
                    {{-- <label for="statusFilter" class="form-label fw-semibold mb-1">Status</label>
                    <select id="statusFilter" class="form-select form-select-sm ">
                        <option value="">All Status</option>
                        <option value="1">Active</option>
                        <option value="0">Inactive</option>
                    </select> --}}

                    @include('components.select2.tax_category', [
                    'id' => 'taxCategoryFilter',
                    'name' => 'tax_category_id',
                    'placeholder' => 'Choose Tax Category'
                    ])

                </div>

                <!-- Type Filter -->
                <div class="col-12 col-sm-6 col-md-4 form-control-validation">
                    <label for="statusFilter" class="form-label fw-semibold mb-1">Status</label>
                    <select id="typeFilter" class="form-select form-select  ">
                        <option value="">All Types</option>
                        <option value="goods">Goods</option>
                        <option value="services">Services</option>
                    </select>
                </div>

                <!-- Reset Button -->
                <div class="form-group d-flex flex-column mb-0 align-items-start">
                    <label class="form-label mb-1">&nbsp;</label>
                    <button id="resetFilters" class="btn btn-secondary btn-sm">
                        <i class="icon-base ti tabler-refresh me-1"></i> Reset
                    </button>
                </div>

            </div>

            <!-- Right side: Add button -->
            <div class="col-md-3 d-flex flex-column align-items-md-end align-items-start mt-2 mt-md-0">
                <label class="form-label fw-semibold mb-1">&nbsp;</label>
                <button class="btn btn-primary btn-sm" type="button" id="addAccountGroup">
                    <i class="icon-base ti tabler-plus me-1"></i> Add
                </button>
            </div>

        </div>
    </div>
</div>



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