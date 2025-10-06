@extends('layouts/layoutMaster')
@section('title', __('titles.destination.page_title'))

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
@vite(['resources/js/master/destination.js'])
@stack('scripts')
@endsection


@section('content')
    <div class="container-fluid p-0 m-0 py-1">
        <div class="d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center">
                <h5 class="mb-1 fw-bold p-1 rounded ">{{ __('titles.destination.list') }}</h5>
            </div>
            <div>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item">
                            <a href="#">
                                <i class="bi bi-people"></i> {{ __('breadcrumbs.dashboard') }}
                            </a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">{{ __('breadcrumbs.destination.index') }}
                        </li>
                    </ol>
                </nav>
            </div>

        </div>
    </div>
    @canany(['destination.create', 'destination.print', 'destination.export'])
        <div class="card mb-3 shadow-sm">
            <div class="card-body p-3">
                <div class="row align-items-center">

                    <!-- Left side: Filters -->
                    <div class="col-md-9 d-flex flex-wrap align-items-end gap-3">

                    </div>

                    <!-- Right side: Add button -->
                    <div class="col-md-3 d-flex justify-content-md-end gap-2 mt-md-0 mt-2">
                        @can('destination.create')
                        <x-button :label="__('buttons.common.add')" icon="icon-base ti tabler-plus icon-sm" id="add_destination"
                            class="btn btn-primary btn-sm fw-bold" />
                        @endcan
                        @canany(['destination.print', 'destination.export', 'destination.csv'])
                            <x-export-dropdown
                                :permissions="['destination.print', 'destination.export']"
                                label="Export" :actions="[
                                                            [
                                                                'label' => 'Print',
                                                                'permission' => 'destination.print',
                                                                'id' => 'export_print_btn',
                                                                'format' => 'print',
                                                            ],
                                                            [
                                                                'label' => 'Excel',
                                                                'permission' => 'destination.export',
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
            <table id="destination_table" class="table data-table">
                <thead>
                    <tr>
                        <th class="text-nowrap">Sr No.</th>
                        <th>Action</th>
                        <th>Name</th>
                        <th>Contact Person Name </th>
                        <th>Email</th>                      
                        <th>KMS</th>
                        <th>Address One</th>
                        <th>Address two</th>
                        <th>country</th>                         
                        <th>state</th>
                        <th>city</th>
                        <th>district</th>                        
                        <th>taluka</th>
                        <th>postal code</th>
                        <th>Mobile Number</th>
                        <th>Phone Number</th>
                        <th>STATUS</th>
                        <th class="text-nowrap">Created By</th>
                        <th class="text-nowrap">Updated By</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>

    {{-- Modal Section --}}
    <div id="destination_modal_section"></div>

@endsection