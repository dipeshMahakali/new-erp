
$('#findDetails').on('click',function (){
    let bill_no=$('.findArea').val();
//   console.log(bill_no);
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
            text: 'You have not entered bill no.',
            confirmButtonText: 'OK'
        });
    }
})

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
    // $("[id='file_no']").text(purchase.pbill_file_no || '');
    $("[id='purchase_date']").text(purchase.pbill_date || '');
    $("[id='purchase_grn_no']").text(purchase.pbill_grn_no || '');
    $("[id='purchase_destination']").text(purchase.pbill_destination || '');
    $("[id='purchase_condition']").text(purchase.pbill_condition || '');
    $("[id='purchase_gross_qty']").text(purchase.pbill_qty || '');
    $("[id='purchase_tax_rate']").text(purchase.pbill_rate || '');
    $("[id='purchase_vehicle_no']").text(purchase.pbill_vehicle_no || '');
    $("[id='purchase_net_amount']").text(purchase.pbill_net_amount || '');
    
    // 🧮 --- GENERAL TOTALS ---
    const general = res.general || {};
    const darData = general.dar_data || {};
    const totalRebate = parseFloat(darData.dar_srebate_total || 0) 
        + parseFloat(darData.dar_prebate_total || 0);
    const totalPremium = parseFloat(darData.dar_spremium_total || 0) 
        + parseFloat(darData.dar_ppremium_total || 0);

    // You can display totals somewhere (optional)
    $("#paraTotal").html(`
        <tr class="fw-bold">
            <td colspan="4" class="text-end">Totals:</td>
            <td>${darData.dar_srebate_total || 0}</td>
            <td>${darData.dar_spremium_total || 0}</td>
            <td>${darData.dar_prebate_total || 0}</td>
            <td>${darData.dar_ppremium_total || 0}</td>
        </tr>
    `);

    // 🧪 --- PARAMETER TABLE ---
    const parameters = res.parameter || [];
    const details = general.dar_details || [];
    
    let tableHTML = "";
    parameters.forEach((param, i) => {
        const detail = details[i] || {};
        const diffrence=Math.abs(param.da_guarantee - detail.dar_actual);
        const srebate=diffrence*param.da_rebate;
        tableHTML += `
            <tr>
                <td>${param.element_name || '-'}</td>
                <td>${param.da_guarantee || '-'}</td>
                <td>${detail.dar_actual || '-'}</td>
                <td>${ diffrence || '-'}</td>
                <td>${srebate.toFixed(2) || '-'}</td>
                <td>${detail.dar_sales_premium || '-'}</td>
                <td>${detail.dar_purchase_rebate || '-'}</td>
                <td>${detail.dar_purchase_premium || '-'}</td>
            </tr>
        `;
    });

    $("#parameterTable").html(tableHTML || `
        <tr><td colspan="8" class="text-muted text-center">No parameter data found.</td></tr>
    `);
}


