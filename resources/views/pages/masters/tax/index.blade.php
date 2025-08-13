@extends('layouts/layoutMaster')
@section('title', 'Tax')

@section('vendor-style')
@vite([
'resources/assets/vendor/libs/datatables/datatable.min.css','resources/assets/vendor/libs/select2/select2.scss'
])
@endsection

<!-- Vendor Script -->
@section('vendor-script')
@vite(['resources/assets/vendor/libs/datatables/datatable.min.js'
,'resources/assets/vendor/libs/select2/select2.js'
])
@endsection

<!-- Page Script -->
@section('page-script')
@vite(['resources/js/master/tax.js'])
@endsection

@section('content')
<div class="container-fluid p-0 m-0 py-1">
  <div class="d-flex justify-content-between align-items-center">
<div class="d-flex align-items-center">
  <h5 class="mb-1 fw-bold p-1 rounded ">Tax Category List</h5>
</div>
<div>
<nav aria-label="breadcrumb">
<ol class="breadcrumb mb-0">
  <li class="breadcrumb-item">
    <a href="#">
      <i class="bi bi-people"></i> Home
    </a>
  </li>
<li class="breadcrumb-item active" aria-current="page">Tax Category</li>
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
<input type="text" id="printName" name="print_name" class="form-control enter-input" placeholder="Print Company Name" />
      </form>

      <!-- Button -->
<div class="col-auto ms-auto mt-2 mt-sm-0 text-sm-start text-md-start text-center">
  {{-- <button type="button" class="btn btn-sm btn-primary fw-bold open-master-modal" data-type="tax-category"
          data-action="create">
          Add Tax Category
        </button> --}}
<button class="btn add-new btn-primary btn-sm open-master-modal" type="button" data-type="tax-category"
  data-action="create"><span><span class="d-flex align-items-center gap-2"><i
        class="icon-base ti tabler-plus icon-xs"></i> <span
        class="d-none d-sm-inline-block fw-bold">Add</span></span></span></button>
      </div>
</div>
  </div>
</div>

<div class="card">
  <div class="card-datatable table-responsive pt-0 p-3">
    <div class="mb-2" class="advance-search">
    </div>
{{-- <table id="example" class="data-table table table-striped table-bordered table-hover">
      <thead>
        <tr>
          <th class="bg-primary-subtle text-primary bor">Sr No</th>
          <th class="bg-primary-subtle text-primary bor">Name</th>
          <th class="bg-primary-subtle text-primary bor">Position</th>
          <th class="bg-primary-subtle text-primary bor">Office</th>
          <th class="bg-primary-subtle text-primary bor">Age</th>
          <th class="bg-primary-subtle text-primary bor">Start date</th>
          <th class="bg-primary-subtle text-primary bor">Salary</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>1</td>
          <td>Tiger Nixon</td>
          <td>System Architect</td>
          <td>Edinburgh</td>
          <td>61</td>
          <td>2011-04-25</td>
          <td>$320,800</td>
        </tr>
        <tr>
          <td>2</td>
          <td>Garrett Winters</td>
          <td>Accountant</td>
          <td>Tokyo</td>
          <td>63</td>
          <td>2011-07-25</td>
          <td>$170,750</td>
        </tr>
        <tr>
          <td>3</td>
          <td>Ashton Cox</td>
          <td>Junior Technical Author</td>
          <td>San Francisco</td>
          <td>66</td>
          <td>2009-01-12</td>
          <td>$86,000</td>
        </tr>
        <tr>
          <td>4</td>
          <td>Cedric Kelly</td>
          <td>Senior Javascript Developer</td>
          <td>Edinburgh</td>
          <td>22</td>
          <td>2012-03-29</td>
          <td>$433,060</td>
        </tr>
        <tr>
          <td>5</td>
          <td>Airi Satou</td>
          <td>Accountant</td>
          <td>Tokyo</td>
          <td>33</td>
          <td>2008-11-28</td>
          <td>$162,700</td>
        </tr>
      </tbody>
</table> --}}
<table id="example" class="data-table table table-striped table-bordered table-hover" style="width:100%">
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
<div id="masterModalBody"></div>
    {{-- <table class="datatables-basic table">
      <thead>
        <tr>
          <th></th>
          <th></th>
          <th>id</th>
          <th>Name</th>
          <th>Email</th>
          <th>Date</th>
          <th>Salary</th>
          <th>Status</th>
          <th>Action</th>
        </tr>
      </thead>
    </table> --}}
  </div>
</div>
{{-- @include('pages.partials.master-modal') --}}
@endsection