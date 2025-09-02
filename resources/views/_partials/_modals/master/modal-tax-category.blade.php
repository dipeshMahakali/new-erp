@php
$data = $modalData['data'] ?? null;
$formMode = $modalData['form_mode'] ?? 'create'; // create | edit | view
@endphp

<div class="modal fade" id="taxCategoryModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header border border-1 bg-secondary-subtle">
                <h5 id="taxCategoryModalTitle" class="text-primary-emphasis fw-bold font-monospace">
                    {{ $modalData['title'] ?? '' }}
                </h5>
            </div>
            <div class="modal-body border border-1">
                <form id="taxCategoryForm">
                    <div class="row g-3">
                        <input type="hidden" name="uuid" value="{{$modalData['uuid'] ?? '' }}" id="uuid">
                        <input type="hidden" id="formMode" value="{{ $formMode }}">

                        <!-- Name -->
                        <div class="col-12 col-sm-6 col-md-4 form-control-validation">
                            <label class="form-label required" for="name">{{ __('labels.tax_category.name') }}</label>
                            <input type="text" id="name" name="name" class="form-control" placeholder="Enter name"
                                value="{{ $data->name ?? '' }}" {{ $formMode==='view' ? 'readonly' : '' }} required>
                        </div>

                        <!-- Type -->
                        <div class="col-12 col-sm-6 col-md-4 form-control-validation">
                            <label class="form-label required" for="type">{{ __('labels.tax_category.type') }}</label>
                            @php
                                $taxTypes = config('constants.tax_category_types');
                            @endphp

                            <select id="taxCategoryType"
                                    name="type"
                                    class="form-select select2"
                                    {{ $formMode==='view' ? 'disabled' : '' }}
                                    required>
                                <option value="">Select type</option>
                                @foreach($taxTypes as $key => $label)
                                    <option value="{{ $key }}" {{ ($data->type ?? '') === $key ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>

                        </div>

                        <div class="col-12 col-md-4"></div>

                        <!-- Tax Details -->
                        <div class="col-12">
                            <fieldset class="border rounded p-3">
                                <legend class="float-none w-auto px-2 fw-bold fs-6 bg-primary-subtle">
                                    {{ __('labels.tax_category.gst_rate_description') }}
                                </legend>

                                <div class="row g-3">
                                    <div class="col-12 col-sm-4">
                                        <label for="igst"
                                            class="form-label">{{ __('labels.tax_category.igst') }}</label>
                                        <input type="number" class="form-control enter-input number" id="igst"
                                            name="igst" placeholder="For Inter-State Transaction"
                                            value="{{ $data->igst ?? '0.00' }}" min="0" step="0.01" {{
                                            $formMode==='view' ? 'readonly' : '' }}>
                                    </div>

                                    <div class="col-12 col-sm-4">
                                        <label for="cgst"
                                            class="form-label">{{ __('labels.tax_category.cgst') }}</label>
                                        <input type="number" class="form-control enter-input number" id="cgst"
                                            name="cgst" placeholder="For Intra-State Transaction"
                                            value="{{ $data->cgst ?? '0.00' }}" min="0" step="0.01" {{
                                            $formMode==='view' ? 'readonly' : '' }}>
                                    </div>

                                    <div class="col-12 col-sm-4">
                                        <label for="sgst"
                                            class="form-label">{{ __('labels.tax_category.sgst') }}</label>
                                        <input type="number" class="form-control enter-input number" id="sgst"
                                            name="sgst" placeholder="For Intra-State Transaction"
                                            value="{{ $data->sgst ?? '0.00' }}" min="0" step="0.01" {{
                                            $formMode==='view' ? 'readonly' : '' }}>
                                    </div>
                                </div>
                            </fieldset>
                        </div>
                    </div>
            </div>

            <div class="modal-footer mt-2 ">
                @if($formMode !== 'view')
                <button type="submit" form="taxCategoryForm" class="btn btn-primary" id="saveBtn">
                    <span class="spinner-border spinner-border-sm d-none me-1" role="status" aria-hidden="true"></span>
                    <span class="btn-text">
                        {{ $formMode === 'edit' ? __('buttons.common.update') : __('buttons.common.save') }}
                    </span>
                </button>
                @endif

                <button type="button" class="btn btn-label-danger waves-effect" data-bs-dismiss="modal">
                    {{ __('buttons.common.cancel') }}
                </button>
            </div>
            </form>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
    const taxCategoryForm = document.getElementById('taxCategoryForm');
    const formMode = $('#formMode').val();

    if(formMode === 'view') return; // disable submit in view mode

    const taxCategoryFormValidation = FormValidation.formValidation(taxCategoryForm, {
        fields: {
            name: { validators: { notEmpty: { message: 'Please enter Tax Category name' } } },
            type: { validators: { notEmpty: { message: 'Please Select Tax Type' } } }
        },
        plugins: {
            trigger: new FormValidation.plugins.Trigger(),
            bootstrap5: new FormValidation.plugins.Bootstrap5({ eleValidClass: '', rowSelector: '.form-control-validation' }),
            autoFocus: new FormValidation.plugins.AutoFocus(),
            submitButton: new FormValidation.plugins.SubmitButton()
        },
        init: instance => {
            instance.on('plugins.message.placed', function(e) {
                if (e.element.parentElement.classList.contains('input-group')) {
                    e.element.parentElement.insertAdjacentElement('afterend', e.messageElement);
                }
            });
        }
    });

    $('#taxCategoryForm').on('submit', function(e) {
        e.preventDefault();
        taxCategoryFormValidation.validate().then(function(status) {
            if (status !== 'Valid') return;

            let formData = $(taxCategoryForm).serialize();
            let uuid = $('#uuid').val();
            let url = formMode === 'create' ? taxCategoryStore : taxCategoryUpdate(uuid);
            let method = formMode === 'create' ? 'POST' : 'PUT';

            $.ajax({
                url: url,
                type: method,
                data: formData,
                beforeSend: function() {
                    setLoading("#saveBtn", true,
                        formMode === 'create' ? "Saving.." : "Updating..",
                        formMode === 'create' ? "Save" : "Update"
                    );
                },
                success: function(response) {
                    $('#taxCategoryModal').modal('hide');
                    notyf.open({ type: 'success', message: response.message ?? (formMode === 'create' ? 'Saved successfully!' : 'Updated successfully!') });

                    if (typeof LaravelDataTables !== "undefined" && LaravelDataTables["tax-categories-table"]) {
                            LaravelDataTables["tax-categories-table"].draw();
                        }
                },
                error: function(xhr) {
                    $('.text-danger').remove();
                    if(xhr.status === 422) {
                        $.each(xhr.responseJSON.errors, function(key, messages) {
                            let input = $(`#taxCategoryForm [name="${key}"]`);
                            if(input.length) input.after(`<span class="text-danger">${messages[0]}</span>`);
                        });
                    } else {
                        notyf.open({ type: 'error', message: xhr.responseJSON?.message ?? 'Oops, something went wrong!' });
                    }
                },
                complete: function() {
                    setLoading("#saveBtn", false,
                        formMode === 'create' ? "Saving" : "Updating",
                        formMode === 'create' ? "Save" : "Update"
                    );
                }
            });
        });
    });

    // select2 
    $('#taxCategoryType').select2({
        dropdownParent: $('#taxCategoryModal')
    });

    $('#taxCategoryType').on("select2:open", function () {
        let searchInput = $(this).data("select2").$dropdown.find(".select2-search__field");

        searchInput.on("keydown", function (event) {
            if (event.which === 13) {
                $('#taxCategoryType').select2("close");
                if (typeof moveFocusToNextField === 'function') {
                    moveFocusToNextField($('#taxCategoryType'));
                }
            }
        });
    });




    // $('#taxCategoryModal').on('shown.bs.modal', function () {
    //     initAjaxSelect2($('#taxCategoryType'), {
    //         placeholder: 'Select Type',
    //         dropdownParent: $('#taxCategoryModal'),
    //         ajax: {
    //             url: "{{ route('lookup.taxCategoriesType') }}",
    //             dataType: 'json',
    //             delay: 250,
    //             data: params => ({ q: params.term || '' }),
    //             processResults: data => ({ results: data.results || [] }),
    //             cache: true
    //         }
    //     });
    // });




    setTimeout(() => { $('#name').focus(); }, 400);
});
</script>