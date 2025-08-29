@props([
'id' => 'tax_category_id',
'name' => 'tax_category_id',
'placeholder' => 'Select Tax Category',
'ajaxUrl' => route('lookup.taxCategories'),
'value' => null, 
'label' => 'Tax Category',
'required' => false,
'disabled' => false
])

<div class="form-group">
    <label for="{{ $id }}">{{ $label }}@if($required)<span class="text-danger">*</span>@endif</label>
    <select id="{{ $id }}" name="{{ $name }}" class="form-control select2" style="width:100%"
        data-ajax-url="{{ $ajaxUrl }}" @if($required) required @endif @if($disabled) disabled @endif>
        @if ($value && isset($value['id']) && isset($value['text']))
        <option value="{{ $value['id'] }}" selected>{{ $value['text'] }}</option>
        @endif
    </select>
</div>

@push('scripts')
<script>
//     document.addEventListener('DOMContentLoaded', function() {
//     const selectId = '{{ $id }}';
//     const $select = $('#' + selectId);

    
//     if (typeof jQuery === 'undefined') {
//         console.error('jQuery is not loaded');
//         return;
//     }
    
//     if (typeof $.fn.select2 === 'undefined') {
//         console.error('Select2 is not loaded');
//         return;
//     }

    
//     if (!$select.hasClass('select2-initialized')) {
//         try {
//             $select.select2({
//                 placeholder: '{{ $placeholder }}', 
//                 closeOnSelect: true,
//                 ajax: {
//                     url: function() {
//                                 return $select.data('ajax-url') || "{{ $ajaxUrl }}";
//                             },
//                     data: function (params) {
//                         var query = {
//                             search: params.term,
//                             type: "public",
//                         };
//                         return query;
//                     },
//                     processResults: function (data) {
//                         return {
//                             results: data.results,
//                         };
//                     },
//                 },
//             });
//             $select.on("select2:open", function () {
//                 var searchInput = $(this)
//                     .data("select2")
//                     .$dropdown.find(".select2-search__field");

//                 searchInput.on("keydown", function (event) {
//                     if (event.which === 13) {
//                         let currentField = $select;
//                         currentField.select2("close");

//                         moveFocusToNextField(currentField);
//                     }
//                 });
//             });
            
//             $select.addClass('select2-initialized');

            
//             $select.on('select2:select select2:unselect', function() {
//                 $(this).trigger('change');
//             });

//         } catch (error) {
//             console.error('Error initializing Select2 for #' + selectId + ':', error);
//         }
//     }
// });

document.addEventListener('DOMContentLoaded', function() {
    const selectId = '{{ $id }}';
    const $select = $('#' + selectId);

    if (!$select.hasClass('select2-initialized')) {
        try {
            $select.select2({
                placeholder: '{{ $placeholder }}',
                closeOnSelect: true,
                allowClear: true,
                ajax: {
                    url: function() {
                        return $select.data('ajax-url') || "{{ $ajaxUrl }}";
                    },
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        return {
                            q: params.term || '', // <-- Send the search term as 'q'
                        };
                    },
                    processResults: function(data) {
                        return {
                            results: data.results || []
                        };
                    },
                    cache: true
                }
            });

            // Handle enter key to move focus
            $select.on("select2:open", function () {
                var searchInput = $(this)
                    .data("select2")
                    .$dropdown.find(".select2-search__field");

                searchInput.on("keydown", function (event) {
                    if (event.which === 13) {
                        $select.select2("close");
                        moveFocusToNextField($select);
                    }
                });
            });

            $select.addClass('select2-initialized');

            $select.on('select2:select select2:unselect', function() {
                $(this).trigger('change');
            });

        } catch (error) {
            console.error('Error initializing Select2 for #' + selectId + ':', error);
        }
    }

    // Preload selected value if any
    @if ($value && isset($value['id']) && isset($value['text']))
        var option = new Option('{{ $value['text'] }}', '{{ $value['id'] }}', true, true);
        $select.append(option).trigger('change');
    @endif
});

</script>
@endpush