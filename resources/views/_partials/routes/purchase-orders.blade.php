<script>
    Routes.purchaseOrder = {
        store: "{{ route('purchase-orders.store') }}",
        list : "{{ route('purchase-orders.index') }}",
        edit: (id) => `{{ route('purchase-orders.edit', ':id') }}`.replace(':id', id),
        
    };

  </script>