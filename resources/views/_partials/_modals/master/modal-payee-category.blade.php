@php
$data = $modalData['data'] ?? null;
$formMode = $modalData['form_mode'] ?? 'create'; // create | edit | view
@endphp

<!-- Modal Start -->
<x-modal id="payee_category_modal" :title="$modalData['title'] ?? ''" size="modal-lg" :footer-buttons="[
        [
            'type' => 'submit',
            'form' => 'payee_category_form',
            'id' => 'save_btn',
            'class' => 'btn btn-sm fw-bold btn-primary',
            'icon' => $formMode === 'edit' 
                        ? 'icon-base ti tabler-edit icon-sm' 
                        : 'icon-base ti tabler-device-floppy icon-sm',
            'formMode' => $formMode,
            'label' => $formMode === 'edit' ? __('buttons.common.update') : __('buttons.common.save')
        ],
        [
            'label' => __('buttons.common.close'),
            'type' => 'button',
            'class' => 'btn btn-sm fw-bold btn-secondary border-1 waves-effect',
            'icon' => 'icon-base ti tabler-x icon-sm',
            'spinner' => false,
            'dismiss' => 'modal'
        ]
    ]">
    <x-form id="payee_category_form">
        {{-- <div class="row g-3"> --}}
            {{-- Hidden Inputs --}}
            <x-input type="hidden" name="uuid" id="uuid" :data="$data" value="{{ $modalData['uuid'] ?? '' }}" />
            <x-input type="hidden" name="form_mode" id="form_mode" :data="$data" value="{{ $formMode }}" />

            <!-- Payee Category Details -->
            <x-form-fieldset title="{{ __('labels.payee_category.payee_category_details') }}" fieldset-class="border rounded p-3 mb-3"
                legend-class="float-none w-auto px-2 fw-bold fs-6 bg-primary-subtle" row-class="">
                <div class="row">
                    <x-form-field-wrapper class="col-lg-6 col-12" :label="__('labels.payee_category.name')" :required="true">
                        <x-input type="text" name="payee_category" id="payee_category" :placeholder="__('placeholders.payee_category.payee_category')"
                            :data="$data" data-key="payee_category" :form-mode="$formMode" />
                    </x-form-field-wrapper>                    
                </div>               

            </x-form-fieldset>
    </x-form>
</x-modal>

<!-- Modal End -->



<script>
    $(document).ready(function () {
        const payeeCategoryForm = document.getElementById('payee_category_form');
        if (!payeeCategoryForm) {
            console.error('Form not found: payee_category_form');
            return;
        }

        const formMode = $('#form_mode').val();

        if (formMode === 'view') return; // disable submit in view mode

        const payeeCategoryFormValidation = FormValidation.formValidation(payeeCategoryForm, {
            fields: {
                payee_category: { validators: { notEmpty: { message: 'Please Enter Payee Category' } } },                
            },
            plugins: {
                trigger: new FormValidation.plugins.Trigger(),
                bootstrap5: new FormValidation.plugins.Bootstrap5({ eleValidClass: '', rowSelector: '.form-control-validation' }),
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

        $('#payee_category_form').on('submit', function (e) {
            e.preventDefault();
            payeeCategoryFormValidation.validate().then(function (status) {
                if (status !== 'Valid') return;

                let formData = $(payeeCategoryForm).serializeArray();
                console.log("formData", formData);


                let uuid = $('#uuid').val();
                let url = formMode === 'create' ? payeeCategoryStore : payeeCategoryUpdate(uuid);
                let method = formMode === 'create' ? 'POST' : 'PUT';

                $.ajax({
                    url: url,
                    type: method,
                    data: formData,
                    beforeSend: function () {
                        setLoading("#save_btn", true,
                            formMode === 'create' ? "Saving.." : "Updating..",
                            formMode === 'create' ? "Save" : "Update"
                        );
                    },
                    success: function (response) {
                        $('#payee_category_modal').modal('hide');
                        notyf.open({ type: 'success', message: response.message ?? (formMode === 'create' ? 'Saved successfully!' : 'Updated successfully!') });

                        if ($.fn.dataTable.isDataTable('#payee_category_table')) {
                            var table = $('#payee_category_table').DataTable();
                            table.draw(false);
                        }


                    },
                    error: function (xhr) {
                        $('.text-danger').remove();
                        if (xhr.status === 422) {
                            $.each(xhr.responseJSON.errors, function (key, messages) {
                                let input = $(`#payee_category_form [name="${key}"]`);
                                if (input.length) input.after(`<span class="text-danger">${messages[0]}</span>`);
                            });
                        } else {
                            notyf.open({ type: 'error', message: xhr.responseJSON?.message ?? 'Oops, something went wrong!' });
                        }
                    },
                    complete: function () {
                        setLoading("#save_btn", false,
                            formMode === 'create' ? "Saving" : "Updating",
                            formMode === 'create' ? "Save" : "Update"
                        );
                    }
                });
            });
        });
        
        setTimeout(() => { $('#payee_category').focus(); }, 400);
    });

</script>