@props([
    'id' => 'select2_' . uniqid(),
    'name' => 'select2_field',
    'label' => null,
    'placeholder' => 'Select an option',
    'ajaxUrl' => null,
    'value' => null, // ['id' => 1, 'text' => 'GST 18%'] or just the ID
    'required' => false,
    'disabled' => false,
    'multiple' => false,
    'class' => '',
    'allowClear' => true,
    'minimumInputLength' => 0,
    'delay' => 250,
    'cache' => true,
    'searchParam' => 'q',
    'pageParam' => 'page',
    'dependencies' => [], // Array of other select IDs this depends on
    'dependencyParam' => 'dependency_id',
    'autoTrigger' => true, // Whether to trigger AJAX automatically when value is set
])

@php
    $selectId = $id;
    $hasValue = !empty($value);
    $valueId = $hasValue ? (is_array($value) ? $value['id'] : $value) : null;
    $valueText = $hasValue ? (is_array($value) ? $value['text'] : '') : null;
    $classes = trim("form-control select2 " . $class);
@endphp

<div class="form-group">
    @if ($label)
        <label for="{{ $selectId }}" class="{{ $required ? 'required' : '' }}">
            {{ $label }}
            @if ($required)
                <span class="text-danger">*</span>
            @endif
        </label>
    @endif
    
    <select 
        id="{{ $selectId }}" 
        name="{{ $name }}{{ $multiple ? '[]' : '' }}" 
        class="{{ $classes }}"
        style="width:100%"
        @if ($required) required @endif
        @if ($disabled) disabled @endif
        @if ($multiple) multiple @endif
        @if ($ajaxUrl) data-ajax-url="{{ $ajaxUrl }}" @endif
        @if (!empty($dependencies)) data-dependencies="{{ json_encode($dependencies) }}" @endif
    >
        @if ($hasValue && $valueText)
            <option value="{{ $valueId }}" selected>{{ $valueText }}</option>
        @endif
    </select>
    
    @error($name)
        <div class="invalid-feedback d-block">{{ $message }}</div>
    @enderror
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    initializeSelect2_{{ str_replace(['-', '.'], '_', $selectId) }}();
});

function initializeSelect2_{{ str_replace(['-', '.'], '_', $selectId) }}() {
    const selectId = '{{ $selectId }}';
    let $select = $('#' + selectId);
    if (!$select.length || $select.hasClass('select2-initialized')) {
        return;
    }

    const config = {
        placeholder: "{{ $placeholder }}",
        width: '100%',
        allowClear: {{ $allowClear ? 'true' : 'false' }},
        minimumInputLength: {{ $minimumInputLength }},
        escapeMarkup: function(markup) { return markup; },
        templateResult: function(data) {
            if (data.loading) return data.text;
            return data.text || data.name || data.title;
        },
        templateSelection: function(data) {
            return data.text || data.name || data.title;
        }
    };

    @if ($ajaxUrl)
        config.ajax = {
            url: function(params) {
                let url = $select.data('ajax-url') || "{{ $ajaxUrl }}";
                
                // Add dependency parameters if any
                const dependencies = $select.data('dependencies');
                if (dependencies && Array.isArray(dependencies)) {
                    const urlObj = new URL(url, window.location.origin);
                    dependencies.forEach(depId => {
                        const depValue = $('#' + depId).val();
                        if (depValue) {
                            urlObj.searchParams.set('{{ $dependencyParam }}', depValue);
                        }
                    });
                    url = urlObj.toString();
                }
                
                return url;
            },
            dataType: 'json',
            delay: {{ $delay }},
            data: function(params) {
                const queryParams = {
                    {{ $searchParam }}: params.term || '',
                    {{ $pageParam }}: params.page || 1
                };

                // Add dependency values to query
                const dependencies = $select.data('dependencies');
                if (dependencies && Array.isArray(dependencies)) {
                    dependencies.forEach(depId => {
                        const depValue = $('#' + depId).val();
                        if (depValue) {
                            queryParams['{{ $dependencyParam }}'] = depValue;
                        }
                    });
                }

                return queryParams;
            },
            processResults: function(data, params) {
                params.page = params.page || 1;
                
                let results = [];
                let pagination = false;

                if (Array.isArray(data)) {
                    results = data;
                } else if (data.results && Array.isArray(data.results)) {
                    results = data.results;
                    pagination = data.pagination || false;
                } else if (data.data && Array.isArray(data.data)) {
                    results = data.data;
                    pagination = data.pagination || data.meta || false;
                }

                // Ensure each result has the required structure
                results = results.map(item => ({
                    id: item.id || item.value,
                    text: item.text || item.name || item.title || item.label,
                    ...item
                }));

                return {
                    results: results,
                    pagination: {
                        more: pagination ? (pagination.more || pagination.has_more || false) : false
                    }
                };
            },
            cache: {{ $cache ? 'true' : 'false' }},
            transport: function(params, success, failure) {
                const request = $.ajax(params);
                
                request.done(function(data) {
                    success(data);
                }).fail(function(xhr, status, error) {
                    console.error('Select2 AJAX Error:', error);
                    failure();
                });
                
                return request;
            }
        };
    @endif

    // Initialize Select2
    $select.select2(config);

    @if ($hasValue)
        @if ($autoTrigger && $ajaxUrl)
            // Auto-trigger AJAX to populate the option if only ID is provided
            @if (!$valueText && $valueId)
                $.ajax({
                    url: "{{ $ajaxUrl }}",
                    dataType: 'json',
                    data: {
                        id: "{{ $valueId }}",
                        single: true
                    }
                }).done(function(data) {
                    let option;
                    if (Array.isArray(data) && data.length > 0) {
                        const item = data[0];
                        option = new Option(
                            item.text || item.name || item.title || item.label,
                            item.id || item.value,
                            true,
                            true
                        );
                    } else if (data.text || data.name) {
                        option = new Option(
                            data.text || data.name || data.title || data.label,
                            data.id || data.value || "{{ $valueId }}",
                            true,
                            true
                        );
                    }
                    
                    if (option) {
                        $select.empty().append(option).trigger('change');
                    }
                }).fail(function() {
                    // Fallback: create option with just the ID
                    const option = new Option("{{ $valueId }}", "{{ $valueId }}", true, true);
                    $select.empty().append(option).trigger('change');
                });
            @else
                // Value with text is already set, just ensure it's properly selected
                setTimeout(() => {
                    $select.trigger('change');
                }, 100);
            @endif
        @endif
    @endif

    // Handle dependencies
    @if (!empty($dependencies))
        const dependencies = @json($dependencies);
        dependencies.forEach(function(depId) {
            $('#' + depId).on('change', function() {
                $select.val(null).trigger('change');
                $select.empty();
                if ($select.data('select2')) {
                    $select.select2('destroy');
                    $select.removeClass('select2-initialized');
                    setTimeout(() => {
                        initializeSelect2_{{ str_replace(['-', '.'], '_', $selectId) }}();
                    }, 50);
                }
            });
        });
    @endif

    // Custom events
    $select.on('select2:select', function(e) {
        const data = e.params.data;
        $select.trigger('select2:custom:select', [data]);
    });

    $select.on('select2:unselect', function(e) {
        const data = e.params.data;
        $select.trigger('select2:custom:unselect', [data]);
    });

    $select.on('select2:clear', function() {
        $select.trigger('select2:custom:clear');
    });

    $select.addClass('select2-initialized');
}
</script>
@endpush
