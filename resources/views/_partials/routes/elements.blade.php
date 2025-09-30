<script>
    const elementCreate  = "{{ route('elements.create') }}";   
    const elementStore   = "{{ route('elements.store') }}";
    const elementView    = (uuid) => "{{ route('elements.show', ':uuid') }}".replace(':uuid', uuid);    
    const elementEdit    = (uuid) => "{{ route('elements.edit', ':uuid') }}".replace(':uuid', uuid); 
    const elementUpdate  = (uuid) => "{{ route('elements.update', ':uuid') }}".replace(':uuid', uuid);
    const elementDestroy = (uuid) => "{{ route('elements.destroy', ':uuid') }}".replace(':uuid', uuid);
    const elementRestore = (uuid) => "{{ route('elements.restore', ':uuid') }}".replace(':uuid', uuid);
    const elementList    = "{{ route('elements.list') }}";   
    // Print and Export
    const elementPrint   = "{{ route('elements.print') }}";   
    const elementExportExcel   = "{{ route('elements.export.excel') }}"; 
</script>