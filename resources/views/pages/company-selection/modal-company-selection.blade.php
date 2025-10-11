<!-- Company Modal -->
<div class="modal fade" id="selectCompanyModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static"
    data-bs-keyboard="false">
    <div class="modal-dialog modal-lg modal-dialog-top">
        <div class="modal-content p-4 mt-1">
            <div class="modal-body p-0">
                <div class="text-center mb-3">
                    <h5 class="mb-1 bg-primary-subtle p-1 rounded-2 text-muted font-monospace fw-bold">
                        {{ __('titles.company_selection.list') }}</h5>
                </div>

                <div class="mb-3 mx-4 mx-md-0">
                    <!-- Basic Bootstrap Table -->
                    <div class="card">
                        <div class="p-3">
                            <input type="text" id="companySearch" class="form-control" autocomplete="off"
                                placeholder="Search Company (Press / to focus)">
                        </div>
                        <div class="table-responsive text-nowrap">
                            <div class="table-responsive overflow-y-auto" style="max-height: 350px;">

                                <table class="table mb-0">
                                    <thead>
                                    </thead>
                                    @php use Illuminate\Support\Str; @endphp
                                    <tbody id="companyList">
                                        @forelse ($companies as $index => $company)
                                            <tr tabindex="0" style="cursor: pointer;"
                                                data-company-id="{{ $company->uuid }}">
                                                <!-- Index Column -->
                                                <td class="text-center align-middle fw-bold p-2" style="width: 30px;">
                                                    {{ $index + 1 }}
                                                </td>
                                                <!-- Company Name Column -->
                                                <td class="p-2 align-middle">
                                                    <span class="fw-bold text-dark font-monospace text-capitalize">
                                                        {{ $company->name }}
                                                    </span>
                                                    <span class="badge bg-primary ms-2 float-end">
                                                        {{ $company->financialYears->count() }}
                                                        {{ Str::plural('Year', $company->financialYears->count()) }}
                                                    </span>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="1" class="text-center">
                                                    <div class="alert alert-warning mb-0 py-2 fw-bold" role="alert">
                                                        <i class="fas fa-exclamation-triangle me-2"></i>
                                                        {{ __('messages.company_selection.no_company') }}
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
            <div class="modal-footer mt-5" id="selectCompanyModalFooter">
                <a type="button" class="btn btn-primary btn-sm text-white fw-bold"
                    href="{{ route('companies.index') }}"> <i class="menu-icon icon-base ti tabler-building-plus"></i>
                    {{ __('buttons.common.create') }}</a>
            </div>
        </div>
    </div>
</div>

<script>
    function setCompanySession(companyId) {
        $.ajax({
            type: 'POST',
            url: setActiveCompany,
            data: {
                company_id: companyId,
            },
            success: function(response) {
                console.log(response);

                if (response.success === true) {
                // Update localStorage so other tabs detect it
                localStorage.setItem('active_company_id', response.data.company_id);

                // Redirect or reload current page
                window.location.href = response.data.url;
            }
            },
            error: function(xhr) {
                console.log('Session could not be set.');
            }
        });
    }
</script>
