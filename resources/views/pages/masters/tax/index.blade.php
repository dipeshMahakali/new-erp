@extends('layouts/layoutMaster')
@section('title', 'Tax')

@section('vendor-style')
@vite([
'resources/assets/vendor/libs/datatables/datatable.min.css'
])
@endsection

<!-- Vendor Script -->
@section('vendor-script')
@vite(['resources/assets/vendor/libs/datatables/datatable.min.js'
])
@endsection

<!-- Page Script -->
@section('page-script')
@vite(['resources/js/master/tax.js'])
@endsection

@section('content')
<div class="card mb-2">
  <div>
    <div class="data-table-card-title text-center">
      <h5 class="bg-primary-subtle text-primary p-1 rounded-1 d-inline-block">Tax List</h5>
    </div>

  </div>
</div>
<div class="card">
  <div class="card-datatable table-responsive pt-0 p-3">
    <div class="mb-2" class="advance-search">
    </div>
    <table id="example" class="data-table table table-striped table-bordered table-hover">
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
    </table>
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
@endsection