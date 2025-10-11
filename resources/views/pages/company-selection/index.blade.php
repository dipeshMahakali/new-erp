@extends('administrator-layout.app')
@section('administrator-layout-content')
    <div class="main-content">
        <div class="company-card">
            <div class="card-header-custom">
                <h2 class="card-title-custom">
                    <i class="fas fa-list-alt"></i> Available ERP Companies
                </h2>
            </div>

            <div class="search-container">
                <input type="text" class="search-input" id="searchInput"
                    placeholder="Search company by Name or Code (e.g., COMP0101, 101)">
            </div>

            <div class="company-list-container" id="companyList">
                @php use Illuminate\Support\Str; @endphp
                @if ($companies->isEmpty())
                    <div class="empty-state text-center p-4 bg-light rounded">
                        <i class="fas fa-search fa-2x mb-2 text-muted"></i>
                        <p class="mb-0 fw-medium">No companies are available, or your account does not have access rights.</p>
                        <p class="mt-1 text-muted">Try refining your search terms.</p>
                    </div>

                @else
                    @foreach ($companies as $company)
                        <div class="company-item" data-company-id="{{ $company->uuid }}"
                            data-company-name="{{ $company->name }}" data-company-code="{{ $company->code }}">
                            <div class="company-item-left">
                                <div class="company-icon"><i class="fas fa-warehouse"></i></div>
                                <div class="company-details">
                                    <div class="company-name">{{ $company->name }}</div>
                                    <div class="company-code">Code: {{ $company->code }}</div>
                                </div>
                            </div>
                            <span class="year-badge">{{ $company->financialYears->count() }}
                                {{ Str::plural('Year', $company->financialYears->count()) }}</span>
                        </div>
                    @endforeach
                @endif
            </div>

            <div class="card-footer-custom">
                <div class="keyboard-hint">
                    Use <strong>↑↓</strong> arrow keys to navigate • <strong>Enter</strong> to select
                </div>
                <button class="btn-create" id="create_new_company" onclick="createNewCompany()">
                    <i class="fas fa-plus-circle"></i>
                    {{ __('buttons.company.create') }}
                </button>

            </div>
        </div>
    </div>
@endsection

@section('administrator-layout-script')
@vite(['resources/assets/vendor/libs/jquery/jquery.js'])
    <script>
        function createNewCompany(){
            location.href = '{{ route('companies.index') }}';
        }
        const searchInput = document.getElementById('searchInput');
        const companyListContainer = document.getElementById('companyList');
        let visibleItems = [];
        let selectedIndex = -1;

        function updateVisibleItems() {
            visibleItems = Array.from(companyListContainer.querySelectorAll('.company-item'));
        }

        // Filter companies by name/code in JS
        function filterCompanies() {
            const searchTerm = searchInput.value.toLowerCase();
            visibleItems.forEach(item => {
                const name = item.dataset.companyName.toLowerCase();
                const code = item.dataset.companyCode.toLowerCase();
                if (name.includes(searchTerm) || code.includes(searchTerm) || item.dataset.companyId.includes(
                        searchTerm)) {
                    item.style.display = 'flex';
                } else {
                    item.style.display = 'none';
                }
            });
            selectedIndex = visibleItems.findIndex(i => i.style.display !== 'none');
            highlightSelection(selectedIndex);
        }

        // Highlight selected item
        function highlightSelection(index) {
            visibleItems.forEach(item => item.classList.remove('selected'));
            if (index >= 0 && visibleItems[index] && visibleItems[index].style.display !== 'none') {
                visibleItems[index].classList.add('selected');
                visibleItems[index].scrollIntoView({
                    behavior: 'smooth',
                    block: 'nearest'
                });
            }
        }

        // function selectCompany(item) {
        //     alert(`ERP Login Success! Navigating to dashboard for: ${item.dataset.companyName} (Code: ${item.dataset.companyCode})`);
        //     // window.location.href = `/dashboard?company=${item.dataset.companyCode}`;
        // }

       function selectCompany(item) {
        const companyId = $(item).data('company-id');

        $.ajax({
            type: 'POST',
            url: "{{ route('company-selection.store') }}",
            data: {
                company_id: companyId,
                _token: "{{ csrf_token() }}"  // <-- Add CSRF token here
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


        // --- EVENTS ---
        window.addEventListener('load', () => {
            updateVisibleItems();
            searchInput.focus();
        });

        searchInput.addEventListener('input', filterCompanies);

        document.addEventListener('keydown', (e) => {
            const visibleFiltered = visibleItems.filter(i => i.style.display !== 'none');
            if (visibleFiltered.length === 0) return;

            if (e.key === 'ArrowDown') {
                e.preventDefault();
                selectedIndex = (selectedIndex + 1) % visibleFiltered.length;
                highlightSelection(selectedIndex);
            }
            if (e.key === 'ArrowUp') {
                e.preventDefault();
                selectedIndex = (selectedIndex - 1 + visibleFiltered.length) % visibleFiltered.length;
                highlightSelection(selectedIndex);
            }
            if (e.key === 'Enter' && selectedIndex >= 0) {
                e.preventDefault();
                selectCompany(visibleFiltered[selectedIndex]);
            }
            if (e.key === '/' && document.activeElement !== searchInput) {
                e.preventDefault();
                searchInput.focus();
            }
        });

        // Mouse hover selection
        companyListContainer.addEventListener('mouseover', e => {
            const item = e.target.closest('.company-item');
            if (item && item.style.display !== 'none') {
                selectedIndex = visibleItems.indexOf(item);
                highlightSelection(selectedIndex);
            }
        });
        companyListContainer.addEventListener('click', e => {
            const item = e.target.closest('.company-item');
            if (item) selectCompany(item);
        });
    </script>
@endsection
