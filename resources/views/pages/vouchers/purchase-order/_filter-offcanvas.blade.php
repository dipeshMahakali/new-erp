<div class="offcanvas-header">
    <h5 class="offcanvas-title" id="offcanvasResponsiveLabel">Advance Filter</h5>
    <button type="button" class="btn-close" data-bs-dismiss="offcanvas" data-bs-target="#offcanvasResponsive" aria-label="Close"></button>
</div>
<div class="offcanvas-body mx-0 flex-grow-0">
   <x-form id='purchase_order_filter_form'>
        <!-- Element Details -->
        <x-form-fieldset title=""
            fieldset-class="border-0 rounded p-3 mb-3"
            legend-class="float-none w-auto px-2 fw-bold fs-6 "
            row-class="row">
            <x-form-field-wrapper class="col-lg-6 col-6 mb-4"  :label="__('Start Date')" :required="true">
                <x-input type="input" name="start_date" id="startDate" class="date-format"
                    :placeholder="__('dd/mm/yyyy')"/>
            </x-form-field-wrapper>

            <x-form-field-wrapper class="col-lg-6 col-6 mb-4"  :label="__('End Date')" :required="true">
                <x-input type="input" name="end_date" id="endDate" class="date-format"
                    :placeholder="__('dd/mm/yyyy')"/>
            </x-form-field-wrapper>

            <x-form-field-wrapper class="col-lg-12 col-sm-6 col-md-6 mb-4" :label="__('P. O. Status')"
                :required="true">
                @php
                    $status = ['0'=>'All','1'=>'Pending','2'=>'Completed'];
                @endphp
                <x-select id="status" name="status" :options="$status"
                    :placeHolder="__('Select Status ')" 
                     class="form-select select2" />
            </x-form-field-wrapper>

        </x-form-fieldset>
        
        <div class="offcanvas-footer position-absolute bottom-0 end-0 flex-grow-0">
            <!-- Filter button with filter icon -->
            <button type="submit" class="btn btn-dark btn-md me-2" data-bs-toggle="tooltip" data-bs-placement="top"
            title="Apply Filter">
                <i class="fas fa-filter"></i>Apply Filter
            </button>
        </div>
    </x-form>
</div>