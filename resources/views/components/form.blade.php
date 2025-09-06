<form 
    id="{{ $id }}" 
    name="{{ $id }}" 
    method="{{ strtoupper($method) === 'GET' ? 'GET' : 'POST' }}" 
    action="{{ $action }}" 
    @if($enctype) enctype="{{ $enctype }}" @endif
>
    @csrf
    @if(strtoupper($method) !== 'GET' && strtoupper($method) !== 'POST')
        @method($method)
    @endif

    {{-- Slot for form fields --}}
    {{ $slot }}

    {{-- Optional default submit button --}}
    @if($hasSubmit)
        <div class="mt-3">
            <x-button type="submit" :label="__('buttons.common.save')" />
        </div>
    @endif
</form>
