@php
    use Illuminate\Support\Facades\Route;
@endphp

{{-- Global Route --}}

<script>
const dashboard = "{{ route('dashboard') }}";
const companyStore = "{{ route('company.store') }}";

const companySelectList = "{{ route('select-company.show') }}";
const companySelectSet = "{{ route('select-company.store') }}";

</script>

{{-- Tax Category --}}
@if(Route::is('tax-category.*'))
<script>
    const taxCategoryCreate = "{{ route('tax-category.create') }}";    
    const taxCategoryStore = "{{ route('tax-category.store') }}";    
</script>       
@endif
