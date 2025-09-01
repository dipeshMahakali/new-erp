@php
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
                          <label class="form-label" for="name">{{ __('labels.account_group.name') }}</label>
                          <input type="text" id="name" name="name" class="form-control"
                                 placeholder="Enter group name"
                                 value="{{ $data->name ?? '' }}"
                                 {{ $formMode === 'view' ? 'readonly' : '' }}
                                 required>
                      </div>


                      <!-- Group Type -->
                      <div class="col-12 col-sm-6 col-md-4 form-control-validation">
                          <label class="form-label" for="type">{{ __('labels.account_group.type') }}</label>
                          @php
                                $accountGroup = config('constants.account_group_types');
                            @endphp

                            <select id="accountGroupType"
                                    name="type"
                                    class="form-select select2"
                                    {{ $formMode==='view' ? 'disabled' : '' }}
                                    required>
                                <option value="">Select Group</option>
                                @foreach($accountGroup as $key => $label)
                                    <option value="{{ $key }}" {{ ($data->type ?? '') === $key ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                      </div>

                      <!-- Parent Group -->
                      <div class="col-12 col-sm-6 col-md-8 form-control-validation">
                          <label class="form-label" for="parent_id">{{ __('labels.account_group.parent') }}</label>
                          <select name="parent_id" id="accountParentGroup" class="form-select select2"
                                  {{ $formMode === 'view' ? 'disabled' : '' }}>
                                  <option value="0" {{ ($data->parent_id ?? 0) == 0 ? 'selected' : '' }}>-- Primary Group --</option>
                                @foreach($modalData['parentGroups'] as $group)
                                    <option value="{{ $group->id }}" {{ ($data->parent_id ?? '') == $group->id ? 'selected' : '' }}>
                                        {{ $group->name }}
                                    </option>
                                @endforeach
                          </select> 
                      </div>
                  </div>
              </form>
          </div>

          <div class="modal-footer mt-2">
              @if($formMode !== 'view')
                  <button type="submit" form="accountGroupForm" class="btn btn-primary" id="saveBtn">
                      <span class="spinner-border spinner-border-sm d-none me-1" role="status" aria-hidden="true"></span>
                      <span class="btn-text">
                          {{ $formMode === 'edit' ? __('buttons.common.update') : __('buttons.common.save') }}
                      </span>
                  </button>
              @endif

              <button type="button" class="btn btn-label-danger waves-effect" data-bs-dismiss="modal">
                  {{ __('buttons.common.cancel') }}
              </button>
          </div>
      </div>
  </div>
</div>
<script>
    $(document).ready(function() {
        const accountGroupForm = document.getElementById('accountGroupForm');
        const formMode = $('#formMode').val();
    
        if(formMode === 'view') return; // disable submit in view mode
    
        const accountGroupFormValidation = FormValidation.formValidation(accountGroupForm, {
            fields: {
                name: { validators: { notEmpty: { message: 'Please enter Account Group name' } } },
                type: { validators: { notEmpty: { message: 'Please Select Group Type' } } }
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
    
        $('#accountGroupForm').on('submit', function(e) {
            e.preventDefault();
            accountGroupFormValidation.validate().then(function(status) {
                if (status !== 'Valid') return;
    
                let formData = $(accountGroupForm).serialize();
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
                        $('#accountGroupModal').modal('hide');
                        notyf.open({ type: 'success', message: response.message ?? (formMode === 'create' ? 'Saved successfully!' : 'Updated successfully!') });
    
                        if (typeof LaravelDataTables !== "undefined" && LaravelDataTables["account-group-table"]) {
                            LaravelDataTables["account-group-table"].draw();
                        }
                    },
                    error: function(xhr) {
                        $('.text-danger').remove();
                        if(xhr.status === 422) {
                            $.each(xhr.responseJSON.errors, function(key, messages) {
                                let input = $(`#accountGroupForm [name="${key}"]`);
                                if(input.length) input.after(`<span class="text-danger">${messages[0]}</span>`);
                            });
                        } else {
                            notyf.open({ type: 'error', message: xhr.responseJSON?.message ?? 'Oops, something went wrong!' });
                        }
                    },
                    complete: function() {
                        setLoading("#saveBtn", false,
                            formMode === 'create' ? "Saving" : "Updating",
                            formMode === 'create' ? "Save" : "Update"
                        );
                    }
                });
            });
        });
        
        $('#accountGroupModal').on('shown.bs.modal', function () {
        initAjaxSelect2($('#accountGroupType'), {
            placeholder: 'Group Type',
            dropdownParent: $('#accountGroupModal'),
            ajax: {
                url: "{{ route('lookup.accountGroupType') }}",
                dataType: 'json',
                delay: 250,
                data: params => ({ q: params.term || '' }),
                processResults: data => ({ results: data.results || [] }),
                cache: true
            }
        });
        
        initAjaxSelect2($('#accountParentGroup'), {
            placeholder: 'Select Parent Group',
            dropdownParent: $('#accountGroupModal'),
            ajax: {
                url: "{{ route('lookup.accountParentGroup') }}",
                dataType: 'json',
                delay: 250,
                data: params => ({ q: params.term || '' }),
                processResults: data => ({ results: data.results || [] }),
                cache: true
            }
        });
    });
        setTimeout(() => { $('#name').focus(); }, 400);
    });
    </script>