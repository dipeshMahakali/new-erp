<script>
    const unitConversionCreate  = "{{ route('unit-conversions.create') }}";   
    const unitConversionStore   = "{{ route('unit-conversions.store') }}";
    const unitConversionView    = (uuid) => "{{ route('unit-conversions.show', ':uuid') }}".replace(':uuid', uuid);    
    const unitConversionEdit    = (uuid) => "{{ route('unit-conversions.edit', ':uuid') }}".replace(':uuid', uuid); 
    const unitConversionUpdate  = (uuid) => "{{ route('unit-conversions.update', ':uuid') }}".replace(':uuid', uuid);
    const unitConversionDestroy = (uuid) => "{{ route('unit-conversions.destroy', ':uuid') }}".replace(':uuid', uuid);
    const unitConversionRestore = (uuid) => "{{ route('unit-conversions.restore', ':uuid') }}".replace(':uuid', uuid);
    const unitList    = "{{ route('unit-conversions.list') }}";   
    // Print and Export
    //  const unitPrint   = "{{ route('unit-conversions.print') }}";   
    // const unitExportExcel   = "{{ route('unit-conversions.export.excel') }}"; 
</script>