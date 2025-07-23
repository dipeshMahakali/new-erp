<!-- Company Modal -->
<div class="modal fade" id="shareProject" tabindex="-1" aria-hidden="true" data-bs-backdrop="static"
  data-bs-keyboard="false">
  <div class="modal-dialog modal-lg modal-dialog-top">
    <div class="modal-content p-4 mt-1">
      <div class="modal-body p-0">
        <div class="text-center mb-3">
          <h4 class="mb-1">Company List</h4>
        </div>
<div class="row align-items-center px-3 mb-3">
<div class="col-md-4 text-start">
  <label for="financialYear" class="form-label fw-semibold mb-1">Select Year</label>
  <select id="financialYear" class="form-select">
    <option value="2025-2026">2025-2026</option>
    <option value="2024-2025">2024-2025</option>
    <option value="2023-2024">2023-2024</option>
    <option value="2022-2023">2022-2023</option>
  </select>
</div>
</div>


<div class="mb-3 mx-4 mx-md-0">
<!-- Basic Bootstrap Table -->
<div class="card">
  <div class="p-3">
    <input type="text" id="companySearch" class="form-control" placeholder="Search Company (Press / to focus)">
  </div>
  <div class="table-responsive text-nowrap">
    <div class="table-responsive overflow-y-auto" style="max-height: 500px;">

<table class="table mb-0">
<thead>
  {{-- <tr>
                                      <th>Name</th>
                                    </tr> --}}
</thead>
<tbody id="companyList">
@forelse ($companies as $company)
<tr tabindex="0">
  <td>
    <span class="fw-medium" data-company-id="{{ $company['id'] }}">{{ $company['name'] }}</span>
  </td>
</tr>
@empty
<tr>
  <td colspan="1" class="text-center">
    <div class="alert alert-warning mb-0 py-2 fw-bold" role="alert">
      <i class="fas fa-exclamation-triangle me-2"></i>
      No companies found or you do not have access rights.
    </div>

  </td>
</tr>
@endforelse

</tbody>
</table>
</div>
</div>
</div>
        </div>

</div>
<div class="modal-footer">
  <a type="button" class="btn btn-primary btn-sm text-white" href="{{ route('company.index') }}"> <i
      class="menu-icon icon-base ti tabler-building-plus"></i> Create
    Company</a>
</div>
</div>
</div>