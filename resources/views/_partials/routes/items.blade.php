<script>
    const itemCreate  = "{{ route('items.create') }}";   
    const itemStore   = "{{ route('items.store') }}";
    const itemView    = (uuid) => "{{ route('items.show', ':uuid') }}".replace(':uuid', uuid);    
    const itemEdit    = (uuid) => "{{ route('items.edit', ':uuid') }}".replace(':uuid', uuid); 
    const itemUpdate  = (uuid) => "{{ route('items.update', ':uuid') }}".replace(':uuid', uuid);
    const itemDestroy = (uuid) => "{{ route('items.destroy', ':uuid') }}".replace(':uuid', uuid);
    const itemRestore = (uuid) => "{{ route('items.restore', ':uuid') }}".replace(':uuid', uuid);
    const itemList   = "{{ route('items.list') }}";   

    // Print and Export
    const itemPrint   = "{{ route('items.print') }}";   
    const itemExportExcel   = "{{ route('items.export.excel') }}"; 
    
</script>