<fieldset class="border rounded p-3 mb-3 bg-white {{ $fieldsetClass }}">
    <legend class="float-none w-auto px-2 fw-bold fs-6 bg-primary text-primary-emphasis  rounded-1 {{ $legendClass }}">
        {{ $title }}
    </legend>
    <div class="row g-3 {{ $rowClass }}">
        {{ $slot }}
    </div>
</fieldset>
