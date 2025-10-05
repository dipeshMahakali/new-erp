<h6 class="fw-bold mb-1 x-small text-primary-emphasis d-flex align-items-center">
      📊 GST Summary
</h6>


 <div class="p-1 shadow-sm border rounded bg-white" id="gst_summary_container" style="min-height: 150px;">
     <!-- Header -->
     <div class="row text-center fw-semibold border-bottom pb-1" id="gst_header_row">
         <div class="col text-nowrap text-dark x-small">Tax Rate</div>
         <div class="col text-nowrap text-dark x-small">Taxable Amt.</div>
         <!-- Dynamic CGST/SGST or IGST columns will be inserted here -->
     </div>

     <!-- Dynamic Values Container -->
     <div id="gst_values_container"></div>

     <!-- Blank rows to maintain fixed height -->
     <div class="row text-center pt-2 small text-muted">
         <div class="col">&nbsp;</div>
         <div class="col">&nbsp;</div>
         <div class="col">&nbsp;</div>
         <div class="col">&nbsp;</div>
     </div>
     <div class="row text-center pt-2 small text-muted">
         <div class="col">&nbsp;</div>
         <div class="col">&nbsp;</div>
         <div class="col">&nbsp;</div>
         <div class="col">&nbsp;</div>
     </div>
     <div class="row text-center pt-2 small text-muted">
         <div class="col">&nbsp;</div>
         <div class="col">&nbsp;</div>
         <div class="col">&nbsp;</div>
         <div class="col">&nbsp;</div>
     </div>

     <!-- Total -->
     <div class="row text-center fw-semibold border-top pt-1" id="gst_total_row">
         <div class="col text-dark x-small">Total</div>
         <div class="col text-dark x-small" id="gst_total_taxable">0.00</div>
         <!-- Dynamic totals -->
     </div>
 </div>
