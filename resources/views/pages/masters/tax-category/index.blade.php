@extends('layouts/layoutMaster')
@section('title', __('titles.tax_category.page_title'))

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

@section('style')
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
    @vite(['resources/js/master/tax-category.js'])
    @stack('scripts')



    {{-- {!! $dataTable->scripts() !!} --}}

    <script>
        //   document.addEventListener('DOMContentLoaded', function () {
        //     if (typeof LaravelDataTables !== "undefined" && LaravelDataTables["tax-categories-table"]) {

        //         // Get the actual DataTable instance
        //         let table = $('#tax-categories-table').DataTable(); 

        //         // Add classes to header cells
        //         $('#tax-categories-table thead th').eq(0).addClass('text-center no-wrap');
        //         $('#tax-categories-table thead th').eq(1).addClass('text-center no-wrap');
        //         $('#tax-categories-table thead th').eq(2).addClass('text-wrap lh-base');
        //         $('#tax-categories-table thead th:gt(2)').addClass('text-center'); // All other columns

        //         // Add classes to body cells whenever table is drawn
        //         table.on('draw', function () {
        //             $('#tax-categories-table tbody tr').each(function () {
        //                 $(this).find('td').eq(0).addClass('text-center no-wrap');
        //                 $(this).find('td').eq(1).addClass('text-center no-wrap');
        //                 $(this).find('td').eq(2).addClass('text-wrap lh-base');
        //                 $(this).find('td:gt(2)').addClass('text-center');
        //             });
        //         });

        //         // Trigger initial draw to apply classes to already loaded rows
        //         table.draw(false);
        //     }
        // });
    </script>

@endsection


@section('content')
    <div class="container-fluid p-0 m-0 py-1">
        <div class="d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center">
                <h5 class="mb-1 fw-bold p-1 rounded ">{{ __('titles.tax_category.list') }}</h5>
            </div>
            <div>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item">
                            <a href="#">
                                <i class="bi bi-people"></i> {{ __('breadcrumbs.dashboard') }}
                            </a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">{{ __('breadcrumbs.tax_category.index') }}
                        </li>
                    </ol>
                </nav>
            </div>

        </div>
    </div>
    @canany(['tax_categories.create', 'tax_categories.print', 'tax_categories.export', 'tax_categories.csv'])
        <div class="card mb-3 shadow-sm">
            <div class="card-body p-3">
                <div class="row align-items-center">

                    <!-- Left side: Filters -->
                    <div class="col-md-9 d-flex flex-wrap align-items-end gap-3">

                    </div>

                    <!-- Right side: Add button -->
                    <div class="col-md-3 d-flex justify-content-md-end gap-2 mt-md-0 mt-2">
                        @can('tax_categories.create')
                            <x-button :label="__('buttons.common.add')" icon="icon-base ti tabler-plus icon-sm" id="addTaxCategory"
                                class="btn btn-primary btn-sm" />
                        @endcan
                        @canany(['tax_categories.print', 'tax_categories.export', 'tax_categories.csv'])
                            <x-export-dropdown :permissions="['tax_categories.print', 'tax_categories.export', 'tax_categories.csv']" label="Export" :actions="[
                                [
                                    'label' => 'Print',
                                    'permission' => 'tax_categories.print',
                                    'id' => 'exportPrintBtn',
                                    'format' => 'print',
                                ],
                                [
                                    'label' => 'Excel',
                                    'permission' => 'tax_categories.export',
                                    'id' => 'exportXlsxBtn',
                                    'format' => 'xlsx',
                                ],
                                [
                                    'label' => 'CSV',
                                    'permission' => 'tax_categories.csv',
                                    'id' => 'exportCsvBtn',
                                    'format' => 'csv',
                                ],
                            ]" />
                        @endcanany
                    </div>
                </div>
            </div>
        </div>
    @endcanany
    <div class="card">
        <div class="card-datatable table-responsive pt-0 p-3">
            {{-- Data Table --}}
            <table id="taxCategoryTable" class="table data-table table-bordered">
                <thead>
                    <tr>
                        <th class="text-nowrap">Sr No.</th>
                        <th>Action</th>
                        <th>Name</th>
                        <th>Type</th>
                        <th>IGST</th>
                        <th>CGST</th>
                        <th>SGST</th>
                        <th class="text-nowrap">Created By</th>
                        <th class="text-nowrap">Updated By</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
    <div id="taxCategoryModalSection"></div>
@endsection
