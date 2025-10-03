<script>
    const destinationCreate = "{{ route('destinations.create') }}";
    const destinationStore = "{{ route('destinations.store') }}";
    const destinationView = (uuid) => "{{ route('destinations.show', ':uuid') }}".replace(':uuid', uuid);
    const destinationEdit = (uuid) => "{{ route('destinations.edit', ':uuid') }}".replace(':uuid', uuid);
    const destinationUpdate = (uuid) => "{{ route('destinations.update', ':uuid') }}".replace(':uuid', uuid);
    const destinationDestroy = (uuid) => "{{ route('destinations.destroy', ':uuid') }}".replace(':uuid', uuid);
    const destinationRestore = (uuid) => "{{ route('destinations.restore', ':uuid') }}".replace(':uuid', uuid);
    const destinationList = "{{ route('destinations.list') }}";
    // Print and Export

    const destinationPrint = "{{ route('destinations.print') }}";
    const destinationExportExcel = "{{ route('destinations.export.excel') }}";

</script>