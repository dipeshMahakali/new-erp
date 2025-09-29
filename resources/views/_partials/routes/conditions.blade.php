<script>
    const conditionCreate  = "{{ route('conditions.create') }}";   
    const conditionStore   = "{{ route('conditions.store') }}";
    const conditionView    = (uuid) => "{{ route('conditions.show', ':uuid') }}".replace(':uuid', uuid);    
    const conditionEdit    = (uuid) => "{{ route('conditions.edit', ':uuid') }}".replace(':uuid', uuid); 
    const conditionUpdate  = (uuid) => "{{ route('conditions.update', ':uuid') }}".replace(':uuid', uuid);
    const conditionDestroy = (uuid) => "{{ route('conditions.destroy', ':uuid') }}".replace(':uuid', uuid);
    const conditionRestore = (uuid) => "{{ route('conditions.restore', ':uuid') }}".replace(':uuid', uuid);
    const conditionList    = "{{ route('conditions.list') }}";   
    // Print and Export
    const conditionPrint   = "{{ route('conditions.print') }}";   
    const conditionExportExcel   = "{{ route('conditions.export.excel') }}"; 
</script>