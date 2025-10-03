@php
    $inputAttributes = $getInputAttributes();
    $containerClasses = $containerClass;
    if ($wrapperClass) {
        $containerClasses .= ' ' . $wrapperClass;
    }
@endphp

<div class="{{ $containerClasses }}">
    @if($showLabel && $label)
        <label for="{{ $id }}" class="{{ $labelClass }}">
            {{ $label }}
            @if($required)
                <span class="text-danger">*</span>
            @endif
        </label>
    @endif

    <input  onfocus="this.placeholder=''"  autocomplete="off"
        @foreach($inputAttributes as $key => $value)
            @if(is_bool($value))
                @if($value) {{ $key }} @endif
            @else
                {{ $key }}="{{ $value }}"
            @endif
        @endforeach
        {{ $attributes->except(['class', 'type', 'name', 'id', 'value', 'placeholder', 'readonly', 'disabled', 'required', 'min', 'max', 'step', 'maxlength', 'minlength', 'pattern', 'multiple', 'accept', 'autocomplete', 'autofocus']) }}
    >

    @if($helpText)
        <div class="form-text">{{ $helpText }}</div>
    @endif

    @if($hasError())
        <div class="invalid-feedback">
            {{ $getError() }}
        </div>
    @endif
</div>

{{-- Your original number input example:
<x-input 
    type="number"
    name="cgst"
    id="cgst"
    placeholder="For Intra-State Transaction"
    :data="$data"
    data-key="cgst"
    default-value="0.00"
    min="0"
    step="0.01"
    :form-mode="$formMode"
/>

Text input with validation:
<x-input 
    name="name"
    label="Full Name"
    :required="true"
    :data="$user"
    placeholder="Enter your full name"
/>

Email input:
<x-input 
    type="email"
    name="email"
    label="Email Address"
    :required="true"
    :data="$user"
    autocomplete="email"
/>

Password input:
<x-input 
    type="password"
    name="password"
    label="Password"
    :required="true"
    minlength="8"
/>

File input:
<x-input 
    type="file"
    name="avatar"
    label="Profile Picture"
    accept="image/*"
    help-text="Max file size: 2MB"
/>

Textarea-like number with custom classes:
<x-input 
    type="number"
    name="amount"
    label="Amount"
    :data="$transaction"
    step="0.01"
    min="0"
    input-class="form-control form-control-lg"
    container-class="mb-4"
/>

Date input:
<x-input 
    type="date"
    name="birth_date"
    label="Date of Birth"
    :data="$user"
    :form-mode="$formMode"
/>

Phone number with pattern:
<x-input 
    type="tel"
    name="phone"
    label="Phone Number"
    pattern="[0-9]{10}"
    placeholder="1234567890"
    :data="$user"
/>

Hidden input (no label, no container):
<x-input 
    type="hidden"
    name="user_id"
    :value="auth()->id()"
    :show-label="false"
    container-class=""
/>

Range input:
<x-input 
    type="range"
    name="rating"
    label="Rating"
    min="1"
    max="10"
    step="1"
    :value="5"
    help-text="Rate from 1 to 10"
/> --}}