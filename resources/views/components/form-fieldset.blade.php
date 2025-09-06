<fieldset class="border rounded p-3 mb-3 {{ $fieldsetClass }}">
    <legend class="float-none w-auto px-2 fw-bold fs-6 bg-primary-subtle {{ $legendClass }}">
        {{ $title }}
    </legend>
    <div class="row g-3 {{ $rowClass }}">
        {{ $slot }}
    </div>
</fieldset>
