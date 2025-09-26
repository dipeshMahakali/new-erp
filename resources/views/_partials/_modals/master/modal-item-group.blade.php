@php
$data = $modalData['data'] ?? null;
$formMode = $modalData['form_mode'] ?? 'create'; // create | edit | view
@endphp

<!-- Modal Start -->
<x-modal id="item_group_modal" :title="$modalData['title'] ?? ''" size="modal-lg" :footer-buttons="[
        [
            'type' => 'submit',
            'form' => 'item_group_form',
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
    <x-form id="item_group_form">
        {{-- <div class="row g-3"> --}}
            {{-- Hidden Inputs --}}
            <x-input type="hidden" name="uuid" id="uuid" :data="$data" value="{{ $modalData['uuid'] ?? '' }}" />
            <x-input type="hidden" name="form_mode" id="form_mode" :data="$data" value="{{ $formMode }}" />

            <!-- Item Group Details -->
            <x-form-fieldset title="{{ __('labels.item_group.group_details') }}" fieldset-class="border rounded p-3 mb-3"
                legend-class="float-none w-auto px-2 fw-bold fs-6 bg-primary-subtle" row-class="">

                <x-form-field-wrapper class="col-lg-6 col-sm-6 col-md-6" :label="__('labels.item_group.name')"
                    :required="true">
                    <x-input type="text" name="name" id="name" :placeholder="__('placeholders.item_group.name')" :data="$data"
                        data-key="name" :form-mode="$formMode" />
                </x-form-field-wrapper>

            </x-form-fieldset>

    </x-form>
</x-modal>

<!-- Modal End -->

<script>
    $(document).ready(function() {
        
    const itemGroupForm = document.getElementById('item_group_form');
       if (!itemGroupForm) {
        console.error('Form not found: item_group_form');
        return;
    }
    
    const formMode = $('#form_mode').val();

    if(formMode === 'view') return; // disable submit in view mode

    const itemGroupFormValidation = FormValidation.formValidation(itemGroupForm, {
        fields: {
            name: { validators: { notEmpty: { message: 'Please Enter Item name' } } },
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

    $('#item_group_form').on('submit', function(e) {
        e.preventDefault();
        itemGroupFormValidation.validate().then(function(status) {
            if (status !== 'Valid') return;

            let formArray = $(itemGroupForm).serializeArray();
            
            let uuid = $('#uuid').val();
            let url = formMode === 'create' ? itemGroupStore : itemGroupUpdate(uuid);
            let method = formMode === 'create' ? 'POST' : 'PUT';
            // console.log("URL:", url); // Debugging line to check the URL
            
            $.ajax({
                url: url,
                type: method,
                data: formArray,
                beforeSend: function() {
                    setLoading("#save_btn", true,
                        formMode === 'create' ? "Saving.." : "Updating..",
                        formMode === 'create' ? "Save" : "Update"
                    );
                },
                success: function(response) {
                    $('#item_group_modal').modal('hide');
                    notyf.open({ type: 'success', message: response.message ?? (formMode === 'create' ? 'Saved successfully!' : 'Updated successfully!') });

                    if ($.fn.dataTable.isDataTable('#item_group_table')) {
                        var table = $('#item_group_table').DataTable(); 
                        table.draw(false); 
                    }


                },
                error: function(xhr) {
                    $('.text-danger').remove();
                    if(xhr.status === 422) {
                        $.each(xhr.responseJSON.errors, function(key, messages) {
                            let input = $(`#item_group_form [name="${key}"]`);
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
    // Focus on the first input when modal is shown
    setTimeout(() => { $('#name').focus(); }, 400);
});

</script>