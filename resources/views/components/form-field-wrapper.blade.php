<div id="{{ $id ?? '' }}" {{ $attributes->merge(['class' => ($colClass ?? '') . ' form-control-validation'])->except('id') }}>

    
    @if($label ?? false)
        <x-label :for="$id" :text="$label" :required="$required" />

    @endif

    {{-- Slot for any input/select/textarea --}}
    {{ $slot }}
</div>
