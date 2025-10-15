@extends('layouts/layoutMaster')
@section('title', __('titles.user.page_title'))@section('vendor-style')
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
@vite(['resources/js/master/user.js'])
@stack('scripts')
@endsection


@section('content')
<div class="p-2 container">
    <div class="p-0 m-0 py-1 mb-3">
        <div class="d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center">
                <h5 class="mb-1 fw-bold p-1 rounded ">{{ __('titles.user.list') }}</h5>
            </div>
            <div>
                <a href="{{ route('company-selection.index') }}"
                    class="btn btn-sm fw-bold btn-info waves-effect waves-light"><span
                        class="tf-icons icon-base ti tabler-login scaleX-n1-rtl me-md-1"></span><span
                        class="d-none d-md-block">Back Company List</span></a>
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
                    {{-- @can('user.create') --}}
                    <x-button :label="__('buttons.common.add')" icon="icon-base ti tabler-plus icon-sm"
                        id="add_user" class="btn btn-primary btn-sm fw-bold" />
                    {{-- @endcan --}}
                </div>
            </div>
        </div>
    </div>

    {{-- Data Table --}}
    <div class="card">
        <div class="card-datatable table-responsive pt-0">
            <table id="user_table" class="erp-datatable">
                <thead>
                    <tr>
                        <th class="text-nowrap">Sr No.</th>
                        <th class="text-center">Action</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>User Name</th>
                        <th>Status</th>
                        <th class="text-nowrap">Created By</th>
                        <th class="text-nowrap">Updated By</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>

    {{-- Modal Section --}}
    <div id="user_modal_section"></div>
</div>

@endsection