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
            <div class="company-item" data-company-id="{{ $company->uuid }}" data-company-name="{{ $company->name }}"
                data-company-code="{{ $company->code }}">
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
<script>
    function createNewCompany() {
        location.href = '{{ route('companies.index') }}';
    }

    const searchInput = document.getElementById('searchInput');
    const companyListContainer = document.getElementById('companyList');
    let visibleItems = [];
    let selectedIndex = -1;

    // Update visible items list
    function updateVisibleItems() {
        visibleItems = Array.from(companyListContainer.querySelectorAll('.company-item'));
    }

    // Filter companies by name/code/id
    function filterCompanies() {
        const searchTerm = searchInput.value.toLowerCase().trim();
        visibleItems.forEach(item => {
            const name = item.dataset.companyName?.toLowerCase() || '';
            const code = item.dataset.companyCode?.toLowerCase() || '';
            const id = item.dataset.companyId?.toLowerCase() || '';

            if (name.includes(searchTerm) || code.includes(searchTerm) || id.includes(searchTerm)) {
                item.style.display = 'flex';
            } else {
                item.style.display = 'none';
            }
        });

        // Update visibleFiltered list right after filtering
        const visibleFiltered = visibleItems.filter(i => i.style.display !== 'none');
        selectedIndex = visibleFiltered.length > 0 ? 0 : -1;
        highlightSelection(selectedIndex);
    }

    // Highlight selected item
    function highlightSelection(index) {
        visibleItems.forEach(item => item.classList.remove('selected'));
        const visibleFiltered = visibleItems.filter(i => i.style.display !== 'none');
        if (index >= 0 && visibleFiltered[index]) {
            visibleFiltered[index].classList.add('selected');
            visibleFiltered[index].scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }
    }

    // Select company function
    function selectCompany(item) {
        const companyId = item.dataset.companyId; // <-- use pure JS dataset for consistency
        if (!companyId) {
            Swal.fire({
                icon: 'error',
                title: 'Invalid Selection',
                text: 'Selected company does not have a valid ID.'
            });
            return;
        }

        Swal.fire({
            title: 'Selecting company...',
            text: 'Please wait while we set up your company session.',
            allowOutsideClick: false,
            allowEscapeKey: false,
            didOpen: () => Swal.showLoading()
        });

        $.ajax({
            type: 'POST',
            url: "{{ route('company-selection.store') }}",
            data: {
                company_id: companyId,
                _token: "{{ csrf_token() }}"
            },
            success: function (response) {
                Swal.close();
                    
                if (response.success === true) {
                    localStorage.setItem('active_company_id', response.data.uuid);
                    localStorage.setItem('user_url', response.data.url);
                    

                    // Swal.fire({
                    //     icon: 'success',
                    //     title: 'Company Selected',
                    //     text: 'You are being redirected...',
                    //     timer: 1500,
                    //     showConfirmButton: false
                    // });
                    window.location.href = response.data.url
                    // setTimeout(() => window.location.href = response.data.url, 1500);
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Selection Failed',
                        text: response.message || 'Could not set company session.'
                    });
                }
            },
            error: function () {
                Swal.fire({
                    icon: 'error',
                    title: 'Error Occurred',
                    text: 'Unable to connect to the server. Please try again.'
                });
            }
        });
    }

    // --- EVENTS ---
    window.addEventListener('load', () => {
        updateVisibleItems();
        searchInput.focus();
    });

    searchInput.addEventListener('input', () => {
        updateVisibleItems(); // refresh visibleItems each time before filtering
        filterCompanies();
    });

    document.addEventListener('keydown', (e) => {
        const visibleFiltered = visibleItems.filter(i => i.style.display !== 'none');
        if (visibleFiltered.length === 0) return;

        if (e.key === 'ArrowDown') {
            e.preventDefault();
            selectedIndex = (selectedIndex + 1) % visibleFiltered.length;
            highlightSelection(selectedIndex);
        } else if (e.key === 'ArrowUp') {
            e.preventDefault();
            selectedIndex = (selectedIndex - 1 + visibleFiltered.length) % visibleFiltered.length;
            highlightSelection(selectedIndex);
        } else if (e.key === 'Enter' && selectedIndex >= 0) {
            e.preventDefault();
            selectCompany(visibleFiltered[selectedIndex]);
        } else if (e.key === '/' && document.activeElement !== searchInput) {
            e.preventDefault();
            searchInput.focus();
        }
    });

    // Hover highlight
    companyListContainer.addEventListener('mouseover', e => {
        const item = e.target.closest('.company-item');
        if (item && item.style.display !== 'none') {
            selectedIndex = visibleItems.indexOf(item);
            highlightSelection(selectedIndex);
        }
    });

    // Click selection
    companyListContainer.addEventListener('click', e => {
        const item = e.target.closest('.company-item');
        if (item && item.dataset.companyId) {
            selectCompany(item);
        } else {
            console.warn('Clicked item missing company-id:', item);
        }
    });
</script>

@endsection