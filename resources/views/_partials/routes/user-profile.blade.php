<script>
    // const userCreate  = "{{ route('units.create') }}";   
    // const unitStore   = "{{ route('units.store') }}";
    // const unitView    = (uuid) => "{{ route('units.show', ':uuid') }}".replace(':uuid', uuid);    
    const userProfileEdit    = (uuid) => "{{ route('units.edit', ':uuid') }}".replace(':uuid', uuid); 
    const userProfileUpdate  = (uuid) => "{{ route('units.update', ':uuid') }}".replace(':uuid', uuid);
    // const unitDestroy = (uuid) => "{{ route('units.destroy', ':uuid') }}".replace(':uuid', uuid);
    // const unitRestore = (uuid) => "{{ route('units.restore', ':uuid') }}".replace(':uuid', uuid);
    // const unitList    = "{{ route('units.list') }}";   
    // Print and Export
    //  const unitPrint   = "{{ route('units.print') }}";   
    // const unitExportExcel   = "{{ route('units.export.excel') }}"; 
</script>