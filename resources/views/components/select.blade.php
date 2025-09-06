<select
    id="{{ $id }}"
    name="{{ $name }}"
    class="form-select select2 {{ $class }}"
    @if($required) required @endif
    @if($disabled) disabled @endif
>
    <option value="">{{ $placeHolder }}</option>
    @foreach($options as $key => $label)
        <option value="{{ $key }}" {{ (string)$selected === (string)$key ? 'selected' : '' }}>
            {{ $label }}
        </option>
    @endforeach
</select>
