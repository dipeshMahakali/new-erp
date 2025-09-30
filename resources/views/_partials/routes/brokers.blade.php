<script>
  const brokerCreate="{{ route('brokers.create') }}";
  const brokerStore = "{{ route('brokers.store') }}";
  const brokerView = (uuid) => "{{ route('brokers.show', ':uuid') }}".replace(':uuid', uuid);
  const brokerEdit = (uuid) => "{{ route('brokers.edit', ':uuid') }}".replace(':uuid', uuid);
  const brokerUpdate = (uuid) => "{{ route('brokers.update', ':uuid') }}".replace(':uuid', uuid);
  const brokerDestroy = (uuid) => "{{ route('brokers.destroy', ':uuid') }}".replace(':uuid', uuid);
  const brokerRestore = (uuid) => "{{ route('brokers.restore', ':uuid') }}".replace(':uuid', uuid);
  const brokerList = "{{ route('brokers.list') }}";

  // Print and Export
  const brokerPrint   = "{{ route('brokers.print') }}";   
  const brokerExportExcel   = "{{ route('brokers.export.excel') }}"; 
</script>