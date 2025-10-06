<script>
    const godownCreate = "{{ route('destinations.create') }}";
    const godownStore = "{{ route('destinations.store') }}";
    const godownView = (uuid) => "{{ route('destinations.show', ':uuid') }}".replace(':uuid', uuid);
    const godownEdit = (uuid) => "{{ route('destinations.edit', ':uuid') }}".replace(':uuid', uuid);
    const godownUpdate = (uuid) => "{{ route('destinations.update', ':uuid') }}".replace(':uuid', uuid);
    const godownDestroy = (uuid) => "{{ route('destinations.destroy', ':uuid') }}".replace(':uuid', uuid);
    const godownRestore = (uuid) => "{{ route('destinations.restore', ':uuid') }}".replace(':uuid', uuid);
    const godownList = "{{ route('destinations.list') }}";
    // Print and Export

    const godownPrint = "{{ route('destinations.print') }}";
    const godownExportExcel = "{{ route('destinations.export.excel') }}";

</script>