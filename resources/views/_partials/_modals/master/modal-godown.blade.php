@php
$data = $modalData['data'] ?? null;
$formMode = $modalData['form_mode'] ?? 'create'; // create | edit | view
@endphp

<!-- Modal Start -->
<x-modal id="godown_modal" :title="$modalData['title'] ?? ''" size="modal-lg" :footer-buttons="[
        [
            'type' => 'submit',
            'form' => 'godown_form',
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
    <x-form id="godown_form">
        {{-- <div class="row g-3"> --}}
            {{-- Hidden Inputs --}}
            <x-input type="hidden" name="uuid" id="uuid" :data="$data" value="{{ $modalData['uuid'] ?? '' }}" />
            <x-input type="hidden" name="form_mode" id="form_mode" :data="$data" value="{{ $formMode }}" />

            <!-- Godown Details -->
            <x-form-fieldset title="{{ __('labels.godown.godown_details') }}"
                fieldset-class="border rounded p-3 mb-3"
                legend-class="float-none w-auto px-2 fw-bold fs-6 bg-primary-subtle" row-class="">
                <div class="row">
                    {{-- Destination Name --}}                    
                    <x-form-field-wrapper class="col-lg-6 col-12" :label="__('labels.godown.destination_id')" :required="true">
                        <x-select id="destination_id" name="destination_id" :options="$modalData['destination_id']->pluck('name', 'id')"
                            :placeHolder="__('placeholders.godown.destination_id')" :selected="$data->destination_id ?? '' " :required="true"
                            :disabled="$formMode === 'view'" class=""/>
                    </x-form-field-wrapper>
                    {{-- Godown Name --}}
                    <x-form-field-wrapper class="col-lg-6 col-12" :label="__('labels.godown.godown_name')"  :required="true">
                        <x-input type="text" name="godown_name" id="godown_name"
                            :placeholder="__('placeholders.godown.godown_name')" :data="$data"
                            data-key="godown_name" :form-mode="$formMode" />
                    </x-form-field-wrapper>                                
                    {{-- Remark --}}
                    <x-form-field-wrapper class="col-lg-6 col-12" :label="__('labels.godown.remark')">
                        <x-input type="text" name="remark" id="remark" :placeholder="__('placeholders.godown.remark')" :data="$data"
                            data-key="remark" :form-mode="$formMode" />
                    </x-form-field-wrapper>
                </div>
            
            </x-form-fieldset>            
    </x-form>
</x-modal>

<!-- Modal End -->



<script>
    $(document).ready(function () {
        const godownForm = document.getElementById('godown_form');
        if (!godownForm) {
            console.error('Form not found: godown form');
            return;
        }

        const formMode = $('#form_mode').val();

        if (formMode === 'view') return; // disable submit in view mode

        const godownFormValidation = FormValidation.formValidation(godownForm, {
            fields: {
                destination_id: { validators: { notEmpty: { message: 'Please Select Destination Name' } } },                                                               
                godown_name: { validators: { notEmpty: { message: 'Please Enter Godown Name' } } },                                                                              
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

        $('#godown_form').on('submit', function (e) {
            e.preventDefault();
            godownFormValidation.validate().then(function (status) {
                if (status !== 'Valid') return;               

                let formData = $(godownForm).serializeArray();
                console.log(formData);

                let uuid = $('#uuid').val();
                let url = formMode === 'create' ? godownStore : godownUpdate(uuid);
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
                        $('#godown_modal').modal('hide');
                        notyf.open({ type: 'success', message: response.message ?? (formMode === 'create' ? 'Saved successfully!' : 'Updated successfully!') });

                        if ($.fn.dataTable.isDataTable('#godown_table')) {
                            var table = $('#godown_table').DataTable();
                            table.draw(false);
                        }


                    },
                    error: function (xhr) {
                        $('.text-danger').remove();
                        if (xhr.status === 422) {
                            $.each(xhr.responseJSON.errors, function (key, messages) {
                                let input = $(`#godown_form [name="${key}"]`);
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


        // Initialize select2 for dropdowns         
        const select2Ids = ['destination_id'];

        select2Ids.forEach(element => {
            let id = `#${element}`;
            $(id).select2({
                dropdownParent: $('#godown_modal')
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

        setTimeout(() => { $('#name').focus(); }, 400);

       
    });

</script>