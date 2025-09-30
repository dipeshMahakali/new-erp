@php
$data = $modalData['data'] ?? null;
$formMode = $modalData['form_mode'] ?? 'create'; // create | edit | view
@endphp

<!-- Modal Start -->
<x-modal 
    id="dairy_analysis_modal" 
    :title="$modalData['title'] ?? ''" 
    size="modal-fullscreen"
    :footer-buttons="[
        [
            'type' => 'submit',
            'form' => 'dairy_analysis_form',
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
    <x-form id="dairy_analysis_form">
        <div class="container">
            <div class="card">
                {{--  Hidden Inputs --}}
                <x-input type="hidden" name="uuid" id="uuid" :data="$data" value="{{ $modalData['uuid'] ?? '' }}" />
                <x-input type="hidden" name="form_mode" id="form_mode" :data="$data" value="{{ $formMode }}" />
                <div class="row p-2">
                   <div class="col-lg-6">
                         <!-- Dairy Analysis Details -->
                        <x-form-fieldset 
                            title="{{ __('labels.dairy_analysis.dairy_analysis_parameter_details') }}"
                            fieldset-class="border rounded p-3 mb-3"
                            legend-class="float-none w-auto px-2 fw-bold fs-6 bg-primary-subtle"
                            row-class="">
                            <div class="row">
                                <x-form-field-wrapper class="col-lg-6 col-12"  :label="__('labels.dairy_analysis.condition')" :required="true">
                                    @php
                                        $condition=[
                                                    '1' => 'Exempt',
                                                    '2' => 'Zero Rated',
                                                    '3' => 'Non-GST',
                                                    '4' => 'Nil Rated',
                                        ];
                                    @endphp
                                    <x-select id="condition_id" name="condition_id"  :placeHolder="__('placeholders.dairy_analysis.condition')"
                                        {{--:options="collect($modalData['conditions']->pluck('name', 'id'))" --}}
                                        :options="collect($condition)"
                                        :selected="$data->condition_id ?? ''" :required="true" :disabled="$formMode === 'view'"
                                        class="" />
                                    
                                </x-form-field-wrapper>
                
                                <x-form-field-wrapper class="col-lg-6 col-12"  :label="__('labels.dairy_analysis.element')" :required="true">
                                    @php
                                        $element=[
                                                    '1' => 'Element Exempt',
                                                    '2' => 'Zero Rated',
                                                    '3' => 'Non-GST',
                                                    '4' => 'Nil Rated',
                                        ];
                                    @endphp
                                    <x-select id="element_id" name="element_id"  :placeHolder="__('placeholders.dairy_analysis.element')"
                                        {{--:options="collect($modalData['elements']->pluck('name', 'id'))" --}}
                                        :options="collect($element)"
                                        :selected="$data->condition_id ?? ''" :required="true" :disabled="$formMode === 'view'"
                                        class="" />
                                    
                                </x-form-field-wrapper>
                            </div> 
                        </div>
                    </div>
                </x-form-fieldset>

                <div class="row p-2">
                    <div class="col-lg-12">
                        <!-- Dairy Analysis Parameters -->
                        <x-form-fieldset 
                            title="{{ __('labels.dairy_analysis.analysis_parameter_details') }}"
                            fieldset-class="border rounded p-3 mb-3"
                            legend-class="float-none w-auto px-2 fw-bold fs-6 bg-primary-subtle"
                            row-class="">
                            <div class="row">
                                <x-form-field-wrapper class="col-lg-2 col-6"  :label="__('labels.dairy_analysis.guarantee')" :required="true">
                                    <x-input type="text" name="guarantee" id="guarantee" :placeholder="__('placeholders.dairy_analysis.guarantee')" :data="$data"
                                        data-key="guarantee" :form-mode="$formMode" />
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
                                    <tbody></tbody>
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
    const dairyAnalysisForm = document.getElementById('dairy_analysis_form');
       if (!dairyAnalysisForm) {
        console.error('Form not found: dairy_analysis_form');
        return;
    }
    
    const formMode = $('#form_mode').val();

    if(formMode === 'view') return; // disable submit in view mode

    const dairyAnalysisFormValidation = FormValidation.formValidation(dairyAnalysisForm, {
        fields: {
            name: { validators: { notEmpty: { message: 'Please enter Dairy Analysis Name' } } },
            print_name: { validators: { notEmpty: { message: 'Please enter Dairy Analysis Print Name' } } },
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

    $('#dairy_analysis_form').on('submit', function(e) {
        e.preventDefault();
        dairyAnalysisFormValidation.validate().then(function(status) {
            if (status !== 'Valid') return;

            let formData = $(dairyAnalysisForm).serializeArray();
            console.log("formData", formData);
            
            
            let uuid = $('#uuid').val();
            let url = formMode === 'create' ? dairyAnalysisStore : dairyAnalysisUpdate(uuid);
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
                    $('#dairy_analysis_modal').modal('hide');
                    notyf.open({ type: 'success', message: response.message ?? (formMode === 'create' ? 'Saved successfully!' : 'Updated successfully!') });

                    if ($.fn.dataTable.isDataTable('#dairy_analysis_table')) {
                        var table = $('#dairy_analysis_table').DataTable(); 
                        table.draw(false); 
                    }


                },
                error: function(xhr) {
                    $('.text-danger').remove();
                    if(xhr.status === 422) {
                        $.each(xhr.responseJSON.errors, function(key, messages) {
                            let input = $(`#dairy_analysis_form [name="${key}"]`);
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
        dropdownParent: $('#dairy_analysis_modal')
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
        dropdownParent: $('#dairy_analysis_modal')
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
        // let guarantee = $('#guarantee').val();
        // if(!guarantee) {
        //     notyf.open({ type: 'error', message: 'Please enter Guarantee value' });
        //     $('#guarantee').focus();
        //     return;
        // }

        let newRow = `
            <tr>
                <td><input type="number" name="from[]" class="form-control form-control-sm" required /></td>
                <td><input type="number" name="to[]" class="form-control form-control-sm" required /></td>
                <td><input type="number" name="difference[]" class="form-control form-control-sm" required /></td>
                <td><input type="number" name="rebate[]" class="form-control form-control-sm" required /></td>
                <td><input type="number" name="premium[]" class="form-control form-control-sm" required /></td>
                <td><button type="button" class="btn btn-sm btn-danger remove-line"><i class="icon-base ti tabler-trash icon-sm"></i></button></td>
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
        let rebate =diff * 0.10;
        $row.find('input[name="difference[]"]').val(diff);
        $row.find('input[name="rebate[]"]').val(rebate);
    });
});

</script>