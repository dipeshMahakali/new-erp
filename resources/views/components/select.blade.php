<select
    id="{{ $id }}"
    name="{{ $name }}"
    class="form-select select2 {{ $class }}"
    @if($required) required @endif
    @if($disabled) disabled @endif
>   
    @if ($placeHolder)
        <option value="">{{ $placeHolder }}</option>
    @endif
    @foreach($options as $key => $label)
        <option value="{{ $key }}" {{ (string)$selected === (string)$key ? 'selected' : '' }}>
            {{ $label }}
        </option>
    @endforeach
</select>
