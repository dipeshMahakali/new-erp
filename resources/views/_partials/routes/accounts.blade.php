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