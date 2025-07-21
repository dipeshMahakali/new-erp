{{-- <div class="modal fade" id="selectCompanyModal" tabindex="-1" aria-hidden="true" >
  <div class="modal-dialog modal-dialog-centered modal-simple">
    <div class="modal-content">
      <div class="modal-body">
        <h5 class="modal-title fw-bold">Select Company & Financial Year</h5>
        <button type="button" class="btn-close btn-pinned" data-bs-dismiss="modal" aria-label="Close"></button>
        <div class="text-center mb-6">


        </div>
      </div>
    </div>
  </div> --}}

<div class="modal fade" id="selectCompanyModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content p-4">

      <div class="modal-header border-bottom-0">
        <h5 class="modal-title fw-bold">Select Company & Financial Year</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <div class="modal-body">
        <div class="mb-4">
          <label for="companyList" class="form-label fw-semibold">Choose a Company</label>
          <ul class="list-group" id="companyList" tabindex="0">
            <li class="list-group-item d-flex justify-content-between align-items-center company-item"
              data-company-id="1">
              <div>
                <strong>Shree Mahakali Agro Feed Pvt Ltd</strong><br>
                <small class="text-muted">CIN: U01111GJ2020PTC123456</small>
              </div>
              <i class="ti ti-chevron-right fs-5 text-primary"></i>
            </li>
            <li class="list-group-item d-flex justify-content-between align-items-center company-item"
              data-company-id="2">
              <div>
                <strong>Vardhaman Traders</strong><br>
                <small class="text-muted">CIN: U51909MH2018PTC987654</small>
              </div>
              <i class="ti ti-chevron-right fs-5 text-primary"></i>
            </li>
            <li class="list-group-item d-flex justify-content-between align-items-center company-item"
              data-company-id="3">
              <div>
                <strong>Ganpati Industries</strong><br>
                <small class="text-muted">CIN: U24231RJ2021PTC078901</small>
              </div>
              <i class="ti ti-chevron-right fs-5 text-primary"></i>
            </li>
            <li class="list-group-item d-flex justify-content-between align-items-center company-item"
              data-company-id="4">
              <div>
                <strong>Apollo Healthcare Ltd.</strong><br>
                <small class="text-muted">CIN: L85110KA1983PLC005393</small>
              </div>
              <i class="ti ti-chevron-right fs-5 text-primary"></i>
            </li>
          </ul>
        </div>

        <div class="mb-3">
          <label for="yearSelect" class="form-label fw-semibold">Select Financial Year</label>
          <select class="form-select" id="yearSelect" tabindex="0">
            <option selected disabled>-- Select Financial Year --</option>
            <option value="2025-2026">2025 - 2026</option>
            <option value="2024-2025">2024 - 2025</option>
            <option value="2023-2024">2023 - 2024</option>
            <option value="2022-2023">2022 - 2023</option>
            <option value="2021-2022">2021 - 2022</option>
          </select>
        </div>

        <div class="d-grid mt-4">
          <button class="btn btn-primary" id="confirmSelectionBtn">Confirm Selection</button>
        </div>
      </div>

    </div>
  </div>
</div>