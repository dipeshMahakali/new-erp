@if ($formMode !== 'view')
    <button
        @foreach ($getButtonAttributes() as $key => $value)
            {{ $key }}="{{ $value }}"
        @endforeach
        {{ $attributes->except(['class']) }}>

        {{-- Spinner --}}
        @if ($spinner)
            <span class="spinner-border spinner-border-sm d-none me-1 not-dismissable" role="status" aria-hidden="true"></span>
        @endif

        {{-- Icon Slot (preferred way) --}}
        @isset($iconSlot)
            {{ $iconSlot }}
        @else
            {{-- Fallback: icon prop --}}
            @if ($icon)
                @php $iconString = (string) $icon; @endphp
                @if (str_starts_with($iconString, '<svg'))
                    {!! $iconString !!} {{-- raw svg --}}
                @else
                    <i class="{{ $iconString }} me-1"></i>
                @endif
            @endif
        @endisset

        {{-- Label --}}
        <span class="btn-text">
            {{ $getButtonLabel() }}
        </span>
    </button>
@endif

{{-- Basic usage (like your working example):
<x-button 
    type="submit" 
    form="taxCategoryForm" 
    id="saveBtn" 
    :form-mode="$formMode"
    class="btn btn-primary"
/> --}}

{{-- With custom labels:
<x-button 
    type="submit" 
    form="taxCategoryForm" 
    id="saveBtn" 
    :form-mode="$formMode"
    save-label="Create Category"
    edit-label="Update Category"
/> --}}

{{-- With icon:

<x-button 
    type="submit" 
    form="taxCategoryForm" 
    :form-mode="$formMode"
    icon="fas fa-save"
/> --}}


{{-- Custom button (no form mode logic):
<x-button 
    label="Delete"
    type="button"
    class="btn btn-danger"
    icon="fas fa-trash"
    :spinner="false"
/> --}}
