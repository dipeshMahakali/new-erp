@php
$data = $modalData['data'] ?? null;
$formMode = $modalData['form_mode'] ?? 'create'; // create | edit | view
@endphp

<!-- Modal Start -->
<x-modal 
    id="account_group_modal" 
    :title="$modalData['title'] ?? ''" 
    size="modal-lg"
    :footer-buttons="[
        [
            'type' => 'submit',
            'form' => 'account_group_form',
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
    <x-form id="account_group_form">
        {{-- <div class="row g-3"> --}}
            {{--  Hidden Inputs  --}}
            <x-input type="hidden" name="uuid" id="uuid" :data="$data" value="{{ $modalData['uuid'] ?? '' }}" />
            <x-input type="hidden" name="form_mode" id="form_mode" :data="$data" value="{{ $formMode }}" />

            <!-- Group Details -->
            <x-form-fieldset 
                title="{{ __('labels.account_group.group_details') }}"
                fieldset-class="border rounded p-3 mb-3"
                legend-class="float-none w-auto px-2 fw-bold fs-6 bg-primary-subtle"
                row-class="">
                <div class="row">
                    <x-form-field-wrapper class="col-12"  :label="__('labels.account_group.name')" :required="true">
                        <x-input type="text" name="name" id="name"
                            :placeholder="__('placeholders.account_group.name')"
                            :data="$data"
                            data-key="name" :form-mode="$formMode" />
                    </x-form-field-wrapper>
                </div>
                <div class="row">

                    <x-form-field-wrapper class="col-lg-3 col-12"  :label="__('labels.account_group.type')" :required="true">
                        @php
                        $taxTypes = config('constants.account_group_types');
                        @endphp
                        <x-select id="account_group_type" name="type" :options="$taxTypes" :placeHolder="__('placeholders.account_group.type')"
                            :selected="$data->type ?? ''" :required="true" :disabled="$formMode === 'view'"
                            class="" />
                    </x-form-field-wrapper>
    
                    <x-form-field-wrapper class="col-lg-3 col-12"  :label="__('labels.account_group.primary_group_confirm')" :required="true">
                        @php
                            $confirmation = [
                                "yes" => "Yes",
                                "no" => "No"
                            ];
    
                            if (isset($data)) {
                                // edit flow
                                $selectedConfirmation = $data->parent_id ? 'no' : 'yes';
                            } else {
                                // create flow
                                $selectedConfirmation = 'no';
                            }
                            
                        @endphp
    
                        <x-select id="is_primary" name="is_primary" :options="$confirmation"
                            :selected="$selectedConfirmation" :required="true" :disabled="$formMode === 'view'" :placeHolder="__('placeholders.account_group.confirmation_for_primary_group')"
                            class="" />
                    </x-form-field-wrapper>
    
                    <x-form-field-wrapper class="col-lg-6 col-12"  :label="__('labels.account_group.parent')" :required="true" id="parent_selection_section">
    
                        <x-select id="parent_id" name="parent_id" :options="collect($modalData['parentGroups']->pluck('name', 'id'))"
                            :placeHolder="__('placeholders.account_group.parent_group')"
                            :selected="$data->parent_id ?? ''" :required="true" :disabled="$formMode === 'view'"
                            class="" />
    
                    </x-form-field-wrapper>
                </div>
            </x-form-fieldset>
    </x-form>
</x-modal>

<!-- Modal End -->


{{-- @php
    $data = $modalData['data'] ?? null;
    $formMode = $modalData['form_mode'] ?? 'create'; // create | edit | view
@endphp
<div class="modal fade" id="accountGroupModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
  <div class="modal-dialog modal-md">
      <div class="modal-content">
          <div class="modal-header border border-1 bg-secondary-subtle">
              <h5 id="accountGroupModalTitle" class="text-primary-emphasis fw-bold font-monospace">
                  {{ $modalData['title'] ?? '' }}
              </h5>
          </div>

          <div class="modal-body border border-1">
              <form id="accountGroupForm">
                  <div class="row g-3">
                      <input type="hidden" name="uuid" value="{{ $modalData['uuid'] ?? '' }}" id="uuid">
                      <input type="hidden" id="formMode" value="{{ $formMode }}">

                      <!-- Group Name -->
                      <div class="col-12 col-sm-6 col-md-12 form-control-validation">
                        <x-label for="name" :required="true" :text="__('labels.account_group.name')" />
                        <x-input type="text" name="name" id="name" placeholder="Enter Group Name" :data="$data"
                                data-key="name" :form-mode="$formMode" />
                      </div>


                      <!-- Group Type -->
                      <div class="col-12 col-sm-6 col-md-4 form-control-validation">
                        <x-label for="type" :required="true" :text="__('labels.account_group.type')" />
                            @php
                                $accountGroup = config('constants.account_group_types');
                            @endphp
                            <x-select
                                id="accountGroupType"
                                name="type"
                                :options="$accountGroup"
                                :selected="$data->type ?? ''"
                                :required="true"
                                :disabled="$formMode === 'view'"
                                class=""
                            />
                      </div>

                      <!-- Parent Group -->
                      <div class="col-12 col-sm-6 col-md-8 form-control-validation">
                            <x-label for="parent_id" :text="__('labels.account_group.parent')" />
                            <x-select
                                name="parent_id"
                                :options="collect([0 => '-- Primary Group --'])->union($modalData['parentGroups']->pluck('name', 'id'))"
                                :selected="$data->parent_id ?? 0"
                                :readonly="$formMode === 'view'"
                                id="accountParentGroup"
                            />
                      </div>
                  </div>
              </form>
          </div>

          <div class="modal-footer mt-2">
            @if($formMode !== 'view')
                <x-button type="submit" form="accountGroupForm" id="saveBtn" class="btn btn-primary btn-sm"
                    :icon="$formMode === 'edit' 
                        ? 'icon-base ti tabler-edit icon-sm' 
                        : 'icon-base ti tabler-device-floppy icon-sm'" :form-mode="$formMode" :save-label="__('buttons.common.save')"
                    :edit-label="__('buttons.common.update')" />

            @endif

            <x-button :label="__('buttons.common.close')" type="button"
                    class="btn btn-sm fw-bold btn-outline-secondary text-dark border-1 waves-effect"
                    icon="icon-base ti tabler-x icon-sm" :spinner="false" data-bs-dismiss="modal" />
          </div>
      </div>
  </div>
</div> --}}
<script>
    $(document).ready(function() {
        const accountGroupForm = document.getElementById('account_group_form');
        const formMode = $('#form_mode').val();
    
        if(formMode === 'view') return; // disable submit in view mode
    
        const accountGroupFormValidation = FormValidation.formValidation(accountGroupForm, {
            fields: {
                name: { validators: { notEmpty: { message: 'Please enter Account Group name' } } },
                type: { validators: { notEmpty: { message: 'Please Select Group Type' } } },
                parent_id: {
                validators: {
                    callback: {
                        message: 'Please select Parent Group',
                        callback: function(input) {
                            const value = input.value;
                            const isPrimary = $('#is_primary').val();
                            if (isPrimary === 'no') {
                                return {
                                    valid: value !== null && value !== ''
                                };
                            }
                            return { valid: true };
                        }
                    }
                }
            },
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
    
        $('#account_group_form').on('submit', function(e) {
            e.preventDefault();
            accountGroupFormValidation.validate().then(function(status) {
                if (status !== 'Valid') return;
    
                let formData = $(accountGroupForm).serializeArray();

                let uuid = $('#uuid').val();
                let url = formMode === 'create' ? accountGroupStore : accountGroupUpdate(uuid);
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

                        $('#account_group_modal').modal('hide');

                        notyf.open({ type: 'success', message: response.message ?? (formMode === 'create' ? 'Saved successfully!' : 'Updated successfully!') });

                        if ($.fn.dataTable.isDataTable('#account_group_table')) {
                            var table = $('#account_group_table').DataTable(); 
                            table.draw(false); 
                        }
                    },
                    error: function(xhr) {
                        $('.text-danger').remove();
                        if(xhr.status === 422) {
                            $.each(xhr.responseJSON.errors, function(key, messages) {
                                let input = $(`#account_group_form [name="${key}"]`);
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

        $('#account_group_type').select2({
            dropdownParent: $('#account_group_modal')
        });
        
        $('#account_group_type').on("select2:open", function () {
            let searchInput = $(this).data("select2").$dropdown.find(".select2-search__field");

            searchInput.on("keydown", function (event) {
                if (event.which === 13) {
                    $('#account_group_type').select2("close");
                    if (typeof moveFocusToNextField === 'function') {
                        moveFocusToNextField($('#account_group_type'));
                    }
                }
            });
        });

            $('#is_primary').select2({
            dropdownParent: $('#account_group_modal')
        });
        
        $('#is_primary').on("select2:open", function () {
            let searchInput = $(this).data("select2").$dropdown.find(".select2-search__field");

            searchInput.on("keydown", function (event) {
                if (event.which === 13) {
                    $('#is_primary').select2("close");
                    if (typeof moveFocusToNextField === 'function') {
                        moveFocusToNextField($('#is_primary'));
                    }
                }
            });
        });

        $('#parent_id').select2({
            dropdownParent: $('#account_group_modal')
        });
        
        $('#parent_id').on("select2:open", function () {
            let searchInput = $(this).data("select2").$dropdown.find(".select2-search__field");

            searchInput.on("keydown", function (event) {
                if (event.which === 13) {
                    $('#parent_id').select2("close");
                    if (typeof moveFocusToNextField === 'function') {
                        moveFocusToNextField($('#parent_id'));
                    }
                }
            });
        });

        $('#is_primary').on('change', toggleParentSelectionSection);
        
        setTimeout(() => { $('#name').focus(); }, 400);
    });

    toggleParentSelectionSection();

    function toggleParentSelectionSection() {
        const isPrimary = $('#is_primary').val();
        const parentId = $('#parent_id').val();

        console.log("isPrimary", isPrimary, "parentId", parentId);

        if (isPrimary === 'no') {
            $('#parent_selection_section').show();
        } else {
            $('#parent_selection_section').hide();
            $('#parent_id').val(''); // clear parent selection if it's primary
        }
    }
</script>