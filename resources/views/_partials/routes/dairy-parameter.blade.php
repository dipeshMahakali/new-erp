<script>
    const dairyParameterCreate  = "{{ route('dairy-parameters.create') }}";   
    const dairyParameterStore   = "{{ route('dairy-parameters.store') }}";
    const dairyParameterView    = (uuid) => "{{ route('dairy-parameters.show', ':uuid') }}".replace(':uuid', uuid);    
    const dairyParameterEdit    = (uuid) => "{{ route('dairy-parameters.edit', ':uuid') }}".replace(':uuid', uuid); 
    const dairyParameterUpdate  = (uuid) => "{{ route('dairy-parameters.update', ':uuid') }}".replace(':uuid', uuid);
    const dairyParameterDestroy = (uuid) => "{{ route('dairy-parameters.destroy', ':uuid') }}".replace(':uuid', uuid);
    const dairyParameterRestore = (uuid) => "{{ route('dairy-parameters.restore', ':uuid') }}".replace(':uuid', uuid);
    const dairyParameterList    = "{{ route('dairy-parameters.list') }}";   
    // Print and Export
    const dairyParameterPrint   = "{{ route('dairy-parameters.print') }}";   
    const dairyParameterExportExcel   = "{{ route('dairy-parameters.export.excel') }}"; 
</script>