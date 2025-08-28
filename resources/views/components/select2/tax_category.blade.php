@props([
    'id' => 'tax_category_id', // default HTML id
    'name' => 'tax_category_id', // default name attribute
    'placeholder' => 'Select Tax Category',
    'ajaxUrl' => route('lookup.taxCategories'), // default AJAX URL
    'value' => null, // optional preselected value
])

<div class="form-group">
    <label for="{{ $id }}">Tax Category</label>
    <select id="{{ $id }}" name="{{ $name }}" class="form-control select2"
        data-ajax-url="{{ $ajaxUrl }}">
        @if ($value)
            {{-- Preselected option if value exists --}}
            <option value="{{ $value['id'] }}" selected>{{ $value['text'] }}</option>
        @endif
    </select>
</div>

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            
            $(function() {
                let $select = $('#{{ $id }}');
                if (!$select.hasClass('select2-initialized')) {
                    $select.select2({
                        placeholder: "{{ $placeholder }}",
                        ajax: {
                            url: $select.data('ajax-url'),
                            dataType: 'json',
                            delay: 250,
                            data: function(params) {
                                return {
                                    q: params.term
                                };
                            },
                            processResults: function(data) {
                                return {
                                    results: data
                                };
                            },
                            cache: true
                        },
                        minimumInputLength: 0
                    });
                    $select.addClass('select2-initialized');
                }
            });

        });
    </script>
@endpush
