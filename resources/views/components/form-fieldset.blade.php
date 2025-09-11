<fieldset class="border rounded p-3 bg-white border-1 border-primary-subtle {{ $fieldsetClass }}" id="{{ $id ?? '' }}">
    <legend class="float-none w-auto px-2 fw-bold fs-6 bg-primary text-primary-emphasis {{ $legendClass }}">
        {{ $title }}
    </legend>
    <div class="{{ $rowClass }}">
        {{ $slot }}
    </div>
</fieldset>
