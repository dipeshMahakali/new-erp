@php
$data = $modalData['data'] ?? null;
$formMode = $modalData['form_mode'] ?? 'create'; // create | edit | view
@endphp

<!-- Modal Start -->
<x-modal 
    id="condition_modal" 
    :title="$modalData['title'] ?? ''" 
    size="modal-lg"
    :footer-buttons="[
        [
            'type' => 'submit',
            'form' => 'condition_form',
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
    ]"
>
    <x-form id="condition_form">
        {{-- <div class="row g-3"> --}}
            {{--  Hidden Inputs --}}
            <x-input type="hidden" name="uuid" id="uuid" :data="$data" value="{{ $modalData['uuid'] ?? '' }}" />
            <x-input type="hidden" name="form_mode" id="form_mode" :data="$data" value="{{ $formMode }}" />

            <!-- Condition Details -->
            <x-form-fieldset 
                title="{{ __('labels.condition.condition_details') }}"
                fieldset-class="border rounded p-3 mb-3"
                legend-class="float-none w-auto px-2 fw-bold fs-6 bg-primary-subtle"
                row-class="">
                <div class="row">
                    <x-form-field-wrapper class="col-lg-6 col-12"  :label="__('labels.condition.name')" :required="true">
                        <x-input type="text" name="name" id="name"
                            :placeholder="__('placeholders.condition.name')"
                            :data="$data"
                            data-key="name" :form-mode="$formMode" />
                    </x-form-field-wrapper>
    
                    <x-form-field-wrapper class="col-lg-6 col-12"  :label="__('labels.condition.print_name')" :required="true">
                        <x-input type="text" name="print_name" id="print_name"
                            :placeholder="__('placeholders.condition.print_name')"
                            :data="$data"
                            data-key="print_name" :form-mode="$formMode" />
                    </x-form-field-wrapper>
                </div>

            </x-form-fieldset>
    </x-form>
</x-modal>

<!-- Modal End -->



<script>
    $(document).ready(function() {
    const conditionForm = document.getElementById('condition_form');
       if (!conditionForm) {
        console.error('Form not found: condition_form');
        return;
    }
    
    const formMode = $('#form_mode').val();

    if(formMode === 'view') return; // disable submit in view mode

    const conditionFormValidation = FormValidation.formValidation(conditionForm, {
        fields: {
            name: { validators: { notEmpty: { message: 'Please enter Condition Name' } } },
            print_name: { validators: { notEmpty: { message: 'Please enter Condition Print Name' } } },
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

    $('#condition_form').on('submit', function(e) {
        e.preventDefault();
        conditionFormValidation.validate().then(function(status) {
            if (status !== 'Valid') return;

            let formData = $(conditionForm).serializeArray();
            console.log("formData", formData);
            
            
            let uuid = $('#uuid').val();
            let url = formMode === 'create' ? conditionStore : conditionUpdate(uuid);
            let method = formMode === 'create' ? 'POST' : 'PUT';

            $.ajax({
                url: url,
                type: method,
                data: formData,
                beforeSend: function() {
                    setLoading("#save_btn", true,
                        formMode === 'create' ? "Saving.." : "Updating..",
                        formMode === 'create' ? "Save" : "Update"
                    );
                },
                success: function(response) {
                    $('#condition_modal').modal('hide');
                    notyf.open({ type: 'success', message: response.message ?? (formMode === 'create' ? 'Saved successfully!' : 'Updated successfully!') });

                    if ($.fn.dataTable.isDataTable('#condition_table')) {
                        var table = $('#condition_table').DataTable(); 
                        table.draw(false); 
                    }


                },
                error: function(xhr) {
                    $('.text-danger').remove();
                    if(xhr.status === 422) {
                        $.each(xhr.responseJSON.errors, function(key, messages) {
                            let input = $(`#condition_form [name="${key}"]`);
                            if(input.length) input.after(`<span class="text-danger">${messages[0]}</span>`);
                        });
                    } else {
                        notyf.open({ type: 'error', message: xhr.responseJSON?.message ?? 'Oops, something went wrong!' });
                    }
                },
                complete: function() {
                    setLoading("#save_btn", false,
                        formMode === 'create' ? "Saving" : "Updating",
                        formMode === 'create' ? "Save" : "Update"
                    );
                }
            });
        });
    });

    $(document).on('input', '#name', function () {
        let value = $(this).val();
        if(value){
            $('#print_name').val(value);
        }else{
            $('#print_name').val('');
        }
    });
    setTimeout(() => { $('#name').focus(); }, 400);
});

</script>