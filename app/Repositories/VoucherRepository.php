<?php

namespace App\Repositories;

use App\Models\Voucher;


class VoucherRepository extends BaseRepository
{
    public function __construct(Voucher $voucher)
    {
        parent::__construct($voucher);
    }

    public function getNextVoucherSerial(int $voucherTypeId, int $companyId): int
    {
        $lastVoucher = $this->model
            ->where('voucher_type_id', $voucherTypeId)
            ->where('company_id', $companyId)
            ->orderByDesc('voucher_serial')
            ->first();

        return $lastVoucher ? $lastVoucher->voucher_serial : 0;
    }
}
