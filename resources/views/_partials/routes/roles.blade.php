<script>
    const roleCreate = "{{ route('roles.create') }}";
    const roleStore = "{{ route('roles.store') }}";
    const roleView = (id) => "{{ route('roles.show', ':id') }}".replace(':id', id);
    const roleEdit = (id) => "{{ route('roles.edit', ':id') }}".replace(':id', id);
    const roleUpdate = (id) => "{{ route('roles.update', ':id') }}".replace(':id', id);
    const roleDestroy = (id) => "{{ route('roles.destroy', ':id') }}".replace(':id', id);
    const roleRestore = (id) => "{{ route('roles.restore', ':id') }}".replace(':id', id);
    const roleList = "{{ route('roles.list') }}";

</script>