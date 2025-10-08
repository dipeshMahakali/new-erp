@php
$data = $modalData['data'] ?? null;
$formMode = $modalData['form_mode'] ?? 'create'; // create | edit | view
@endphp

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
                    <h4 class="role-title">Set role permissions</h4>
                    {{-- <p class="text-body-secondary">Set role permissions</p> --}}
                </div>                
                <x-input type="hidden" name="id" id="id" :data="$data" value="{{ $modalData['id'] ?? '' }}" />
                <x-input type="hidden" name="form_mode" id="form_mode" :data="$data" value="{{ $formMode }}" />

                    <div class="col-12 form-control-validation mb-3 fv-plugins-icon-container">
                       <x-form-field-wrapper class="col-lg-12 col-12" :label="__('labels.role.name')"
                        :required="true">
                        <x-input type="text" name="name" id="name" :placeholder="__('placeholders.role.name')"
                            :data="$data" data-key="name" :form-mode="$formMode" />   
                        </x-form-field-wrapper>
                    </div>
                    <div class="col-12">
                        <h5 class="mb-6">Role Permissions</h5>                        
                        <div class="table-responsive">                                                      
                                <table class="table table-bordered table-flush-spacing align-middle">
                                    <thead class="table">
                                        <tr>                                                                                       
                                            <th>Role</th>
                                            <th>modules</th>
                                            <th>Permissions</th> 
                                        </tr>
                                    </thead>                                      
                                        {{-- This section is for displaying the role's name and ID. 
                                            It should only render in edit/view mode. --}}
                                        @if ($modalData['form_mode'] !== 'create')
                                            <tr class="table-primary">
                                                <td colspan="3" class="fw-bold text-primary px-2">
                                                    <i class="menu-icon icon-base ti tabler-shield"></i> {{ $modalData['roles']->name }}
                                                </td>
                                            </tr>
                                        @endif                                        
                                        {{-- Display the list of permissions --}}
                                        @foreach ($modalData['permissions'] as $module => $permissions)
                                            <tr>
                                                <td></td>
                                                <td class="fw-semibold text-heading text-nowrap align-middle">
                                                    <span class="badge bg-info bg-opacity-10 text-info px-3 py-2 fs-6">
                                                        {{ str_replace('_', ' ', ucfirst($module)) }}
                                                    </span>
                                                </td>
                                                <td>
                                                    <div class="d-flex flex-wrap gap-3">
                                                        @foreach ($permissions as $permKey => $permValue)
                                                            @php
                                                                $permissionName = is_string($permKey) ? $permValue : $permValue;
                                                                $checked = false; 
                                                                if ($modalData['form_mode'] !== 'create') {
                                                                    // For edit/view, check if the single role has the permission
                                                                    $checked = isset($modalData['data']->permissions) && in_array($permissionName, $modalData['data']->permissions->pluck('name')->toArray());
                                                                }
                                                            @endphp
                                                            <div class="form-check form-switch d-inline-flex align-items-center me-4 mb-2">
                                                                <input class="form-check-input" type="checkbox"
                                                                    {{-- Use a conditional ID for the checkbox. 'new' for create, ID for others. --}}
                                                                    id="perm_{{ $modalData['form_mode'] !== 'create' ? $modalData['data']->id : 'new' }}_{{ $permissionName }}"
                                                                    {{-- Use a conditional name for the checkbox. `permissions[]` for create. --}}
                                                                    name="permissions[{{ $modalData['form_mode'] !== 'create' ? $modalData['data']->id : 'new' }}][]"
                                                                    value="{{ $permissionName }}"
                                                                    @if($checked) checked @endif
                                                                    @if($modalData['form_mode'] === 'view') disabled @endif>
                                                                <label class="form-check-label ms-2 small text-muted"
                                                                    for="perm_{{ $modalData['form_mode'] !== 'create' ? $modalData['data']->id : 'new' }}_{{ $permissionName }}">
                                                                    {{ ucfirst(str_replace(['_', '.'], ' ', $permValue)) }}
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
                console.log(formData);

                let id = $('#id').val();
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

       
    });
   

   

</script>