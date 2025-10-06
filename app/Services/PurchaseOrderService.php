<?php

namespace App\Services;

use App\Models\VoucherType;
use Illuminate\Support\Facades\DB;

class PurchaseOrderService
{
    protected VoucherService $voucherService;

    public function __construct(VoucherService $voucherService) {
        $this->voucherService = $voucherService;
    }

    public function createPurchaseOrder(array $data, int $companyId)
    {

        return DB::transaction(function () use ($data, $companyId) {

            $voucherInfo = $this->voucherService->getNextVoucherNumber(VoucherType::PURCHASE_ORDER, $companyId);

            $voucherSerial = $voucherInfo->serial;
            $voucherNumber = $voucherInfo->voucher_number;

            dd($data);




            // $company = $this->repository->create($data);

            // app(CompanySetupService::class)->setupFor($company, $data);
            
            // return $company;
        });
    }
    

   
}
