<script>
  const itemGroupCreate="{{ route('item-groups.create') }}";
  const itemGroupStore = "{{ route('item-groups.store') }}";
  const itemGroupView = (uuid) => "{{ route('item-groups.show', ':uuid') }}".replace(':uuid', uuid);
  const itemGroupEdit = (uuid) => "{{ route('item-groups.edit', ':uuid') }}".replace(':uuid', uuid);
  const itemGroupUpdate = (uuid) => "{{ route('item-groups.update', ':uuid') }}".replace(':uuid', uuid);
  const itemGroupDestroy = (uuid) => "{{ route('item-groups.destroy', ':uuid') }}".replace(':uuid', uuid);
  const itemGroupRestore = (uuid) => "{{ route('item-groups.restore', ':uuid') }}".replace(':uuid', uuid);
  const itemGroupList = "{{ route('item-groups.list') }}";

</script>