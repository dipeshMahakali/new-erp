@props([
    'id' => 'tax_category_id',      
    'name' => 'tax_category_id',   
    'placeholder' => 'Select Tax Category',
    'ajaxUrl' => route('lookup.taxCategories'), // default AJAX URL
    'value' => null                 // optional preselected value ['id'=>..., 'text'=>...]
])

<div class="form-group">
    <label for="{{ $id }}">{{ __('labels.tax_category.tax_category') }}</label>
    <select id="{{ $id }}" name="{{ $name }}" class="form-control select2" data-ajax-url="{{ $ajaxUrl }}">
        @if($value)
            {{-- Preselected option --}}
            <option value="{{ $value['id'] }}" selected>{{ $value['text'] }}</option>
        @endif
    </select>
</div>

@push('scripts')
<script>
    $(document).ready(function() {
        let $select = $('#{{ $id }}');

        if (!$select.hasClass('select2-initialized')) {
            $select.select2({
                placeholder: "{{ $placeholder }}",
                ajax: {
                    url: $select.data('ajax-url'),
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        return { q: params.term };
                    },
                    processResults: function(data) {
                        return { results: data };
                    },
                    cache: true
                },
                minimumInputLength: 1
            });

            // If value passed but text is missing, fetch via AJAX
            @if($value && empty($value['text']))
$.ajax({
    url: $select.data('ajax-url'),
    data: { id: $select.val() }, // fetch by ID
    success: function(data) {
        if(data.length){
            let selected = data[0]; // should return only the matching ID
            let option = new Option(selected.text, selected.id, true, true);
            $select.append(option).trigger('change');
        }
    }
});
@endif
            $select.addClass('select2-initialized'); // prevent double init
        }
    });
</script>
@endpush
