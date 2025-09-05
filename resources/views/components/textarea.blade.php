<div class="mb-3">
    @if($label)
        <label for="{{ $id }}" class="form-label">{{ $label }}</label>
    @endif
    <textarea
        name="{{ $name }}"
        id="{{ $id }}"
        class="form-control"
        placeholder="{{ $placeholder }}"
        rows="{{ $rows }}"
        {{ $disabled ? 'disabled' : '' }}
        {{ $attributes }}
    >{{ old($name, $value) }}</textarea>
</div>
