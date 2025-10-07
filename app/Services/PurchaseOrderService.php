<?php

namespace App\Services;

use App\DTOs\PurchaseOrderNumberDTO;
use App\Models\VoucherType;
use App\Repositories\PurchaseOrderRepository;
use Illuminate\Support\Facades\DB;

class PurchaseOrderService
{
    protected VoucherService $voucherService;
    protected PurchaseOrderRepository $purchaseOrderRepo;
    protected LookupService $lookupService;

    public function __construct(VoucherService $voucherService, PurchaseOrderRepository $purchaseOrderRepo, LookupService $lookupService) {
        $this->voucherService = $voucherService;
        $this->lookupService = $lookupService;
        $this->purchaseOrderRepo = $purchaseOrderRepo;
    }

    public function getNextVoucherNumber(int $companyId, int $financialYearId): PurchaseOrderNumberDTO
    {
        $lastSerial = $this->purchaseOrderRepo->getNextVoucherSerial($companyId, $financialYearId);
        
        $nextSerial = $lastSerial + 1;
        $year = now()->format('Y');
        $prefix = 'PO';

        return new PurchaseOrderNumberDTO(
            serial: $nextSerial,
            order_number: sprintf("%s-%s-%04d", $prefix, $year, $nextSerial)
        );
    }

    public function createPurchaseOrder(array $data, int $companyId, int $financialYearId)
    {
        $orderInfo = $this->getNextVoucherNumber(companyId: $companyId, financialYearId: $financialYearId);
        $purchaseOrder = [];
        $purchaseOrderDetail = [];

        $this->formatMasterData($data, $companyId, $financialYearId);
        // formatMasterData


        $data['company_id']         = $companyId;
        $data['financial_year_id']  = $financialYearId;
        $data['order_serial']       = $orderInfo->serial;
        $data['order_number']       = $orderInfo->order_number;
        $data['status']             = 'open';

        $qty = 2000;
        $rate = 1428.57;
        $inclusiveRate = 1500.00;
        $cgstRate = 2.5;
        $sgstRate = 2.5;
        $igstRate = 2.5;
        
        $amount = $qty * $rate; // 2,857,140
        $cgst = $amount * $cgstRate / 100; // 71,428.50
        $sgst = $amount * $sgstRate / 100; // 71,428.50
        $totalTax = $cgst + $sgst; // 142,857
        $netAmount = $amount + $totalTax; // 3,000,000
        
        // --- Purchase Order ---
        // $po = PurchaseOrder::create([
        //     'company_id'      => 1,
        //     'voucher_serial'  => 1,
        //     'voucher_number'  => 'PO-2526-0001',
        //     'account_id'      => 1,
        //     'order_date'      => now(),
        //     'due_date'        => now()->addDays(7),
        //     'tax_type'        => 'intra',
        //     'total_quantity'  => $qty,
        //     'subtotal'        => $amount,
        //     'discount_amount' => 0,
        //     'total_tax'       => $totalTax,
        //     'round_off'       => 0,
        //     'grand_total'     => $netAmount,
        //     'status'          => 'draft',
        // ]);

            $data['company_id']         = $companyId;
            $data['financial_year_id']  = $financialYearId;
            $data['order_serial']       = $orderInfo->serial;
            $data['order_number']       = $orderInfo->order_number;

            dd($data);


        return DB::transaction(function () use ($data, $companyId, $financialYearId) {

            $orderInfo = $this->getNextVoucherNumber(companyId: $companyId, financialYearId: $financialYearId);

            $data['company_id']        = $companyId;
            $data['financial_year_id'] = $financialYearId;
            $data['order_serial']      = $orderInfo->serial;
            $data['order_number']      = $orderInfo->order_number;

            dd($data);

            // $company = $this->repository->create($data);

            // app(CompanySetupService::class)->setupFor($company, $data);
            
            // return $company;
        });
    }

    public function formatMasterData($data, $companyId, $financialYearId){
        $accountDetail  =  $this->lookupService->getAccount($companyId, $data['account_id']);
        $brokerDetail   =  $this->lookupService->getBroker($companyId, $data['broker_id']);

        $data = [
            'financial_year_id' => $financialYearId,
            'serial'            => $data['delivery_days'],
            'company_id'        => $companyId,
            'account_name'      => $accountDetail['name'],
            'account_id'        => $accountDetail['id'],
            'tax_type'          => $accountDetail['account_transaction_type'],
            'city'              => $accountDetail['city'],
            'broker_name'       => $brokerDetail['name'],
            'broker_id'         => $data['broker_id'],
            'broker_city'       => $brokerDetail['city'],
            'order_date'        => $data['order_date'],
            'due_date'          => $data['due_date'],
            'delivery_days'     => $data['delivery_days'],
            'delivery_days'     => $data['delivery_days'],
            
        ];

    }
    

   
}
