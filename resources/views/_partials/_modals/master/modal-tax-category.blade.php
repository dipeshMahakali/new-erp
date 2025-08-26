<div class="modal fade" id="taxCategoryModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header border border-1">
                <h5 id="taxCategoryModalTitle" class="text-primary-emphasis fw-bold font-monospace">
                    {{ isset($accessories['title']) && !empty($accessories['title']) ?  $accessories['title'] : "" }}
                </h5>
            </div>
            <div class="modal-body border border-1">
                <form id="taxCategoryForm">
                    <div class="row g-3">
                        <input type="hidden" name="uuid"
                            value="{{ isset($accessories['unique_id']) && !empty($accessories['unique_id']) ?  $accessories['unique_id'] : "" }}"
                            id="uniqueId">

                        <!-- Name -->
                        <div class="col-12 col-sm-6 col-md-4 form-control-validation">
                            <label class="form-label" for="name">{{ __('labels.tax_category.name') }}</label>
                            <input type="text" id="name" name="name" class="form-control" placeholder="Enter name"
                                required>
                        </div>

                        <!-- Type -->
                        <div class="col-12 col-sm-6 col-md-4 form-control-validation">
                            <label class="form-label" for="type">{{ __('labels.tax_category.type') }}</label>
                            <select name="type" class="form-select select2" required>
                                <option value="" selected>Select type</option>
                                <option value="goods">Goods</option>
                                <option value="services">Service</option>
                            </select>
                        </div>

                        <!-- Empty space for alignment -->
                        <div class="col-12 col-md-4"></div>

                        <!-- Tax Details -->
                        <div class="col-12">
                            <fieldset class="border rounded p-3">
                                <legend class="float-none w-auto px-2 fw-bold fs-6 bg-primary-subtle">{{ __('labels.tax_category.gst_rate_description') }}
                                </legend>

                                <div class="row g-3">
                                    <div class="col-12 col-sm-4">
                                        <label for="igst" class="form-label">{{ __('labels.tax_category.igst') }}</label>
                                        <input type="number" class="form-control enter-input number" id="igst"
                                            name="igst" placeholder="For Inter-State Transaction" value="0.00" min="0"
                                            step="0.01">
                                    </div>

                                    <div class="col-12 col-sm-4">
                                        <label for="cgst" class="form-label">{{ __('labels.tax_category.cgst') }}</label>
                                        <input type="number" class="form-control enter-input number" value="0.00"
                                            id="cgst" name="cgst" placeholder="For Local Transaction" min="0"
                                            step="0.01">
                                    </div>

                                    <div class="col-12 col-sm-4">
                                        <label for="sgst" class="form-label">{{ __('labels.tax_category.sgst') }}</label>
                                        <input type="number" class="form-control enter-input number" value="0.00"
                                            id="sgst" name="sgst" placeholder="For Local Transaction" min="0"
                                            step="0.01">
                                    </div>
                                </div>
                            </fieldset>
                        </div>

                    </div>

            </div>
            <div class="modal-footer  mt-2">
                <button type="submit" form="taxCategoryForm" class="btn btn-primary" id="saveBtn">
                    <span class="spinner-border spinner-border-sm d-none me-1" role="status" aria-hidden="true"></span>
                    <span class="btn-text">{{ __('buttons.common.save') }}</span>
                </button>

                <button type="reset" class="btn btn-label-danger waves-effect" data-bs-dismiss="modal">{{ __('buttons.common.cancel') }}</button>
            </div>
            </form>
        </div>
    </div>
</div>

<script>
    $(document).ready(function () {
        const taxCategoryForm = document.getElementById('taxCategoryForm');

        const FormValidation1 = FormValidation.formValidation((taxCategoryForm), {
        fields: {
            name: {
            validators: {
                notEmpty: { message: 'Please enter Tax Category name' }
            }
            },
            type: {
            validators: {
                notEmpty: { message: 'Please Select Tax Type' }
            }
            }
        },
        plugins: {
            trigger: new FormValidation.plugins.Trigger(),
            bootstrap5: new FormValidation.plugins.Bootstrap5({
            eleValidClass: '',
            rowSelector: '.form-control-validation'
            }),
            autoFocus: new FormValidation.plugins.AutoFocus(),
            submitButton: new FormValidation.plugins.SubmitButton()
        },
        init: instance => {
            instance.on('plugins.message.placed', function (e) {
            if (e.element.parentElement.classList.contains('input-group')) {
                e.element.parentElement.insertAdjacentElement('afterend', e.messageElement);
            }
            });
        }
        });

        FormValidation1.on('core.form.valid', function () {
            let formData = $('#taxCategoryForm').serialize();

            $.ajax({
                url: taxCategoryStore, 
                type: 'POST',
                data: formData,
                beforeSend: function () {
                    setLoading("#saveBtn", true, "Saving..", "Save");
                },
                success: function (response) {
                    $('#taxCategoryModal').modal('hide');
            
                    notyf.open({
                        type: 'success',
                        message: response.message ?? 'Saved successfully!'
                    });
                },
                error: function (xhr) {
                    if (xhr.status === 422) {
                        let errors = xhr.responseJSON.errors;

                        // Clear old errors
                        $('.text-danger').remove();

                        // Loop through each error and show under field
                        $.each(errors, function (key, messages) {
                            let input = $(`#taxCategoryForm [name="${key}"]`);
                            if (input.length) {
                                input.after(`<span class="text-danger">${messages[0]}</span>`);
                            }
                        });
                    } else {
                        console.error('Save failed:', xhr.responseText);
                    }
                },
                complete: function () {
                    setLoading("#saveBtn", false, "Saving", "Save");
                }
            });
        });

        $('#taxCategoryForm').on('submit', function (e) {
            e.preventDefault();           
            FormValidation1.validate();   
        });

        setTimeout(() => {
            $('#name').focus();
        }, 400);
    });
</script>