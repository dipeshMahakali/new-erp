<script>
  const bankConfigurationCreate="{{ route('bank-configurations.create') }}";
  const bankConfigurationStore = "{{ route('bank-configurations.store') }}";
  const bankConfigurationView = (uuid) => "{{ route('bank-configurations.show', ':uuid') }}".replace(':uuid', uuid);
  const bankConfigurationEdit = (uuid) => "{{ route('bank-configurations.edit', ':uuid') }}".replace(':uuid', uuid);
  const bankConfigurationUpdate = (uuid) => "{{ route('bank-configurations.update', ':uuid') }}".replace(':uuid', uuid);
  const bankConfigurationDestroy = (uuid) => "{{ route('bank-configurations.destroy', ':uuid') }}".replace(':uuid', uuid);
  const bankConfigurationRestore = (uuid) => "{{ route('bank-configurations.restore', ':uuid') }}".replace(':uuid', uuid);
  const bankConfigurationList = "{{ route('bank-configurations.list') }}";

</script>
