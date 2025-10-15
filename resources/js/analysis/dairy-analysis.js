
import { initializeSelect2Fields } from "../utilities";
document.addEventListener('DOMContentLoaded', function () {    
    const select2FieldClasses = ['findArea', 'condition_id'];
    initializeSelect2Fields(select2FieldClasses, '.');
    
    $('.findArea').trigger('focus');
    $('#printPdf').addClass('d-none');
    $('#sendEmail').addClass('d-none');
    
    
    $('#findDetails').on('click',function (){
        let bill_no=Number($('.findArea').val());
        
        if (bill_no){
            $.ajax({
                type: "post",
                url:  '/analysis/dairy-analysis/get-details',
                data: {
                        bill_no: bill_no,
                    },
                success:function(response){
                    if (response.success) {
                        populateDairyAnalysisData(response);
                    } else {
                        alert("No data found for this bill number.");
                    }
                },
                error: function () {
                    alert("Something went wrong while fetching data.");
                }
            })
        }
        else{
            Swal.fire({
                icon: "error",
                title: "Oops...",
                text: 'You have not selected bill no.',
                confirmButtonText: 'OK'
            });
        }
    });
    // Cancel Button Functionality
    $('#cancelBtn').on('click',function (){
        $('.findArea').val('Bill No').trigger('change');
         // 🧾 --- Removing SALES DATA ---
        $("[id='sale_bill_no']").text('');
        $("[id='sale_date']").text('');
        $("[id='sale_name']").text('');
        $("[id='sale_gross_qnt']").text('');
        $("[id='sale_tax_rate']").text('');
        $("[id='sale_grn_no']").text('');
        $("[id='sale_vehicle_no']").text('');
        $("[id='sale_city']").text('');
        $("[id='sale_amount']").text('');

        // 🧾 ---Removing PURCHASE DATA ---
        $("[id='purchase_bill_no']").text('');
        $("[id='purchase_name']").text('');
        $("[id='purchase_city']").text('');
        $("[id='purchase_product']").text('');
        $("[id='purchase_date']").text('');
        $("[id='purchase_grn_no']").text('');
        $("[id='purchase_destination']").text('');
        $("[id='purchase_condition']").text('');
        $("[id='purchase_gross_qty']").text('');
        $("[id='purchase_tax_rate']").text('');
        $("[id='purchase_vehicle_no']").text('');
        $("[id='purchase_net_amount']").text('');
        // Removing Table Content
        $("#parameterTable").children().remove();
        $("#paraTotal").children().remove();
    })
});

function populateDairyAnalysisData(res) {
    if (!res.success) return;

    // 🧾 --- SALES DATA ---
    const sales = res.sales_data || {};
    $("[id='sale_bill_no']").text(sales.sbill_no || '');
    $("[id='sale_date']").text(sales.sbill_date || '');
    $("[id='sale_name']").text(sales.sbill_customer || '');
    $("[id='sale_gross_qnt']").text(sales.sbill_qty || '');
    $("[id='sale_tax_rate']").text(sales.sbill_rate || '');
    $("[id='sale_grn_no']").text(sales.sbill_grn_no || '');
    $("[id='sale_vehicle_no']").text(sales.sbill_vehical_no || '');
    $("[id='sale_city']").text(sales.sbill_customer_city || '');
    $("[id='sale_amount']").text((sales.sbill_qty * sales.sbill_rate).toFixed(2) || '');

    // 🧾 --- PURCHASE DATA ---
    const purchase = res.purchase_data || {};
    $("[id='purchase_bill_no']").text(purchase.pbill_no || '');
    $("[id='purchase_name']").text(purchase.pbill_supp || '');
    $("[id='purchase_city']").text(purchase.pbill_supp_city || '');
    $("[id='purchase_product']").text(purchase.pbill_pro || '');
    $("[id='purchase_date']").text(purchase.pbill_date || '');
    $("[id='purchase_grn_no']").text(purchase.pbill_grn_no || '');
    $("[id='purchase_destination']").text(purchase.pbill_destination || '');
    $("[id='purchase_condition']").text(purchase.pbill_condition || '');
    $("[id='purchase_gross_qty']").text(purchase.pbill_qty || '');
    $("[id='purchase_tax_rate']").text(purchase.pbill_rate || '');
    $("[id='purchase_vehicle_no']").text(purchase.pbill_vehicle_no || '');
    $("[id='purchase_net_amount']").text((purchase.pbill_qty * purchase.pbill_rate).toFixed(2)  || '');
    let totalAmount = 0;
    let netAmountDetail = [];

    if (Array.isArray(purchase.qty_rate_details)) {
        purchase.qty_rate_details.forEach(item => {
            let qty = parseFloat(item.qty);
            let rate = parseFloat(item.rate);
            let amt = qty * rate;

            totalAmount += amt;
            netAmountDetail.push(`(${rate} × ${qty} = ${amt.toFixed(2)})`);
        });
    }

    let $detailSpan = $(".detail-span");
    
    if (netAmountDetail.length > 1) {
        $("[id='purchase_net_amount']").text((totalAmount.toFixed(2)+'=>' || ''));
        $detailSpan
            .removeClass("d-none")        
            .html(netAmountDetail.join("<br>"));
    } else {
        $detailSpan.addClass("d-none")    
                    .empty();              
    }

    // 🧪 --- PARAMETER TABLE WITH CALCULATIONS ---
    const parameters = res.parameter || [];
    const details = res.general?.dar_details || [];
    const salesAmount = parseFloat(sales.sbill_qty * sales.sbill_rate) || 0;
    const purchaseAmount = parseFloat(Number($("[id='purchase_net_amount']").text().replace('=>',"")) || 0);
    
    let tableHTML = "";
    
    parameters.forEach((param, i) => {
        const detail = details[i] || {};
        const elementId = param.da_element;
        
        // Get values
        const guarantee = parseFloat(param.da_guarantee) || 0;
        const actual = parseFloat(detail.dar_actual) || 0;
        const rebateRate = parseFloat(param.da_rebate) || 0;
        const elementRange = parseInt(param.element_range) || 2; // 1=decrease, 2=increase
        
        // Calculate difference
        const difference = Math.abs(guarantee - actual);
        
        // Initialize values
        let salesRebate = 0;
        let purchaseRebate = 0;
        
        // Special case for TORN BAGS (element_id = 5)
        if (elementId == 5) {
            if (actual > 0) {
                salesRebate = actual * 1;
                purchaseRebate = actual * 1;
            }
        } else {
            // Check if rebate should be applied
            let shouldApplyRebate = false;
            
            if (elementRange == 2) {
                shouldApplyRebate = actual > guarantee;
            } else if (elementRange == 1) {
                shouldApplyRebate = actual < guarantee;
            }
            
            if (shouldApplyRebate && difference > 0) {
                salesRebate = difference * rebateRate;
                purchaseRebate = difference * rebateRate;
            }
        }
        
        // Build table row
        tableHTML += `
            <tr class="data-row" data-element-id="${elementId}" data-element-range="${elementRange}">
                <td class="text-start text-nowrap p-1 fw-bold">${param.element_name || '-'}</td>
                <td class="text-end p-1">${guarantee.toFixed(4)}</td>
                <td>
                    <input type="number" 
                           name="actual" 
                           class="form-control decimal text-end actual-input" 
                           data-index="${i}"
                           data-element-id="${elementId}"
                           data-guarantee="${guarantee}"
                           data-rebate-rate="${rebateRate}"
                           data-element-range="${elementRange}"
                           value="${actual.toFixed(4)}"
                           step="0.0001">
                </td>
                <td class="diff-value text-end p-1">${difference.toFixed(4)}</td>
                <td class="sales-rebate-value text-end p-1">${salesRebate.toFixed(2)}</td>
                <td class="sales-premium-value text-end p-1">0.00</td>
                <td class="purchase-rebate-value text-end p-1">${purchaseRebate.toFixed(2)}</td>
                <td class="purchase-premium-value text-end p-1">0.00</td>
            </tr>
        `;
    });

    $("#parameterTable").html(tableHTML || `
        <tr><td colspan="8" class="text-muted text-center">No parameter data found.</td></tr>
    `);

    let inputs = $('.actual-input');
    // Add a keydown event listener to the document
    $('.actual-input').on('keydown', function(event) {
        var currentInput = $(document.activeElement);
        var currentInputIndex = inputs.index(currentInput);

        if (event.which === 40) { // Down arrow key
            event.preventDefault(); // Prevent page scroll
            if (currentInputIndex < inputs.length - 1) {
                inputs.eq(currentInputIndex + 1).trigger('focus');
            }
        } else if (event.which === 38) { // Up arrow key
            event.preventDefault(); // Prevent page scroll
            if (currentInputIndex > 0) {
                inputs.eq(currentInputIndex - 1).trigger('focus');
            }
        }
    });
    // Calculate and display totals
    calculateTotals(salesAmount, purchaseAmount);
    
    // --- ADD EVENT LISTENER FOR REAL-TIME RECALCULATION ---
    $('.actual-input').on('input', function() {
        calculateTotals(salesAmount, purchaseAmount);
    });
    $('#saveBtn').html('<i class="ti tabler-device-floppy me-1"></i> <span>Update</span>');
    $('#printPdf').removeClass('d-none');
    $('#sendEmail').removeClass('d-none');
}
function calculateTotals(salesAmount, purchaseAmount) {
    let totalSalesRebate = 0;
    let totalPurchaseRebate = 0;

    // Make the AJAX call to fetch the parameter data
    $.ajax({
        type: "GET",  // You can use POST if needed
        url: '/analysis/dairy-analysis/get-parameter-details',  // Replace with your actual API endpoint
        success: function (res) {
            if (res.success) {
                // Iterate over each row and calculate the rebates
                $('.data-row').each(function() {
                    const $row = $(this);
                    const $input = $row.find('.actual-input');

                    const elementId = parseInt($input.data('element-id'));
                    const guarantee = parseFloat($input.data('guarantee')) || 0;
                    const actual = parseFloat($input.val()) || 0;
                    const rebateRate = parseFloat($input.data('rebate-rate')) || 0;
                    const elementRange = parseInt(res.parameter) || 2;

                    // Make sure actual and guarantee values are valid numbers
                    if (isNaN(actual) || isNaN(guarantee)) {
                        $row.find('.diff-value').text('0.00');
                        $row.find('.sales-rebate-value').text('0.00');
                        $row.find('.purchase-rebate-value').text('0.00');
                        return; // Skip this row if values are invalid
                    }

                    const difference = Math.abs(guarantee - actual);

                    let salesRebate = 0;
                    let purchaseRebate = 0;

                    // Special case for TORN BAGS (element_id = 5)
                    if (elementId == 5) {
                        if (actual > 0) {
                            salesRebate = actual * 1;  
                            purchaseRebate = actual * 1;
                        }
                    } else {
                        // Now use the parameter data from the AJAX response
                        const parameter = res.parameter;
                        let rebatePercentage = 0;

                        // Iterate through the parameters to calculate the rebate based on the actual value
                        parameter.forEach(param => {
                            const a = parseFloat(param.da_from);
                            const b = parseFloat(param.da_to);
                            
                            // Check if the actual value is within the range (inclusive)
                            if (actual >= a && actual <= b) {
                                rebatePercentage = parseFloat(param.da_rebate);  // Use da_rebate as a percentage
                            }
                        });

                        if (rebatePercentage > 0) {
                            salesRebate = (rebatePercentage / 100) * salesAmount;
                            console.log(salesAmount);
                            purchaseRebate = (rebatePercentage / 100) * purchaseAmount;
                        }
                        
                    }

                    // Update row values
                    $row.find('.diff-value').text(difference.toFixed(4));
                    $row.find('.sales-rebate-value').text(salesRebate.toFixed(2));
                    $row.find('.purchase-rebate-value').text(purchaseRebate.toFixed(2));

                    // Add to totals
                    totalSalesRebate += salesRebate;
                    totalPurchaseRebate += purchaseRebate;
                });

                // --- DISPLAY TOTALS ---
                $("#paraTotal").html(`
                    <tr class="fw-bold">
                        <td colspan="4" class="text-end text-uppercase text-primary">Total Sales Rebate:</td>
                        <td class="text-danger text-end px-1">${totalSalesRebate.toFixed(2)}</td>
                        <td class="text-end px-1">0.00</td>
                        <td class="text-danger text-end px-1">${totalPurchaseRebate.toFixed(2)}</td>
                        <td class="text-end px-1">0.00</td>
                    </tr>
                    <tr class="fw-bold border-top-2">
                        <td colspan="2"></td>
                        <td colspan="4" class="text-end text-uppercase text-primary">Purchase Bill Pay Amount:</td>
                        <td class="text-success">${(purchaseAmount - totalPurchaseRebate).toFixed(2)}</td>
                        <td></td>
                    </tr>
                `);
            } else {
                console.error('Error: Could not fetch rebate parameters.');
            }
        },
        error: function (xhr, status, error) {
            console.error('AJAX Error: ' + status + ' - ' + error);
        }
    });
}

