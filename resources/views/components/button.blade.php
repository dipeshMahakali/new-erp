<button type="{{ $type }}" {{ $attributes->merge(['class' => 'btn btn-primary btn-sm fw-bold']) }}>
    @if($icon)
        <i class="{{ $icon }} me-1"></i>
    @endif
    {{ $label }}
</button>
