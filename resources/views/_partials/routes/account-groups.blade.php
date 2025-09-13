<script>
    const accountGroupCreate  = "{{ route('account-groups.create') }}";   
    const accountGroupStore   = "{{ route('account-groups.store') }}";
    const accountGroupView    = (uuid) => "{{ route('account-groups.show', ':uuid') }}".replace(':uuid', uuid);    
    const accountGroupEdit    = (uuid) => "{{ route('account-groups.edit', ':uuid') }}".replace(':uuid', uuid); 
    const accountGroupUpdate  = (uuid) => "{{ route('account-groups.update', ':uuid') }}".replace(':uuid', uuid);
    const accountGroupDestroy = (uuid) => "{{ route('account-groups.destroy', ':uuid') }}".replace(':uuid', uuid);
    const accountGroupRestore = (uuid) => "{{ route('account-groups.restore', ':uuid') }}".replace(':uuid', uuid);
    const accountGroupList   = "{{ route('account-groups.list') }}";   
    // Print and Export
    const accountGroupPrint   = "{{ route('account-groups.print') }}";   
    const accountGroupExportExcel   = "{{ route('account-groups.export.excel') }}";  
</script>