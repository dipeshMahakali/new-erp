@extends('layouts/layoutMaster')
@section('title', __('titles.tax_category.page_title'))



@section('vendor-style')
@vite([
'resources/assets/vendor/libs/datatables/datatable.min.css','resources/assets/vendor/libs/select2/select2.scss',
'resources/assets/vendor/libs/@form-validation/form-validation.scss'
])
@endsection

<!-- Vendor Script -->
@section('vendor-script')
@vite(['resources/assets/vendor/libs/datatables/datatable.min.js'
,'resources/assets/vendor/libs/select2/select2.js',
'resources/assets/vendor/libs/@form-validation/popular.js',
'resources/assets/vendor/libs/@form-validation/bootstrap5.js',

'resources/assets/vendor/libs/@form-validation/auto-focus.js',
])
@endsection

<!-- Page Script -->
@section('page-script')
@vite(['resources/js/master/tax-category.js'])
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
<div class="card mb-1">
  <div class="data-table-card-title">
    <div class="row p-2 align-items-center">
      <form class="col-12 col-sm-4 col-md-2">
        <!-- Input field -->
        <label class="form-label" for="printName">Print Name</label>
        <input type="text" id="printName" name="print_name" class="form-control enter-input"
          placeholder="Print Company Name" />
      </form>

      <!-- Button -->
      <div class="col-auto ms-auto mt-2 mt-sm-0 text-sm-start text-md-start text-center">
        <button class="btn add-new btn-primary btn-sm open-master-modal" type="button" id="addTaxCategory"><span class="d-flex align-items-center gap-2"><i
                class="icon-base ti tabler-plus icon-xs"></i> <span
                class="d-none d-sm-inline-block fw-bold">{{ __('buttons.common.add') }}</span></span></span>
        </button>
      </div>
    </div>
  </div>
</div>

<div class="card">
  <div class="card-datatable table-responsive pt-0 p-3">
    <div class="mb-2" class="advance-search">
    </div>
    <table id="taxCategoryTable" class="data-table table table-striped table-bordered table-hover" style="width:100%">
      <thead>
        <tr>
          <th>Sr No</th>
          <th>Name</th>
          <th>Position</th>
          <th>Office</th>
          <th>Age</th>
          <th>Start date</th>
          <th>Salary</th>
          <th>Actions</th>
        </tr>
      </thead>
    </table>
  </div>
</div>
<div id="taxCategoryModalSection"></div>
{{-- @include('_partials._modals.master.modal-tax-category') --}}
@endsection