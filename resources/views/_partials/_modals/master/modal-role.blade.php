@php
$data = $modalData['data'] ?? null;
$formMode = $modalData['form_mode'] ?? 'create'; // create | edit | view
@endphp
<style>
.table-container {
  max-height: 580px;
  scrollbar-color: rgb(7 190 214) #f5f5f5;
  overflow-y: auto;
  border: 1px solid #ccc;
}
table {
  width: 100%;  
}
thead tr, th {
  position: sticky;
  top: 0;    
  background-color: #ffffff;
  color: #333;
  z-index: 1; 
}
th, td {
  padding: 12px 15px;
  text-align: left;
}
.AdministratorAccess{
    font-size: 12px;
}
.modal-body{
    padding-top:1px !important;   
}
</style>
<!-- Modal Start -->
<x-modal id="role_modal" :title="$modalData['title'] ?? ''" size="modal-fullscreen" :footer-buttons="[
        [
            'type' => 'submit',
            'form' => 'role_form',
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
    <x-form id="role_form">
        {{-- <div class="row g-3"> --}}                   
            <div class="modal-body">                
                <div class="text-center mb-6">                    
                </div>                
                <x-input type="hidden" name="id" id="id" :data="$data" value="{{ $modalData['id'] ?? '' }}" />
                <x-input type="hidden" name="form_mode" id="form_mode" :data="$data" value="{{ $formMode }}" />

                    <div class="col-12 form-control-validation mb-3 fv-plugins-icon-container">
                       <x-form-field-wrapper class="col-lg-4 col-12" :label="__('labels.role.name')"
                        :required="true">
                        <x-input type="text" name="name" id="name" :placeholder="__('placeholders.role.name')"
                            :data="$data" data-key="name" :form-mode="$formMode" />   
                        </x-form-field-wrapper>
                    </div>
                    <div class="col-12">
                        <h5 class="mb-6">Role Permissions </br>
                            <dev class="text-nowrap fw-medium AdministratorAccess">
                                Administrator Access
                                <i class="icon-base ti tabler-info-circle icon-xs" id="info-icon" data-bs-toggle="tooltip" data-bs-placement="top"
                                    aria-label="Allows a full access to the system" data-bs-original-title="Allows a full access to the system"></i>
                            </dev>
                        </h5>                                                      
                        <div class="table-responsive table-container">  
                                <table class="table table-flush-spacing align-middle">
                                    <thead class="">                                       
                                        <tr>                                           
                                            <th colspan="1">modules</th>
                                            <th colspan="2">Permissions</th>  
                                            <th colspan="2">
                                                <div class="d-flex justify-content-end">
                                                    <div class="form-check mb-0">
                                                        <input class="form-check-input" type="checkbox" id="selectAll">
                                                        <label class="form-check-label" for="selectAll"> Select All</label>
                                                    </div>
                                                </div>
                                            </th>
                                        </tr>
                                    </thead>                                                                                                                  
                                    <tbody class="table-responsive px-5">                                       
                                        {{-- Display the list of permissions --}}
                                        @foreach ($modalData['permissions'] as $module => $permissions)
                                            <tr>
                                                {{-- Row selector checkbox and module name --}}
                                                <td class="fw-semibold text-heading text-nowrap align-middle p-5">
                                                    <div class="d-flex align-items-center gap-2">
                                                        {{-- Row checkbox --}}
                                                        <input type="checkbox" class="form-check-input row-checkbox" id="module-{{ $module }}" data-module="{{ $module }}">
                                                        {{-- Module Name --}}
                                                        <span class="badge bg-info bg-opacity-10 text-info px-3 py-2 fs-6">
                                                            {{ str_replace('_', ' ', ucfirst($module)) }}
                                                        </span>
                                                    </div>
                                                </td>
                                                {{-- Permissions list --}}
                                                <td>
                                                    <div class="d-flex flex-wrap gap-3">
                                                        @foreach ($permissions as $permKey => $permValue)
                                                            @php
                                                                $permissionName = is_string($permKey) ? $permValue : $permValue;
                                                                // ForceDelete skip
                                                                if (str_contains($permissionName, 'forceDelete')) {
                                                                    continue;
                                                                }
                                                                $checked = false;
                                                                if ($modalData['form_mode'] !== 'create' && isset($modalData['data']->permissions)) {
                                                                    // Check if the current role has this permission
                                                                    $checked = $modalData['data']->permissions->contains('name', $permissionName);
                                                                }
                                                            @endphp
                                                            <div class="form-check form-switch roles d-inline-flex align-items-center me-4 mb-2">
                                                                <input class="form-check-input permission-checkbox" type="checkbox"
                                                                    data-module="{{ $module }}"
                                                                    id="perm_{{ $modalData['form_mode'] !== 'create' ? $modalData['data']->id : 'new' }}_{{ $permissionName }}"
                                                                    name="permissions[{{ $modalData['form_mode'] !== 'create' ? $modalData['data']->id : 'new' }}][]"
                                                                    value="{{ $permissionName }}"
                                                                    @if($checked) checked @endif
                                                                    @if($modalData['form_mode'] === 'view') disabled @endif
                                                                    >
                                                                <label class="form-check-label ms-2 small text-muted"
                                                                    for="perm_{{ $modalData['form_mode'] !== 'create' ? $modalData['data']->id : 'new' }}_{{ $permissionName }}">
                                                                    {{ ucfirst(str_replace('_', ' ', explode(' ', str_replace(['.'], ' ', $permValue))[1])) }}
                                                                </label>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>                                    
                                </table> 
                        </div>                                                               
                    </div>                                                   
            </div>
    </x-form>
</x-modal>

<script>
    $(document).ready(function () {       
        const roleForm = document.getElementById('role_form');
        if (!roleForm) {
            console.error('Form not found: Role form');
            return;
        }

        const formMode = $('#form_mode').val();

        if (formMode === 'view') return; // disable submit in view mode

        const roleFormValidation = FormValidation.formValidation(roleForm, {
            fields: {
                name: { validators: { notEmpty: { message: 'Please Enter role Name' } } },                                                                                                                                                           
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

        $('#role_form').on('submit', function (e) {
            e.preventDefault();
            roleFormValidation.validate().then(function (status) {
                if (status !== 'Valid') return;               

                let formData = $(roleForm).serializeArray();
<<<<<<< HEAD
=======
                
>>>>>>> 0e45289 (fix(roles):add capitalization in role name and error fix in role update)
                let id = $('#id').val();
                console.log(id);
                let url = formMode === 'create' ? roleStore : roleUpdate(id);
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
                        $('#role_modal').modal('hide');
                        notyf.open({ type: 'success', message: response.message ?? (formMode === 'create' ? 'Saved successfully!' : 'Updated successfully!') });

                        if ($.fn.dataTable.isDataTable('#role_table')) {
                            var table = $('#role_table').DataTable();
                            table.draw(false);
                        }


                    },
                    error: function (xhr) {
                        $('.text-danger').remove();
                        if (xhr.status === 422) {
                            $.each(xhr.responseJSON.errors, function (key, messages) {
                                let input = $(`#role_form [name="${key}"]`);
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

        
        setTimeout(() => { $('#name').focus(); }, 400);   
        
        const infoIcon = document.getElementById('info-icon');
        if (infoIcon) {            
            const tooltip = new bootstrap.Tooltip(infoIcon, {
                trigger: 'manual', // Set the trigger to manual
                placement: 'top',
                title: 'Allows a full access to the system'
            });
            
            infoIcon.addEventListener('mouseenter', function () {
                tooltip.show();
            });

            infoIcon.addEventListener('mouseleave', function () {
                tooltip.hide();
            });
        } else {
            console.warn('Icon not found: info-icon');
        }     
         selectAllCheckBox();        
});

function selectAllCheckBox(){
    const selectAllCheckbox = document.getElementById('selectAll');
    const allPermissionCheckboxes = document.querySelectorAll('.permission-checkbox');
    const rowCheckboxes = document.querySelectorAll('.row-checkbox');

    // Reusable function to calculate state for a group of checkboxes
    const calculateGroupState = (groupCheckboxes) => {
        const totalPermissions = groupCheckboxes.length;
        const checkedPermissions = Array.from(groupCheckboxes).filter(cb => cb.checked).length;
        const disabledPermissions = Array.from(groupCheckboxes).filter(cb => cb.disabled).length;
        const totalSelectable = totalPermissions - disabledPermissions;

        return {
            allChecked: checkedPermissions > 0 && checkedPermissions === totalSelectable,
            indeterminate: checkedPermissions > 0 && checkedPermissions < totalSelectable,
        };
    };

    // Update the master "Select All" checkbox state
    const updateSelectAllState = () => {
        if (!selectAllCheckbox) return;
        const state = calculateGroupState(allPermissionCheckboxes);
        selectAllCheckbox.checked = state.allChecked;
        selectAllCheckbox.indeterminate = state.indeterminate;
    };

    // Update a specific row's checkbox state
    const updateRowState = (rowCheckbox) => {
        const module = rowCheckbox.dataset.module;
        const modulePermissionCheckboxes = document.querySelectorAll(`.permission-checkbox[data-module="${module}"]`);
        const state = calculateGroupState(modulePermissionCheckboxes);
        rowCheckbox.checked = state.allChecked;
        rowCheckbox.indeterminate = state.indeterminate;
    };

    // Event listener for the master "Select All" checkbox
    if (selectAllCheckbox) {
        selectAllCheckbox.addEventListener('change', (event) => {
            const isChecked = event.target.checked;
            allPermissionCheckboxes.forEach(checkbox => {
                if (!checkbox.disabled) {
                    checkbox.checked = isChecked;
                }
            });
            // --- FIX APPLIED HERE ---
            rowCheckboxes.forEach(checkbox => {
                if (!checkbox.disabled) {
                    checkbox.checked = isChecked; // Set the checked state
                    checkbox.indeterminate = false; // Clear indeterminate state
                }
            });
        });
    }

    // Event listener for each row's checkbox
    rowCheckboxes.forEach(rowCheckbox => {
        rowCheckbox.addEventListener('change', (event) => {
            const isChecked = event.target.checked;
            const module = event.target.dataset.module;
            const modulePermissionCheckboxes = document.querySelectorAll(`.permission-checkbox[data-module="${module}"]`);
            modulePermissionCheckboxes.forEach(checkbox => {
                if (!checkbox.disabled) {
                    checkbox.checked = isChecked;
                }
            });
            updateSelectAllState();
        });
    });

    // Event listener for each individual permission checkbox
    allPermissionCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', () => {
            const module = checkbox.dataset.module;
            const rowCheckbox = document.getElementById(`module-${module}`);
            if (rowCheckbox) {
                updateRowState(rowCheckbox);
            }
            updateSelectAllState();
        });
    });

    // --- Initialization: Call the update functions once on load ---
    rowCheckboxes.forEach(updateRowState);
    updateSelectAllState();
}
</script>