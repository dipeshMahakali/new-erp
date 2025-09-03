@if($formMode !== 'view')
<button 
    @foreach($getButtonAttributes() as $key => $value)
        {{ $key }}="{{ $value }}"
    @endforeach
    {{ $attributes->except(['class']) }}
>
    @if($spinner)
        <span class="spinner-border spinner-border-sm d-none me-1" role="status" aria-hidden="true"></span>
    @endif
    
    @if($icon)
        <i class="{{ $icon }} me-1"></i>
    @endif
    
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