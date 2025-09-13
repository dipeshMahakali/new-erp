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