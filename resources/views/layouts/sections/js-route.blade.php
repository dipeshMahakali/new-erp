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
    const taxCategoryCreate  = "{{ route('tax-category.create') }}";   
    const taxCategoryStore   = "{{ route('tax-category.store') }}";
    const taxCategoryView    = (uuid) => "{{ route('tax-category.show', ':uuid') }}".replace(':uuid', uuid);    
    const taxCategoryEdit    = (uuid) => "{{ route('tax-category.edit', ':uuid') }}".replace(':uuid', uuid); 
    const taxCategoryUpdate  = (uuid) => "{{ route('tax-category.update', ':uuid') }}".replace(':uuid', uuid);
    const taxCategoryDestroy = (uuid) => "{{ route('tax-category.destroy', ':uuid') }}".replace(':uuid', uuid);
    const taxCategoryRestore = (uuid) => "{{ route('tax-category.restore', ':uuid') }}".replace(':uuid', uuid);
</script>
@endif

{{-- Account Group --}}

@if(Route::is('account-group.*'))
<script>
    const accountGroupCreate  = "{{ route('account-group.create') }}";   
    const accountGroupStore   = "{{ route('account-group.store') }}";
    const accountGroupView    = (uuid) => "{{ route('account-group.show', ':uuid') }}".replace(':uuid', uuid);    
    const accountGroupEdit    = (uuid) => "{{ route('account-group.edit', ':uuid') }}".replace(':uuid', uuid); 
    const accountGroupUpdate  = (uuid) => "{{ route('account-group.update', ':uuid') }}".replace(':uuid', uuid);
    const accountGroupDestroy = (uuid) => "{{ route('account-group.destroy', ':uuid') }}".replace(':uuid', uuid);

</script>
@endif
