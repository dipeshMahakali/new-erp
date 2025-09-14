@php
$data = $modalData['data'] ?? null;
$formMode = $modalData['form_mode'] ?? 'create'; // create | edit | view
@endphp

<!-- Modal Start -->
<x-modal 
    id="unit_conversion_modal" 
    :title="$modalData['title'] ?? ''" 
    size="modal-md"
    :footer-buttons="[
        [
            'type' => 'submit',
            'form' => 'unit_conversion_form',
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
    <x-form id="unit_conversion_form">
        {{-- <div class="row g-3"> --}}
            {{--  Hidden Inputs --}}
            <x-input type="hidden" name="uuid" id="uuid" :data="$data" value="{{ $modalData['uuid'] ?? '' }}" />
            <x-input type="hidden" name="form_mode" id="form_mode" :data="$data" value="{{ $formMode }}" />

            <!-- Unit Conversion Details -->
            <x-form-fieldset 
                title="{{ __('labels.unit_conversion.unit_conversion_details') }}"
                fieldset-class="border rounded p-3 mb-3"
                legend-class="float-none w-auto px-2 fw-bold fs-6 bg-primary-subtle"
                row-class="">
                <div class="row">
                     <x-form-field-wrapper class="col-12"  :label="__('labels.unit_conversion.main_unit_id')" :required="true">
                        <x-select id="main_unit_id" name="main_unit_id"  :placeHolder="__('placeholders.unit_conversion.main_unit_id')"
                            :options="collect($modalData['units']->pluck('name', 'id'))" 
                            :selected="$data->main_unit_id ?? ''" :required="true" :disabled="$formMode === 'view'"
                            class="" />
                    </x-form-field-wrapper>

                    <x-form-field-wrapper class="col-12 mt-2"  :label="__('labels.unit_conversion.sub_unit_id')" :required="true">
                        <x-select id="sub_unit_id" name="sub_unit_id"  :placeHolder="__('placeholders.unit_conversion.sub_unit_id')"
                            :options="collect($modalData['units']->pluck('name', 'id'))" 
                            :selected="$data->sub_unit_id ?? ''" :required="true" :disabled="$formMode === 'view'"
                            class="" />
                    </x-form-field-wrapper>

                    <x-form-field-wrapper class="col-12 mt-2"  :label="__('labels.unit_conversion.conversion_factor')" :required="true">
                        <x-input type="number" name="conversion_factor" id="conversion_factor"
                            :placeholder="__('placeholders.unit_conversion.conversion_factor')"
                            :data="$data" helpText="Con. Factor = Number of Sub Unit in one Main Unit"
                            data-key="conversion_factor" :form-mode="$formMode" />
                    </x-form-field-wrapper>
                </div>
                <span class="text-danger fw-bold d-none" id="same_id_selection_error">Main Unit and Sub Unit cannot be the same</span>
            </x-form-fieldset>
    </x-form>
</x-modal>

<!-- Modal End -->



<script>
    $(document).ready(function() {
    const unitConversionForm = document.getElementById('unit_conversion_form');
       if (!unitConversionForm) {
        console.error('Form not found: unit_conversion_form');
        return;
    }
    
    const formMode = $('#form_mode').val();

    if(formMode === 'view') return; // disable submit in view mode

    const unitConversionFormValidation = FormValidation.formValidation(unitConversionForm, {
        fields: {
                main_unit_id: { validators: { notEmpty: { message: 'Please select Main Unit Name' } } },
                sub_unit_id: { validators: { notEmpty: { message: 'Please select Sub Unit Name' } } },
                conversion_factor: { validators: { notEmpty: { message: 'Please Enter Con. Factor' } } },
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
    let sameUnitErrorShown = false;

    $(document).on('change', '#main_unit_id, #sub_unit_id', function() {
        let mainUnit = $('#main_unit_id').val();
        let subUnit = $('#sub_unit_id').val();

        if(mainUnit && subUnit && mainUnit === subUnit) {
            if(!sameUnitErrorShown) {
               $('#same_id_selection_error').removeClass('d-none');
                sameUnitErrorShown = true;
            }
            $('#save_btn').prop('disabled', true);
        } else {
            sameUnitErrorShown = false;
                $('#same_id_selection_error').addClass('d-none');
            $('#save_btn').prop('disabled', false);
        }
    });

    $('#unit_conversion_form').on('submit', function(e) {
        e.preventDefault();
        unitConversionFormValidation.validate().then(function(status) {
            if (status !== 'Valid') return;

            if(sameUnitErrorShown) return;

            let formData = $(unitConversionForm).serializeArray();
            console.log("formData", formData);
            
            
            let uuid = $('#uuid').val();
            let url = formMode === 'create' ? unitConversionStore : unitConversionUpdate(uuid);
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
                    $('#unit_conversion_modal').modal('hide');
                    notyf.open({ type: 'success', message: response.message ?? (formMode === 'create' ? 'Saved successfully!' : 'Updated successfully!') });

                    if ($.fn.dataTable.isDataTable('#unit_conversion_table')) {
                        var table = $('#unit_conversion_table').DataTable(); 
                        table.draw(false); 
                    }


                },
                error: function(xhr) {
                    $('.text-danger').remove();
                    if(xhr.status === 422) {
                        $.each(xhr.responseJSON.errors, function(key, messages) {
                            let input = $(`#unit_conversion_form [name="${key}"]`);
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

        const select2Ids = ['main_unit_id','sub_unit_id'];

        select2Ids.forEach(element => {
            let id = `#${element}`;
            $(id).select2({
                dropdownParent: $('#unit_conversion_modal')
            });

            $(id).on("select2:open", function() {
                let searchInput = $(this).data("select2").$dropdown.find(".select2-search__field");

                searchInput.on("keydown", function(event) {
                    if (event.which === 13) {
                        $(id).select2("close");
                        if (typeof moveFocusToNextField === 'function') {
                            moveFocusToNextField($(id));
                        }
                    }
                });
            });
        });

    setTimeout(() => { $('#main_unit_id').focus(); }, 400);
});

</script>