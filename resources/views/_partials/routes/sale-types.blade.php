<script>
    const saleTypeCreate  = "{{ route('sale-types.create') }}";   
    const saleTypeStore   = "{{ route('sale-types.store') }}";
    const saleTypeView    = (uuid) => "{{ route('sale-types.show', ':uuid') }}".replace(':uuid', uuid);    
    const saleTypeEdit    = (uuid) => "{{ route('sale-types.edit', ':uuid') }}".replace(':uuid', uuid); 
    const saleTypeUpdate  = (uuid) => "{{ route('sale-types.update', ':uuid') }}".replace(':uuid', uuid);
    const saleTypeDestroy = (uuid) => "{{ route('sale-types.destroy', ':uuid') }}".replace(':uuid', uuid);
    const saleTypeRestore = (uuid) => "{{ route('sale-types.restore', ':uuid') }}".replace(':uuid', uuid);
    const saleTypeList   = "{{ route('sale-types.list') }}";   

    // Print and Export
    const saleTypePrint   = "{{ route('sale-types.print') }}";   
    const saleTypeExportExcel   = "{{ route('sale-types.export.excel') }}"; 
    
</script>