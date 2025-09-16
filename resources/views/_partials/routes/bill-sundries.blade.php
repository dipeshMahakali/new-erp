<script>
    const billSundryCreate  = "{{ route('bill-sundries.create') }}";   
    const billSundryStore   = "{{ route('bill-sundries.store') }}";
    const billSundryView    = (uuid) => "{{ route('bill-sundries.show', ':uuid') }}".replace(':uuid', uuid);    
    const billSundryEdit    = (uuid) => "{{ route('bill-sundries.edit', ':uuid') }}".replace(':uuid', uuid); 
    const billSundryUpdate  = (uuid) => "{{ route('bill-sundries.update', ':uuid') }}".replace(':uuid', uuid);
    const billSundryDestroy = (uuid) => "{{ route('bill-sundries.destroy', ':uuid') }}".replace(':uuid', uuid);
    const billSundryRestore = (uuid) => "{{ route('bill-sundries.restore', ':uuid') }}".replace(':uuid', uuid);
    const billSundryList   = "{{ route('bill-sundries.list') }}";   

    // Print and Export
    const billSundryPrint   = "{{ route('bill-sundries.print') }}";   
    const billSundryExportExcel   = "{{ route('bill-sundries.export.excel') }}"; 
    
</script>