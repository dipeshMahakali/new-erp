<div class="form-check">
    <input 
        type="checkbox" 
        name="{{ $name }}" 
        id="{{ $id }}" 
        class="form-check-input" 
        value="1"
        {{ $checked ? 'checked' : '' }} 
        {{ $disabled ? 'disabled' : '' }}
        {{ $attributes }}
    >
    @if($label)
        <label class="form-check-label" for="{{ $id }}">
            {{ $label }}
        </label>
    @endif
</div>
