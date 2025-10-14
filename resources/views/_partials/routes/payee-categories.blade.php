<script>
    const payeeCategoryCreate  = "{{ route('payee-categories.create') }}";   
    const payeeCategoryStore   = "{{ route('payee-categories.store') }}";
    const payeeCategoryView    = (uuid) => "{{ route('payee-categories.show', ':uuid') }}".replace(':uuid', uuid);    
    const payeeCategoryEdit    = (uuid) => "{{ route('payee-categories.edit', ':uuid') }}".replace(':uuid', uuid); 
    const payeeCategoryUpdate  = (uuid) => "{{ route('payee-categories.update', ':uuid') }}".replace(':uuid', uuid);
    const payeeCategoryDestroy = (uuid) => "{{ route('payee-categories.destroy', ':uuid') }}".replace(':uuid', uuid);
    const payeeCategoryRestore = (uuid) => "{{ route('payee-categories.restore', ':uuid') }}".replace(':uuid', uuid);
    const payeeCategoryList    = "{{ route('payee-categories.list') }}";   
    // Print and Export    
    const payeeCategoryPrint = "{{ route('payee-categories.print') }}";
    const payeeCategoryExportExcel = "{{ route('payee-categories.export.excel') }}"; 
</script>