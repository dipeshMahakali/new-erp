@php
$data = $modalData['data'] ?? null;
$formMode = $modalData['form_mode'] ?? 'create'; // create | edit | view

@endphp

<!-- Modal Start -->
<x-modal id="tds_category_modal" :title="$modalData['title'] ?? ''" size="modal-lg" :footer-buttons="[
        [
            'type' => 'submit',
            'form' => 'tds_category_form',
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
    <x-form id="tds_category_form">
        {{-- <div class="row g-3"> --}}
            {{-- Hidden Inputs --}}
            <x-input type="hidden" name="uuid" id="uuid" :data="$data" value="{{ $modalData['uuid'] ?? '' }}" />
            <x-input type="hidden" name="form_mode" id="form_mode" :data="$data" value="{{ $formMode }}" />

            <!-- Payee Category Details -->
            <x-form-fieldset title="{{ __('labels.tds_category.tds_category_details') }}" fieldset-class="border rounded p-3 mb-3"
                legend-class="float-none w-auto px-2 fw-bold fs-6 bg-primary-subtle" row-class="">
                <div class="row"> 
                    {{-- Section --}}
                    <x-form-field-wrapper class="col-lg-4 col-12" :label="__('labels.tds_category.section')" :required="true">
                        <x-input type="text" name="section" id="section" :placeholder="__('placeholders.tds_category.section')"
                            :data="$data" data-key="section" :form-mode="$formMode" />
                    </x-form-field-wrapper>
                    {{-- Category Name --}}
                    <x-form-field-wrapper class="col-lg-8 col-12" :label="__('labels.tds_category.category_name')" :required="true">
                        <x-input type="text" name="category_name" id="category_name"
                            :placeholder="__('placeholders.tds_category.category_name')" :data="$data" data-key="category_name"
                            :form-mode="$formMode" />
                    </x-form-field-wrapper>                                        
                </div> 
                <div class="row"> 
                    {{-- Rate --}}
                    <x-form-field-wrapper class="col-lg-3 col-12" :label="__('labels.tds_category.rate')" :required="true">
                        <x-input type="number" name="rate" id="rate" value="{{ $data->rate ?? '0.00' }}"
                            :placeholder="__('placeholders.tds_category.rate')" :data="$data" data-key="rate" :form-mode="$formMode" />
                    </x-form-field-wrapper>
                    {{-- type --}}
                    <x-form-field-wrapper class="col-lg-3 col-12" :label="__('labels.tds_category.type')" :required="true">
                        @php
                            $tdsTypes = config('constants.tds_category_types');
                        @endphp
                        <x-select id="type" name="type" :options="$tdsTypes"
                            :placeHolder="__('placeholders.tds_category.type')" :selected="$data->type ?? ''" :required="true"
                            :disabled="$formMode === 'view'" class="" />
                    </x-form-field-wrapper>
                    {{-- Applicable To --}}
                    <x-form-field-wrapper class="col-lg-6 col-12" :label="__('labels.tds_category.applicable_to')" :required="true">
                        @php
                            $applicableTypes = config('constants.applicable_to');
                        @endphp
                        <x-select id="applicable_to" name="applicable_to" :options="$applicableTypes"
                            :placeHolder="__('placeholders.tds_category.applicable_to')" :selected="$data->applicable_to ?? ''" :required="true"
                            :disabled="$formMode === 'view'" class="" />
                    </x-form-field-wrapper>
                </div>
                <div class="row">                    
                    {{-- Description --}}                    
                    <x-form-field-wrapper class="col-lg-12 col-12" :label="__('labels.tds_category.description')" :required="true">
                        <x-input multiline name="description" id="description"
                            :placeholder="__('placeholders.tds_category.description')" :data="$data" data-key="description"
                            :form-mode="$formMode" />
                    </x-form-field-wrapper>
                </div>                            
            </x-form-fieldset>
    </x-form>
</x-modal>

<!-- Modal End -->



<script>
    $(document).ready(function () {
        const tdsCategoryForm = document.getElementById('tds_category_form');
        if (!tdsCategoryForm) {
            console.error('Form not found: tds_category_form');
            return;
        }

        const formMode = $('#form_mode').val();

        if (formMode === 'view') return; // disable submit in view mode
        
        const tdsCategoryFormValidation = FormValidation.formValidation(tdsCategoryForm, {
            fields: {
                category_name: { validators: { notEmpty: { message: 'Please Enter Tds Category' } } },
                section: { validators: { notEmpty: { message: 'Please Enter Section' } } },
                rate: { validators: { notEmpty: { message: 'Please Enter Rate' } } },
                type: { validators: { notEmpty: { message: 'Please Select type' } } },
                applicable_to: { validators: { notEmpty: { message: 'Please Select Applicable To' } } },
                description: { validators: { notEmpty: { message: 'Please Enter Description' } } },                        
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

        $('#tds_category_form').on('submit', function (e) {
            e.preventDefault();
            tdsCategoryFormValidation.validate().then(function (status) {
                if (status !== 'Valid') return;

                let formData = $(tdsCategoryForm).serializeArray();
                console.log("formData", formData);
                                        
                let uuid = $('#uuid').val();
                let url = formMode === 'create' ? tdsCategoryStore : tdsCategoryUpdate(uuid);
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
                        $('#tds_category_modal').modal('hide');
                        notyf.open({ type: 'success', message: response.message ?? (formMode === 'create' ? 'Saved successfully!' : 'Updated successfully!') });

                        if ($.fn.dataTable.isDataTable('#tds_category_table')) {
                            var table = $('#tds_category_table').DataTable();
                            table.draw(false);
                        }


                    },
                    error: function (xhr) {
                        $('.text-danger').remove();
                        if (xhr.status === 422) {                            
                            $.each(xhr.responseJSON.errors, function (key, messages) {
                                let input = $(`#tds_category_form [name="${key}"]`);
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

        const select2Ids = ['type', 'applicable_to',];

        select2Ids.forEach(element => {
            let id = `#${element}`;
            $(id).select2({
                dropdownParent: $('#tds_category_modal')
            });

            $(id).on("select2:open", function () {
                let searchInput = $(this).data("select2").$dropdown.find(".select2-search__field");

                searchInput.on("keydown", function (event) {
                    if (event.which === 13) {
                        $(id).select2("close");
                        if (typeof moveFocusToNextField === 'function') {
                            moveFocusToNextField($(id));
                        }
                    }
                });
            });
        });
        
         setTimeout(() => { $('#category_name').focus(); }, 400);
    });

</script>