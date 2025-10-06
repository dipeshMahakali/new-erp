@extends('layouts.layoutMaster')
@section('title', __('titles.dairy_parameter.page_title'))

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
//spinner
// 'resources/assets/vendor/libs/spinkit/spinkit.scss', 'resources/assets/vendor/libs/notiflix/notiflix.scss'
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
//spinner
// 'resources/assets/vendor/libs/notiflix/notiflix.js'
])
@endsection

@section('page-script')
@vite(['resources/js/master/dairy-parameter.js'])
@stack('scripts')
@endsection


@section('content')
<div class="container-fluid p-0 m-0 py-1">
    <div class="d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center">
            <h5 class="mb-1 fw-bold p-1 rounded ">{{ __('titles.dairy_parameter.list') }}</h5>
        </div>
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a href="#">
                            <i class="bi bi-people"></i> {{ __('breadcrumbs.dashboard') }}
                        </a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">{{ __('breadcrumbs.dairy_parameter.index') }}
                    </li>
                </ol>
            </nav>
        </div>

    </div>
</div>
@canany(['dairy_parameter.create', 'dairy_parameter.print', 'dairy_parameter.export'])
<div class="card mb-3 shadow-sm">
    <div class="card-body p-3">
        <div class="row align-items-center">

            <!-- Left side: Filters -->
            <div class="col-md-9 d-flex flex-wrap align-items-end gap-3">

            </div>

            <!-- Right side: Add button -->
            <div class="col-md-3 d-flex justify-content-md-end gap-2 mt-md-0 mt-2">
                @can('dairy_parameter.create')
                <x-button :label="__('buttons.common.add')" icon="icon-base ti tabler-plus icon-sm" id="add_dairy_parameter"
                    class="btn btn-primary btn-sm fw-bold" />
                @endcan
                @canany(['dairy_parameter.print', 'dairy_parameter.export', 'dairy_parameter.csv'])
                <x-export-dropdown
                    :permissions="['dairy_parameter.print', 'dairy_parameter.export']"
                    label="Export" :actions="[
                                  [
                                      'label' => 'Print',
                                      'permission' => 'dairy_parameter.print',
                                      'id' => 'export_print_btn',
                                      'format' => 'print',
                                  ],
                                  [
                                      'label' => 'Excel',
                                      'permission' => 'dairy_parameter.export',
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
        <table id="dairy_parameter_table" class="table data-table">
            <thead>
                <tr>
                    <th class="text-nowrap">Sr No.</th>
                    <th>Action</th>
                    <th>Condition</th>
                    <th>Element</th>
                    <th>Guarantee</th>
                    <!-- <th>From</th>
                    <th>To</th>
                    <th>Difference</th>
                    <th>Rebate</th>
                    <th>Premium</th> -->
                    <th>STATUS</th>
                    <th class="text-nowrap">Created By</th>
                    <th class="text-nowrap">Updated By</th>
                </tr>
            </thead>
        </table>
    </div>
</div>

{{-- Modal Section --}}
<div id="dairy_parameter_modal_section"></div>

@endsection