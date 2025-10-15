@php
use Illuminate\Support\Facades\Route;

$fiscalYearStart = session('financial_year_start');
$fiscalYearEnd = session('financial_year_end');

    

@endphp

{{-- Global Route --}}

<script>
    //=========================== Lookup Routes ===========================
    const Routes = {
        lookup: {
            item: "{{ route('lookup.item') }}",
            account: "{{ route('lookup.account') }}"
        },
    }
    
    //=========================== Common Routes ===========================

    const FINANCIAL_YEAR_START = {!! json_encode($fiscalYearStart) !!};
    const FINANCIAL_YEAR_END = {!! json_encode($fiscalYearEnd) !!};

    const ACTIVE_COMPANY_UUID = document.getElementById('company_id_section')?.getAttribute('data-company-id') ?? '';


    const dashboard = "{{ route('dashboard') }}";

    const companyList = "{{ route('company-selection.show') }}";
    
    const setActiveCompany = "{{ route('company-selection.store') }}";
    const exitCompanyUrl = "{{ route('company-selection.exit') }}";

</script>

{{-- Company --}}
@if(Route::is('companies.*'))
    @include('_partials.routes.companies')
@endif


{{-- Tax Category --}}
@if(Route::is('tax-categories.*'))
    @include('_partials.routes.tax-categories')
@endif

{{-- Account Group --}}
@if(Route::is('account-groups.*'))
    @include('_partials.routes.account-groups')
@endif

{{-- Account --}}
@if(Route::is('accounts.*'))
    @include('_partials.routes.accounts')
@endif

{{-- Unit --}}
@if(Route::is('units.*'))
    @include('_partials.routes.units')
@endif


{{-- Unit --}}
@if(Route::is('unit-conversions.*'))
    @include('_partials.routes.unit-conversions')
@endif

{{-- Item --}}
@if(Route::is('items.*'))
    @include('_partials.routes.items')
@endif

{{-- Bill Sundry --}}
@if(Route::is('bill-sundries.*'))
    @include('_partials.routes.bill-sundries')
@endif

{{-- Sale Type --}}
@if(Route::is('sale-types.*'))
    @include('_partials.routes.sale-types')
@endif

{{-- Bill Sundry --}}
@if(Route::is('purchase-types.*'))
    @include('_partials.routes.purchase-types')
@endif

{{-- Bank Configuration --}}
@if(Route::is('bank-configurations.*'))
@include('_partials.routes.bank-configuration')
@endif

{{-- Item Group --}}
@if(Route::is('item-groups.*'))
@include('_partials.routes.item-groups')
@endif

{{-- Broker --}}
@if(Route::is('brokers.*'))
@include('_partials.routes.brokers')
@endif

{{-- Condition --}}
@if(Route::is('conditions.*'))
@include('_partials.routes.conditions')
@endif

<!-- Element -->
@if (Route::is('elements.*'))
    @include('_partials.routes.elements')
@endif

<!-- Dairy Parameter -->
@if (Route::is('dairy-parameters.*'))
    @include('_partials.routes.dairy-parameter')
@endif

<!-- Destination -->
@if (Route::is('destinations.*'))
    @include('_partials.routes.destinations')
@endif

<!-- Purchase Order -->
@if (Route::is('purchase-orders.*'))
    @include('_partials.routes.purchase-orders')
@endif

<!-- Godowns -->
@if (Route::is('godowns.*'))
    @include('_partials.routes.godowns')
@endif

<!-- Roles -->
@if (Route::is('roles.*'))
    @include('_partials.routes.roles')
@endif

<!-- Payee Category -->
@if (Route::is('payee-categories.*'))
    @include('_partials.routes.payee-categories')
<!-- Users -->
@endif
@if (Route::is('users.*'))
    @include('_partials.routes.users')
@endif

<!-- TDS Category -->
@if (Route::is('tds-categories.*'))
    @include('_partials.routes.tds-categories')
@endif
