@php
$data = $modalData['data'] ?? null;
$formMode = $modalData['form_mode'] ?? 'create'; // create | edit | view
@endphp

<!-- Modal Start -->
<x-modal id="bank_configuration_modal" :title="$modalData['title'] ?? ''" size="modal-lg" :footer-buttons="[
        [
            'type' => 'submit',
            'form' => 'bank_configuration_form',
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
  <x-form id="bank_configuration_form">
    {{-- <div class="row g-3"> --}}
      {{-- Hidden Inputs --}}
      <x-input type="hidden" name="uuid" id="uuid" :data="$data" value="{{ $modalData['uuid'] ?? '' }}" />
      <x-input type="hidden" name="form_mode" id="form_mode" :data="$data" value="{{ $formMode }}" />

      <!-- Category Details -->
      <x-form-fieldset title="{{ __('labels.bank_configuration.bank_configuration_details') }}"
        fieldset-class="border rounded p-3 mb-3" legend-class="float-none w-auto px-2 fw-bold fs-6 bg-primary-subtle"
        row-class="row">

        <x-form-field-wrapper class="col-lg-4 col-sm-6 col-md-6" :label="__('labels.bank_configuration.bank_name')"
          :required="true">
          @php
          // $bankName = config('constants.bank_name');
          $bankName = $modalData['bank_detail'];

          @endphp
          <x-select id="bank_id" name="bank_id" :options="$bankName"
            :placeHolder="__('placeholders.bank_configuration.bank_name')" :selected="$data->bank_id ?? ''"
            :required="true" :disabled="$formMode === 'view'" class="" />
        </x-form-field-wrapper>

        <x-form-field-wrapper class="col-lg-4 col-sm-6 col-md-6" :label="__('labels.bank_configuration.rtgs_name')"
          :required="true">
          @php
          $rtgsName = config('constants.rtgs_name');
          @endphp
          <x-select id="rtgs_id" name="rtgs_id" :options="$rtgsName"
            :placeHolder="__('placeholders.bank_configuration.rtgs_name')" :selected="$data->rtgs_id ?? ''"
            :required="true" :disabled="$formMode === 'view'" class="" />
        </x-form-field-wrapper>

        <x-form-field-wrapper class="col-lg-4 col-sm-6 col-md-6" :label="__('labels.bank_configuration.cheque_name')"
          :required="true">
          @php
          $chequeName = config('constants.cheque_name');
          @endphp
          <x-select id="cheque_id" name="cheque_id" :options="$chequeName"
            :placeHolder="__('placeholders.bank_configuration.cheque_name')" :selected="$data->cheque_id ?? ''"
            :required="true" :disabled="$formMode === 'view'" class="" />
        </x-form-field-wrapper>
      </x-form-fieldset>

  </x-form>
</x-modal>

<!-- Modal End -->

<script>
  $(document).ready(function() {
    const bankConfigurationForm = document.getElementById('bank_configuration_form');
       if (!bankConfigurationForm) {
        console.error('Form not found: bank_configuration_form');
        return;
    }

    const formMode = $('#form_mode').val();

    if(formMode === 'view') return; // disable submit in view mode

    const bankConfigurationFormValidation = FormValidation.formValidation(bankConfigurationForm, {
        fields: {
            bank_id: { validators: { notEmpty: { message: 'Please Select Bank Name' } } },
            rtgs_id: { validators: { notEmpty: { message: 'Please Select RTGS Name' } } },
            cheque_id: { validators: { notEmpty: { message: 'Please Select Cheque Name' } } },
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

    $('#bank_configuration_form').on('submit', function(e) {
        e.preventDefault();
        bankConfigurationFormValidation.validate().then(function(status) {
            if (status !== 'Valid') return;

            let formArray = $(bankConfigurationForm).serializeArray();

            let uuid = $('#uuid').val();
            let url = formMode === 'create' ? bankConfigurationStore : bankConfigurationUpdate(uuid);
            let method = formMode === 'create' ? 'POST' : 'PUT';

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
                    $('#bank_configuration_modal').modal('hide');
                    notyf.open({ type: 'success', message: response.message ?? (formMode === 'create' ? 'Saved successfully!' : 'Updated successfully!') });

                    if ($.fn.dataTable.isDataTable('#bank_configuration_table')) {
                        var table = $('#bank_configuration_table').DataTable();
                        table.draw(false);
                    }


                },
                error: function(xhr) {
                    $('.text-danger').remove();
                    if(xhr.status === 422) {
                        $.each(xhr.responseJSON.errors, function(key, messages) {
                            let input = $(`#bank_configuration_form [name="${key}"]`);
                            if(input.length){
                              // input.after(`<span class="text-danger">${messages[0]}</span>`);
                              let select2Container = input.next('.select2-container'); // Select2 uses .select2-container
                              if (select2Container.length) {
                              // Append the error message after the custom Select2 container
                              select2Container.after(`<span class="text-danger">${messages[0]}</span>`);
                              }
                            }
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
    $('#bank_id').select2({
      dropdownParent: $('#bank_configuration_modal')
    });

    $('#bank_id').on("select2:open", function () {
    let searchInput = $(this).data("select2").$dropdown.find(".select2-search__field");

    searchInput.on("keydown", function (event) {
    if (event.which === 13) {
      $('#bank_id').select2("close");
    if (typeof moveFocusToNextField === 'function') {
      moveFocusToNextField($('#bank_id'));
      }
    }
    });
    });
    $('#rtgs_id').select2({
    dropdownParent: $('#bank_configuration_modal')
    });

    $('#rtgs_id').on("select2:open", function () {
    let searchInput = $(this).data("select2").$dropdown.find(".select2-search__field");

    searchInput.on("keydown", function (event) {
    if (event.which === 13) {
    $('#rtgs_id').select2("close");
    if (typeof moveFocusToNextField === 'function') {
    moveFocusToNextField($('#rtgs_id'));
    }
    }
    });
    });
    $('#cheque_id').select2({
    dropdownParent: $('#bank_configuration_modal')
    });

    $('#cheque_id').on("select2:open", function () {
    let searchInput = $(this).data("select2").$dropdown.find(".select2-search__field");

    searchInput.on("keydown", function (event) {
    if (event.which === 13) {
    $('#cheque_id').select2("close");
    if (typeof moveFocusToNextField === 'function') {
    moveFocusToNextField($('#cheque_id'));
    }
    }
    });
    });
    setTimeout(() => { $('#bank_id').focus(); }, 400);
});

</script>
