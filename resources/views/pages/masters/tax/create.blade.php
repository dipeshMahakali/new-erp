<div class="modal fade" id="masterModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header border border-1">
        <h5 id="masterModalTitle" class="text-primary-emphasis"></h5>
        {{-- <button type="button" class="btn-close" data-bs-dismiss="modal"></button> --}}
      </div>
      <div class="modal-body border border-1" id="masterModalBody">
<form>
<div class="row g-3">

<!-- Name -->
<div class="col-12 col-sm-6 col-md-4">
  <label class="form-label" for="name">Name</label>
  <input type="text" id="name" name="name" class="form-control" placeholder="Enter name" required>
</div>

<!-- Type -->
<div class="col-12 col-sm-6 col-md-4">
  <label class="form-label" for="type">Type</label>
<select name="type" id="Selecttype" class="form-select select2" required>
  <option value="" selected>Select type</option>
  <option value="goods">Goods</option>
  <option value="service">Service</option>
</select>
</div>

<!-- Empty space for alignment -->
<div class="col-12 col-md-4"></div>

<!-- Tax Details -->
<div class="col-12">
  <fieldset class="border rounded p-3">
    <legend class="float-none w-auto px-2 fw-bold fs-6 bg-primary-subtle">GST Rate Info</legend>

<div class="row g-3">
  <div class="col-12 col-sm-4">
    <label for="igst" class="form-label">IGST(%)</label>
    <input type="number" class="form-control enter-input number" id="igst" name="igst"
      placeholder="For Inter-State Transaction" value="0.00" min="0" step="0.01">
  </div>

<div class="col-12 col-sm-4">
  <label for="cgst" class="form-label">CGST(%)</label>
  <input type="number" class="form-control enter-input number" value="0.00" id="cgst" name="cgst"
    placeholder="For Local Transaction" min="0" step="0.01">
</div>

<div class="col-12 col-sm-4">
  <label for="sgst" class="form-label">SGST(%)</label>
  <input type="number" class="form-control enter-input number" value="0.00" id="sgst" name="sgst"
    placeholder="For Local Transaction" min="0" step="0.01">
</div>
</div>
</fieldset>
</div>

</div>
</form>
</div>
<div class="modal-footer  mt-2">
  <button type="submit" form="masterForm" class="btn btn-primary">Save</button>
  <button type="reset" class="btn btn-label-danger waves-effect" data-bs-dismiss="modal">Cancel</button>
</div>
</div>
</div>
</div>