@extends('layouts/layoutMaster')
@section('title', __('titles.role.page_title'))@section('vendor-style')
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
    @vite(['resources/js/master/role.js'])
    @stack('scripts')
@endsection


@section('content')
    <div class="container-fluid p-0 m-0 py-1">
        <div class="d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center">
                <h5 class="mb-1 fw-bold p-1 rounded ">{{ __('titles.role.list') }}</h5>
            </div>
            <div>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item">
                            <a href="#">
                                <i class="bi bi-people"></i> {{ __('breadcrumbs.dashboard') }}
                            </a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">{{ __('breadcrumbs.role.index') }}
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

                    </div>

                    <!-- Right side: Add button -->
                    <div class="col-md-3 d-flex justify-content-md-end gap-2 mt-md-0 mt-2">
                        @can('role.create')
                            <x-button :label="__('buttons.common.create_role')" icon="icon-base ti tabler-plus icon-sm" id="add_role"
                                class="btn btn-primary btn-sm fw-bold" />
                        @endcan                       
                    </div>
                </div>
            </div>
        </div>
  
    {{-- Data Table --}}
    <div class="card">
        <div class="card-datatable table-responsive pt-0">
            <table id="role_table" class="table data-table">
                <thead>
                    <tr>
                        <th class="text-nowrap">Sr No.</th>
                        <th>name</th>                                                                                   
                        <th>Action</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>

    {{-- Modal Section --}}
    <div id="role_modal_section"></div>

@endsection