@extends('layouts/layoutMaster')
@section('title', __('titles.tax_category.page_title'))

@section('vendor-style')
@vite([
//select2
'resources/assets/vendor/libs/select2/select2.scss',
//sweetalert2
'resources/assets/vendor/libs/sweetalert2/sweetalert2.scss',
//datatables
'resources/assets/vendor/libs/datatables/datatable.min.css',
'resources/assets/vendor/libs/datatables/buttons.datatable.css',
//form validation
'resources/assets/vendor/libs/@form-validation/form-validation.scss'
])
@endsection

<!-- Vendor Script -->
@section('vendor-script')
@vite([
//select2
'resources/assets/vendor/libs/select2/select2.js',
//datatables
'resources/assets/vendor/libs/datatables/datatable.min.js',
'resources/assets/vendor/libs/datatables/datatable.buttons.js',
'resources/assets/vendor/libs/datatables/buttons.datatable.js',
'resources/assets/vendor/libs/datatables/buttons.print.min.js',
// 'resources/assets/vendor/libs/datatables/buttons.html5.min.js',
//form validation
'resources/assets/vendor/libs/@form-validation/popular.js',
'resources/assets/vendor/libs/@form-validation/bootstrap5.js',
'resources/assets/vendor/libs/@form-validation/auto-focus.js',
//sweetalert2
"resources/assets/vendor/libs/sweetalert2/sweetalert2.js"
])
@endsection

@section('page-script')
@vite(['resources/js/master/tax-category.js'])
@stack('scripts')
{!! $dataTable->scripts() !!}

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
               <li class="breadcrumb-item active" aria-current="page">{{ __('breadcrumbs.tax_category.index') }}</li>
            </ol>
         </nav>
      </div>

   </div>
</div>
@canany(['tax_categories.create'])
<div class="card mb-3 shadow-sm">
   <div class="card-body p-3">
      <div class="row align-items-center">

         <!-- Left side: Filters -->
         <div class="col-md-9 d-flex flex-wrap align-items-end gap-3">

         </div>

         <!-- Right side: Add button -->
         @can('tax_categories.create')
         <div class="col-md-3 d-flex flex-column align-items-md-end align-items-start  mt-md-0">
            <label class="form-label fw-semibold mb-1">&nbsp;</label>
            <button class="btn btn-primary btn-sm fw-bold" type="button" id="addTaxCategory">
               <i class="icon-base ti tabler-plus icon-md me-1"></i> Add
            </button>
         </div>
         <div class="col-md-3 d-flex flex-column align-items-md-end align-items-start  mt-md-0">
            <div class="dropdown">
               <button class="btn btn-primary dropdown-toggle" type="button" id="exportButton" data-bs-toggle="dropdown" aria-expanded="false">
                 Export
               </button>
               <ul class="dropdown-menu" aria-labelledby="exportButton">
                 <li><a class="dropdown-item" href="#" id="printBtn">Print</a></li>
                 <li><a class="dropdown-item" href="#" id="csvBtn">CSV</a></li>
                 <li><a class="dropdown-item" href="#" id="excelBtn">Excel</a></li>
                 <li><a class="dropdown-item" href="#" id="pdfBtn">PDF</a></li>
                 <li><a class="dropdown-item" href="#" id="copyBtn">Copy</a></li>
               </ul>
             </div>
             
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
      {{-- Data Table --}}
      {{-- <table id="taxCategoryTable" class="table data-table"></table> --}}
      {!! $dataTable->table(['id' => 'tax-categories-table', 'class' => 'table data-table
      '])
      !!}
   </div>
</div>
<div id="taxCategoryModalSection"></div>
@endsection