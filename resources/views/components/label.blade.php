@unless($shouldHide())
<label 
    @foreach($getLabelAttributes() as $key => $value)
        {{ $key }}="{{ $value }}"
    @endforeach
    {{ $attributes->except(['class', 'for']) }}
>
    {{-- Icon before text --}}
    @if($icon && $iconPosition === 'before')
        <i class="{{ $icon }} {{ $getIconClasses() }}"></i>
    @endif

    {{-- Main label text --}}
    @if($text)
        {{ $text }}
    @endif

    {{-- Icon after text --}}
    @if($icon && $iconPosition === 'after')
        <i class="{{ $icon }} {{ $getIconClasses() }}"></i>
    @endif

    {{-- Required indicator --}}
    @if($required)
        <span class="{{ $requiredClass }}">{{ $requiredText }}</span>
    @endif

    {{-- Optional indicator --}}
    @if($optional)
        <span class="{{ $optionalClass }}"> {{ $optionalText }}</span>
    @endif

    {{-- Badge --}}
    @if($badge)
        <span class="{{ $badgeClass }}">{{ $badgeText }}</span>
    @endif

    {{-- Slot content --}}
    {{ $slot }}
</label>

{{-- Help text --}}
@if($help)
    <div class="{{ $helpClass }}">{{ $help }}</div>
@endif
@endunless

{{-- Basic label:
<x-label for="email" text="Email Address" />

Required field label:
<x-label for="name" text="Full Name" :required="true" />

Optional field label:
<x-label for="phone" text="Phone Number" :optional="true" />

Label with icon:
<x-label 
    for="email" 
    text="Email Address" 
    icon="fas fa-envelope"
    :required="true" 
/>

Label with icon after text:
<x-label 
    for="password" 
    text="Password" 
    icon="fas fa-lock"
    icon-position="after"
    :required="true" 
/>

Label with tooltip:
<x-label 
    for="tax_rate" 
    text="Tax Rate" 
    tooltip="Enter tax rate as percentage (e.g., 18 for 18%)"
    :required="true" 
/>

Label with badge:
<x-label 
    for="plan" 
    text="Subscription Plan" 
    badge="Premium"
    badge-class="badge bg-success"
/>

Label with help text:
<x-label 
    for="api_key" 
    text="API Key" 
    help="You can find your API key in the developer settings"
    :required="true" 
/>

Auto-generated from name:
<x-label name="user_email" :required="true" />
// Will generate "User Email" as text 

Custom styling:
<x-label 
    for="title" 
    text="Document Title" 
    size="lg"
    label-class="form-label fw-bold text-primary"
    :required="true" 
/>

Label with slot content:
<x-label for="description" text="Description">
    <small class="text-muted">(Max 500 characters)</small>
</x-label>


Complex label with multiple elements:
<x-label 
    for="price" 
    text="Product Price" 
    icon="fas fa-dollar-sign"
    :required="true"
    badge="USD"
    badge-class="badge bg-info"
    tooltip="Price should be in US Dollars"
    help="Enter the price without currency symbol"
/>

Hidden label (for accessibility but visually hidden):
<x-label 
    for="search" 
    text="Search" 
    label-class="visually-hidden"
/>

You can also update your input component to use the label component:
 In your input component template 
@if($showLabel && $label)
    <x-label 
        :for="$id"
        :text="$label"
        :required="$required"
        :label-class="$labelClass"
    />
@endif --}}