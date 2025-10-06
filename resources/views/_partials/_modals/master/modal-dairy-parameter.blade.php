@php
$data = $modalData['data'] ?? null;
$formMode = $modalData['form_mode'] ?? 'create'; // create | edit | view
$parameter_details_length=$modalData['dairy_paramerter_length'];
@endphp

<!-- Modal Start -->
<x-modal 
    id="dairy_parameter_modal" 
    :title="$modalData['title'] ?? ''" 
    size="modal-fullscreen"
    :footer-buttons="[
        [
            'type' => 'submit',
            'form' => 'dairy_parameter_form',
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
    <x-form id="dairy_parameter_form">
        <div class="container">
            <div class="card">
                {{--  Hidden Inputs --}}
                <x-input type="hidden" name="uuid" id="uuid" :data="$data" value="{{ $modalData['uuid'] ?? '' }}" />
                <x-input type="hidden" name="form_mode" id="form_mode" :data="$data" value="{{ $formMode }}" />
                <div class="row p-2">
                   <div class="col-lg-6">
                         <!-- Dairy Parameter Details -->
                        <x-form-fieldset 
                            title="{{ __('labels.dairy_parameter.dairy_parameter_details') }}"
                            fieldset-class="border rounded p-3 mb-3"
                            legend-class="float-none w-auto px-2 fw-bold fs-6 bg-primary-subtle"
                            row-class="">
                            <div class="row">
                                <x-form-field-wrapper class="col-lg-6 col-12"  :label="__('labels.dairy_parameter.condition')" :required="true">
                                    
                                    <x-select id="condition_id" name="condition_id"  :placeHolder="__('placeholders.dairy_parameter.condition')"
                                        :options="collect($modalData['condition']->pluck('name', 'id'))" 
                                        :selected="$data->condition_id ?? ''" :required="true" :disabled="$formMode === 'view'"
                                        class="" />
                                    
                                </x-form-field-wrapper>
                
                                <x-form-field-wrapper class="col-lg-6 col-12"  :label="__('labels.dairy_parameter.element')" :required="true">
                                   
                                    <x-select id="element_id" name="element_id"  :placeHolder="__('placeholders.dairy_parameter.element')"
                                        :options="collect($modalData['element']->pluck('name', 'id'))"
                                        :selected="$data->condition_id ?? ''" :required="true" :disabled="$formMode === 'view'"
                                        class="" />
                                    
                                </x-form-field-wrapper>
                            </div> 
                        </div>
                    </div>
                </x-form-fieldset>

                <div class="row p-2">
                    <div class="col-lg-12">
                        <!-- Dairy Parameters -->
                        <x-form-fieldset 
                            title="{{ __('labels.dairy_parameter.parameter_details') }}"
                            fieldset-class="border rounded p-3 mb-3"
                            legend-class="float-none w-auto px-2 fw-bold fs-6 bg-primary-subtle"
                            row-class="">
                            <div class="row">
                                <x-form-field-wrapper class="col-lg-2 col-6"  :label="__('labels.dairy_parameter.guarantee')" :required="true">
                                    <x-input type="number" name="guarantee" id="guarantee" :placeholder="__('placeholders.dairy_parameter.guarantee')" :data="$data"
                                        data-key="guarantee" class="decimal" :form-mode="$formMode" />
                                </x-form-field-wrapper>
                                
                                <div class="col-lg-10 col-6 d-flex justify-content-end align-items-start">
                                    <x-form-field-wrapper :required="true">
                                        <x-button :label="__('Add Line')" icon="icon-base ti tabler-plus icon-sm" id="add_line"
                                            class="btn btn-primary btn-sm fw-bold" />
                                    </x-form-field-wrapper>
                                </div>
                            </div>
                            <div class="card-datatable table-responsive pt-0">
                                <table id="parameter_table" class="table data-table">
                                    <thead>
                                        <tr>
                                            <th>From</th>
                                            <th>To</th>
                                            <th>Difference</th>
                                            <th>Rebate %</th>
                                            <th>Premium %</th>
                                            <th></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @for ($i=0;$i<$parameter_details_length;$i++)
                                        <tr>
                                            
                                            <td class="col-lg-2 col-6">
                                                <x-form-field-wrapper :required="true" class="mt-3">
                                                    <x-input type="hidden" name="id[]" id="id" :data="$data?->parameterDetails[$i]" data-key="id" />
                                                    <x-input type="number" name="from[]" id="from" :placeholder="__('0.00')" :data="$data?->parameterDetails[$i]"
                                                        data-key="from" class="decimal" :form-mode="$formMode" />
                                                </x-form-field-wrapper>
                                                <span class="error-msg"></span>
                                            </td>
                                            <td class="col-lg-2 col-6">
                                                <x-form-field-wrapper :required="true" class="mt-3">
                                                <x-input type="number" name="to[]" id="to" :placeholder="__('0.00')" :data="$data?->parameterDetails[$i]"
                                                    data-key="to" class="decimal" :form-mode="$formMode" />
                                                </x-form-field-wrapper>
                                                <span class="error-msg"></span>
                                            </td>
                                            <td class="col-lg-2 col-6">
                                                <x-form-field-wrapper :required="true" class="mt-3">
                                                <x-input type="number" name="difference[]" id="difference" :placeholder="__('0.00')" :data="$data?->parameterDetails[$i]"
                                                    data-key="difference" class="decimal" :form-mode="$formMode" />
                                                </x-form-field-wrapper>
                                                <span class="error-msg"></span>
                                            </td>
                                            <td class="col-lg-2 col-6">
                                                <x-form-field-wrapper :required="true" class="mt-3">
                                                <x-input type="number" name="rebate[]" id="rebate" :placeholder="__('0.00')" :data="$data?->parameterDetails[$i]"
                                                    data-key="rebate" class="decimal" :form-mode="$formMode" />
                                                </x-form-field-wrapper>
                                                <span class="error-msg"></span>
                                            </td>
                                            <td class="col-lg-2 col-6">
                                                <x-form-field-wrapper :required="true" class="mt-3">
                                                <x-input type="number" name="premium[]" id="premium" :placeholder="__('0.00')" :data="$data?->parameterDetails[$i]"
                                                    data-key="premium" class="decimal" :form-mode="$formMode" />
                                                </x-form-field-wrapper>
                                                <span class="error-msg"></span>
                                            </td>
                                            <td class="col-lg-1">
                                                <button type="button" class="btn btn-sm btn-danger remove-line"><i class="icon-base ti tabler-trash icon-sm"></i></button>
                                            </td>
                                        </tr>
                                            @endfor
                                    </tbody>
                                </table>
                            </div>
                        </x-form-fieldset>
                    </div>
                </div>
            </div>
        </div>    
    </x-form>
</x-modal>

<!-- Modal End -->
<script>
    $(document).ready(function() {
    const dairyParameterForm = document.getElementById('dairy_parameter_form');
       if (!dairyParameterForm) {
        console.error('Form not found: dairy_parameter_form');
        return;
    }
    
    const formMode = $('#form_mode').val();

    if(formMode === 'view') return; // disable submit in view mode

    const dairyParameterFormValidation = FormValidation.formValidation(dairyParameterForm, {
        fields: {
            condition_id: { validators: { notEmpty: { message: 'Please select Dairy Parameter Condition' } } },
            element_id: { validators: { notEmpty: { message: 'Please select Dairy Parameter Element' } } },
            guarantee: { validators: { notEmpty: { message: 'Please enter Dairy Parameter Guarantee' },
                                    numeric: { message: 'Guarantee must be a numberic'} } },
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

    $('#dairy_parameter_form').on('submit', function(e) {
        e.preventDefault();
        dairyParameterFormValidation.validate().then(function(status) {
            if (status !== 'Valid') return;
            // Checking input fields inside of table
            let hasError = false;
            $('#parameter_table tbody tr').each(function() {
                $(this).find('input').each(function() {
                    if ($(this).val() === '') {
                        $(this).css('border-color', 'red');
                    // Find the closest td, then the .error-msg span inside it
                        // $(this).closest('td').find('.error-msg').text('This Field is Required.');
                        $(this).closest('td').find('.error-msg').addClass('text-nowrap text-danger fs-6');
                        hasError = true;
                        $(this).trigger('blur'); // show error if not already
                    }else {
                        $(this).css('border-color', '');
                        $(this).closest('td').find('.error-msg').text('');
                        hasError=false;
                    }
                });
            });
            if (hasError) {
                e.preventDefault();
                notyf.open({ type: 'error', message: 'Please fill all required fields in the table.' });
                return false;
            }
            let formData = $(dairyParameterForm).serializeArray();
            // console.log("formData", formData);
            
            
            let uuid = $('#uuid').val();
            let url = formMode === 'create' ? dairyParameterStore : dairyParameterUpdate(uuid);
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
                    $('#dairy_parameter_modal').modal('hide');
                    notyf.open({ type: 'success', message: response.message ?? (formMode === 'create' ? 'Saved successfully!' : 'Updated successfully!') });

                    if ($.fn.dataTable.isDataTable('#dairy_parameter_table')) {
                        var table = $('#dairy_parameter_table').DataTable(); 
                        table.draw(false); 
                    }
                },
                error: function(xhr) {
                    $('.text-danger').remove();
                    if(xhr.status === 422) {
                        $.each(xhr.responseJSON.errors, function(key, messages) {
                            let input = $(`#dairy_parameter_form [name="${key}"]`);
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

    // select2 
    $('#condition_id').select2({
        dropdownParent: $('#dairy_parameter_modal')
    });

    $('#condition_id').on("select2:open", function () {
        let searchInput = $(this).data("select2").$dropdown.find(".select2-search__field");

        searchInput.on("keydown", function (event) {
            if (event.which === 13) {
                $('#condition_id').select2("close");
                if (typeof moveFocusToNextField === 'function') {
                    moveFocusToNextField($('#condition_id'));
                }
            }
        });
    });

    $('#element_id').select2({
        dropdownParent: $('#dairy_parameter_modal')
    });

    $('#element_id').on("select2:open", function () {
        let searchInput = $(this).data("select2").$dropdown.find(".select2-search__field");

        searchInput.on("keydown", function (event) {
            if (event.which === 13) {
                $('#element_id').select2("close");
                if (typeof moveFocusToNextField === 'function') {
                    moveFocusToNextField($('#element_id'));
                }
            }
        });
    });
    setTimeout(() => { $('#condition_id').focus(); }, 400);

    $('#add_line').on('click', function() {
        let guarantee = $('#guarantee').val();
        if(!guarantee) {
            notyf.open({ type: 'error', message: 'Please enter Guarantee value' });
            $('#guarantee').focus();
            return;
        }

        let newRow = `
            <tr>
                <td class="col-lg-2 col-6">
                    <x-form-field-wrapper :required="true" class="mt-3">
                        <x-input type="number" name="from[]" id="from" :placeholder="__('0.00')" :data="$data"
                            data-key="from" class="decimal" :form-mode="$formMode" />
                    </x-form-field-wrapper>
                    <span class="error-msg"></span>
                </td>
                <td class="col-lg-2 col-6">
                    <x-form-field-wrapper :required="true" class="mt-3">
                    <x-input type="number" name="to[]" id="to" :placeholder="__('0.00')" :data="$data"
                        data-key="to" class="decimal" :form-mode="$formMode" />
                    </x-form-field-wrapper>
                    <span class="error-msg"></span>
                </td>
                <td class="col-lg-2 col-6">
                    <x-form-field-wrapper :required="true" class="mt-3">
                    <x-input type="number" name="difference[]" id="difference" :placeholder="__('0.00')" :data="$data"
                        data-key="difference" class="decimal" :form-mode="$formMode" />
                    </x-form-field-wrapper>
                    <span class="error-msg"></span>
                </td>
                <td class="col-lg-2 col-6">
                    <x-form-field-wrapper :required="true" class="mt-3">
                    <x-input type="number" name="rebate[]" id="rebate" :placeholder="__('0.00')" :data="$data"
                        data-key="rebate" class="decimal" :form-mode="$formMode" />
                    </x-form-field-wrapper>
                    <span class="error-msg"></span>
                </td>
                <td class="col-lg-2 col-6">
                    <x-form-field-wrapper :required="true" class="mt-3">
                    <x-input type="number" name="premium[]" id="premium" :placeholder="__('0.00')" :data="$data"
                        data-key="premium" class="decimal" :form-mode="$formMode" />
                    </x-form-field-wrapper>
                    <span class="error-msg"></span>
                </td>
                <td class="col-lg-1">
                    <button type="button" class="btn btn-sm btn-danger remove-line"><i class="icon-base ti tabler-trash icon-sm"></i></button>
                </td>
            </tr>
        `;
        $('#parameter_table tbody').append(newRow);
    });
    $('#parameter_table').on('click', '.remove-line', function() {
        $(this).closest('tr').remove();
    });
    $('#parameter_table').on('focusout', 'input[name="to[]"]', function() {
        let $row = $(this).closest('tr');
        let fromVal = parseFloat($row.find('input[name="from[]"]').val()) || 0;
        let toVal = parseFloat($(this).val()) || 0;
        let diff = toVal - fromVal;
        $row.find('input[name="difference[]"]').val(diff);
    });
});

</script>