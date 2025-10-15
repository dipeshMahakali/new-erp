<script>
    Routes.purchaseOrder = {
        store: "{{ route('purchase-orders.store') }}",
        list : "{{ route('purchase-orders.index') }}",
        edit : "{{ route('purchase-orders.edit', ':id') }}"
    };

  </script>