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

@if(Route::is('tax-categories.*'))
<script>
    const taxCategoryCreate  = "{{ route('tax-categories.create') }}";   
    const taxCategoryStore   = "{{ route('tax-categories.store') }}";
    const taxCategoryView    = (uuid) => "{{ route('tax-categories.show', ':uuid') }}".replace(':uuid', uuid);    
    const taxCategoryEdit    = (uuid) => "{{ route('tax-categories.edit', ':uuid') }}".replace(':uuid', uuid); 
    const taxCategoryUpdate  = (uuid) => "{{ route('tax-categories.update', ':uuid') }}".replace(':uuid', uuid);
    const taxCategoryDestroy = (uuid) => "{{ route('tax-categories.destroy', ':uuid') }}".replace(':uuid', uuid);
    const taxCategoryRestore = (uuid) => "{{ route('tax-categories.restore', ':uuid') }}".replace(':uuid', uuid);
    const taxCategoryList   = "{{ route('tax-categories.list') }}";   
    // Print and Export
    const taxCategoryPrint   = "{{ route('tax-categories.print') }}";   
    const taxCategoryExportExcel   = "{{ route('tax-categories.export.excel') }}";   
</script>
@endif

{{-- Account Group --}}

@if(Route::is('account-groups.*'))
<script>
    const accountGroupCreate  = "{{ route('account-groups.create') }}";   
    const accountGroupStore   = "{{ route('account-groups.store') }}";
    const accountGroupView    = (uuid) => "{{ route('account-groups.show', ':uuid') }}".replace(':uuid', uuid);    
    const accountGroupEdit    = (uuid) => "{{ route('account-groups.edit', ':uuid') }}".replace(':uuid', uuid); 
    const accountGroupUpdate  = (uuid) => "{{ route('account-groups.update', ':uuid') }}".replace(':uuid', uuid);
    const accountGroupDestroy = (uuid) => "{{ route('account-groups.destroy', ':uuid') }}".replace(':uuid', uuid);
    const accountGroupRestore = (uuid) => "{{ route('account-groups.restore', ':uuid') }}".replace(':uuid', uuid);
    const accountGroupList   = "{{ route('account-groups.list') }}";   
    // Print and Export
    const accountGroupPrint   = "{{ route('account-groups.print') }}";   
    const accountGroupExportExcel   = "{{ route('account-groups.export.excel') }}";  
</script>
@endif

{{-- Account Group --}}

@if(Route::is('accounts.*'))
<script>
    const accountCreate  = "{{ route('accounts.create') }}";   
    const accountStore   = "{{ route('accounts.store') }}";
    const accountView    = (uuid) => "{{ route('accounts.show', ':uuid') }}".replace(':uuid', uuid);    
    const accountEdit    = (uuid) => "{{ route('accounts.edit', ':uuid') }}".replace(':uuid', uuid); 
    const accountUpdate  = (uuid) => "{{ route('accounts.update', ':uuid') }}".replace(':uuid', uuid);
    const accountDestroy = (uuid) => "{{ route('accounts.destroy', ':uuid') }}".replace(':uuid', uuid);
    const accountRestore = (uuid) => "{{ route('accounts.restore', ':uuid') }}".replace(':uuid', uuid);
    const accountList   = "{{ route('accounts.list') }}";   
    // Print and Export
     const accountPrint   = "{{ route('accounts.print') }}";   
    const accountExportExcel   = "{{ route('accounts.export.excel') }}"; 
</script>
@endif
