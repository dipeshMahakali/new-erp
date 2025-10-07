<?php

namespace App\Repositories;

use App\Models\PurchaseOrder;


class PurchaseOrderRepository extends BaseRepository
{
    public function __construct(PurchaseOrder $purchaseOrder)
    {
        parent::__construct($purchaseOrder);
    }

    public function getNextVoucherSerial(int $companyId, int $financialYearId): int
    {
        $lastVoucher = $this->model
            ->where('company_id', $companyId)
            ->where('financial_year_id', $financialYearId)
            ->orderByDesc('voucher_serial')
            ->first();

        return $lastVoucher ? $lastVoucher->voucher_serial : 0;
    }
}
