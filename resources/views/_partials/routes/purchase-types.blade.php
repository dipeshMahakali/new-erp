<script>
    const purchaseTypeCreate = "{{ route('purchase-types.create') }}";
    const purchaseTypeStore = "{{ route('purchase-types.store') }}";
    const purchaseTypeView = (uuid) => "{{ route('purchase-types.show', ':uuid') }}".replace(':uuid', uuid);
    const purchaseTypeEdit = (uuid) => "{{ route('purchase-types.edit', ':uuid') }}".replace(':uuid', uuid);
    const purchaseTypeUpdate = (uuid) => "{{ route('purchase-types.update', ':uuid') }}".replace(':uuid', uuid);
    const purchaseTypeDestroy = (uuid) => "{{ route('purchase-types.destroy', ':uuid') }}".replace(':uuid', uuid);
    const purchaseTypeRestore = (uuid) => "{{ route('purchase-types.restore', ':uuid') }}".replace(':uuid', uuid);
    const purchaseTypeList = "{{ route('purchase-types.list') }}";
    // Print and Export
    const purchaseTypePrint   = "{{ route('purchase-types.print') }}";   
    const purchaseTypeExportExcel   = "{{ route('purchase-types.export.excel') }}"; 

</script>