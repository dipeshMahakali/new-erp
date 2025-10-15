<script>
    const tdsCategoryCreate  = "{{ route('tds-categories.create') }}";   
    const tdsCategoryStore   = "{{ route('tds-categories.store') }}";
    const tdsCategoryView    = (uuid) => "{{ route('tds-categories.show', ':uuid') }}".replace(':uuid', uuid);    
    const tdsCategoryEdit    = (uuid) => "{{ route('tds-categories.edit', ':uuid') }}".replace(':uuid', uuid); 
    const tdsCategoryUpdate  = (uuid) => "{{ route('tds-categories.update', ':uuid') }}".replace(':uuid', uuid);
    const tdsCategoryDestroy = (uuid) => "{{ route('tds-categories.destroy', ':uuid') }}".replace(':uuid', uuid);
    const tdsCategoryRestore = (uuid) => "{{ route('tds-categories.restore', ':uuid') }}".replace(':uuid', uuid);
    const tdsCategoryList    = "{{ route('tds-categories.list') }}";   
    // Print and Export  
    const tdsCategoryPrint = "{{ route('tds-categories.print') }}";
    const tdsCategoryExportExcel = "{{ route('tds-categories.export.excel') }}";      
</script>