@extends('layouts/layoutMaster')
@section('title', __('titles.tax_category.page_title'))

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
@vite(['resources/js/master/tax-category.js'])
@stack('scripts')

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
<div class="card mb-3 shadow-sm">
   <div class="card-body p-3">
      <div class="row align-items-center">

         <!-- Left side: Filters -->
         <div class="col-md-9 d-flex flex-wrap align-items-end gap-3">

            <div class="col-12 col-sm-6 col-md-4 form-control-validation">
               {{-- <x-select2 id="taxCategoryFilter" name="tax_category_id" label="Tax Category"
                  placeholder="Select Tax Category" ajax-url="{{ route('lookup.taxCategories') }}" /> --}}
               @include('components.select2.tax_category', [
                  'id' => 'taxCategoryFilter',
                  'placeholder' => 'Choose Tax Category',
                  'value' => '',
              ])
            </div>

            <!-- Type Filter -->
            <div class="col-12 col-sm-6 col-md-4 form-control-validation">
               <label for="typeFilter" class="form-label fw-semibold mb-1">Status</label>
               <select id="typeFilter" class="select2 w-auto">
                  <option value="">All Types</option>
                  <option value="goods">Goods</option>
                  <option value="services">Services</option>
               </select>
            </div>

            <!-- Reset Button -->
            <div class="form-group d-flex gap-3 mb-0 align-items-start">
               <label class="form-label mb-1">&nbsp;</label>
               <button id="showFilters" class="btn btn-primary btn-sm fw-bold">
                  <i class="icon-base  ti tabler-filter icon-md me-1"></i>
                  Apply
               </button>

               <button id="resetFilters" class="btn btn-secondary btn-sm fw-bold">
                  <i class="icon-base ti tabler-refresh icon-md me-1"></i> Reset
               </button>


            </div>

         </div>

         <!-- Right side: Add button -->
         <div class="col-md-3 d-flex flex-column align-items-md-end align-items-start mt-2 mt-md-0">
            <label class="form-label fw-semibold mb-1">&nbsp;</label>
            <button class="btn btn-primary btn-sm fw-bold" type="button" id="addTaxCategory">
               <i class="icon-base ti tabler-plus icon-md me-1"></i> Add
            </button>
         </div>

      </div>
   </div>
</div>
<div class="card">
   <div class="card-datatable table-responsive pt-0 p-3">
      {{-- Data Table --}}
      <table id="taxCategoryTable" class="table data-table"></table>
   </div>
</div>
<div id="taxCategoryModalSection"></div>
@endsection