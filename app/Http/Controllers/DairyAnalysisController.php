<?php

namespace App\Http\Controllers;

use App\Models\DairyAnalysis;
use Illuminate\Http\Request;

class DairyAnalysisController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {   
        return view('pages.analysis.dairy-analysis.index');
    }

    public function getSalesInv(Request $request)
    {
        $billNo = $request->input('bill_no');
        // dd($billNo);
        // Example mock data (you'd replace this with DB queries)
        $salesData = [
            'sbill_no'=>$billNo,
            'sbill_date' => '2025-10-07',
            'sbill_customer' => 'ABC Dairies',
            'sbill_qty' => 200,
            'sbill_rate' => 30.50,
            'sbill_grn_no' => 'GRN123',
            'sbill_vehical_no' => 'GJ05AB1234',
            'sbill_customer_city' => 'Ahmedabad',
        ];

        $purchaseData = [
            'pbill_no' => 'PURC-456',
            'pbill_supp' => 'VISHNU SOLVEX AND OIL INDUSTRIES',
            'pbill_supp_id' => 101,
            'pbill_supp_city' => 'Surat',
            'pbill_pro' => 'Cow Milk',
            'pbill_file_no' => 'F001',
            'pbill_date' => '2025-10-06',
            'pbill_grn_no' => 'GRN123',
            'pbill_destination' => 'Ahmedabad',
            'pbill_condition' => 'Good',
            'pbill_qty' => 200,
            'pbill_rate' => 29.80,
            'pbill_vehicle_no' => 'GJ09CD5678',
            'pbill_net_amount' => 5960.00,
            'pbill_other_ref_no' => 'REF123',
            'pbill_flag' => 1,
            'qty_rate_details' => [
                ['qty' => 100, 'rate' => 29.50],
                ['qty' => 100, 'rate' => 30.10],
            ],
            'pbill_pay_amount' => 5960.00,
        ];

        $parameter = [
            ['da_element' => 1, 'element_name' => 'MOISTURE', 'da_guarantee' => '3.5','da_rebate'=>'3'],
            ['da_element' => 1, 'element_name' => 'FIBER', 'da_guarantee' => '3.5','da_rebate'=>'3'],
            ['da_element' => 1, 'element_name' => 'SILICA', 'da_guarantee' => '3.5','da_rebate'=>'3'],
            ['da_element' => 1, 'element_name' => 'ALBUMIN', 'da_guarantee' => '3.5','da_rebate'=>'3'],
            ['da_element' => 2, 'element_name' => 'TORN BAGS', 'da_guarantee' => '8.5','da_rebate'=>'2'],
        ];

        $general = [
            'condition_id' => 10,
            'darID' => 999,
            'purchase_pay_amount' => 5960.00,
            'dar_data' => [
                'dar_id' => 777,
                'dar_srebate_total' => 120.50,
                'dar_spremium_total' => 50.00,
                'dar_prebate_total' => 100.00,
                'dar_ppremium_total' => 30.00,
            ],
            'dar_details' => [
                [
                    'id' => 1,
                    'dar_guarantee' => '3.5',
                    'dar_actual' => '5.7',
                    'dar_difference' => '0.2',
                    'dar_sales_rebate' => '0.00',
                    'dar_sales_premium' => '0.00',
                    'dar_purchase_rebate' => '0.00',
                    'dar_purchase_premium' => '0.00',
                    'dar_rebate_percentage' => '0',
                ],
                [
                    'id' => 2,
                    'dar_guarantee' => '8.5',
                    'dar_actual' => '8.4',
                    'dar_difference' => '-0.1',
                    'dar_sales_rebate' => '5.00',
                    'dar_sales_premium' => '2.00',
                    'dar_purchase_rebate' => '4.00',
                    'dar_purchase_premium' => '1.00',
                    'dar_rebate_percentage' => '1.5',
                ],
                [
                    'id' => 3,
                    'dar_guarantee' => '8.5',
                    'dar_actual' => '8.4',
                    'dar_difference' => '-0.1',
                    'dar_sales_rebate' => '5.00',
                    'dar_sales_premium' => '2.00',
                    'dar_purchase_rebate' => '4.00',
                    'dar_purchase_premium' => '1.00',
                    'dar_rebate_percentage' => '1.5',
                ],
                [
                    'id' => 4,
                    'dar_guarantee' => '8.5',
                    'dar_actual' => '8.4',
                    'dar_difference' => '-0.1',
                    'dar_sales_rebate' => '5.00',
                    'dar_sales_premium' => '2.00',
                    'dar_purchase_rebate' => '4.00',
                    'dar_purchase_premium' => '1.00',
                    'dar_rebate_percentage' => '1.5',
                ],
                [
                    'id' => 5,
                    'dar_guarantee' => '8.5',
                    'dar_actual' => '8.4',
                    'dar_difference' => '-0.1',
                    'dar_sales_rebate' => '5.00',
                    'dar_sales_premium' => '2.00',
                    'dar_purchase_rebate' => '4.00',
                    'dar_purchase_premium' => '1.00',
                    'dar_rebate_percentage' => '1.5',
                ],
            ],
        ];

        return response()->json([
            'success' => true,
            'sales_data' => $salesData,
            'purchase_data' => $purchaseData,
            'parameter' => $parameter,
            'general' => $general,
        ]);
    }

    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(DairyAnalysis $dairyAnalysis)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(DairyAnalysis $dairyAnalysis)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, DairyAnalysis $dairyAnalysis)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(DairyAnalysis $dairyAnalysis)
    {
        //
    }
}
