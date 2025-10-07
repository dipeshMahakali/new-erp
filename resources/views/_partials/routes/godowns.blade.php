<script>
    const godownCreate = "{{ route('godowns.create') }}";
    const godownStore = "{{ route('godowns.store') }}";
    const godownView = (uuid) => "{{ route('godowns.show', ':uuid') }}".replace(':uuid', uuid);
    const godownEdit = (uuid) => "{{ route('godowns.edit', ':uuid') }}".replace(':uuid', uuid);
    const godownUpdate = (uuid) => "{{ route('godowns.update', ':uuid') }}".replace(':uuid', uuid);
    const godownDestroy = (uuid) => "{{ route('godowns.destroy', ':uuid') }}".replace(':uuid', uuid);
    const godownRestore = (uuid) => "{{ route('godowns.restore', ':uuid') }}".replace(':uuid', uuid);
    const godownList = "{{ route('godowns.list') }}";
    // Print and Export    
    const godownPrint = "{{ route('godowns.print') }}";
    const godownExportExcel = "{{ route('godowns.export.excel') }}";
</script>