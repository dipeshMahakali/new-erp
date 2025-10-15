<script>

     const userCreate  = "{{ route('users.create') }}";   
    const userStore   = "{{ route('users.store') }}";
    const userView    = (uuid) => "{{ route('users.show', ':uuid') }}".replace(':uuid', uuid);    
    const userEdit    = (uuid) => "{{ route('users.edit', ':uuid') }}".replace(':uuid', uuid); 
    const userUpdate  = (uuid) => "{{ route('users.update', ':uuid') }}".replace(':uuid', uuid);
    const userDestroy = (uuid) => "{{ route('users.destroy', ':uuid') }}".replace(':uuid', uuid);
    const userRestore = (uuid) => "{{ route('users.restore', ':uuid') }}".replace(':uuid', uuid);
    const userList = "{{ route('users.list') }}"; 
</script>