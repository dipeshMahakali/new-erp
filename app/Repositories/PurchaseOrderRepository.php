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
        $lastOrder = $this->model
            ->where('company_id', $companyId)
            ->where('financial_year_id', $financialYearId)
            ->orderByDesc('order_serial')
            ->first();

        return $lastOrder ? $lastOrder->order_serial : 0;
    }
}
