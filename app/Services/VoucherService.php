<?php

namespace App\Services;

use App\Models\VoucherType;
use App\Repositories\VoucherRepository;
use App\DTOs\VoucherNumberDTO;

class VoucherService
{
    protected VoucherRepository $voucherRepo;

    public function __construct(VoucherRepository $voucherRepo)
    {
        $this->voucherRepo = $voucherRepo;
    }

    public function getNextVoucherNumber(int $voucherTypeId, int $companyId): VoucherNumberDTO
    {
        $lastSerial = $this->voucherRepo->getNextVoucherSerial($voucherTypeId, $companyId);
        $nextSerial = $lastSerial + 1;

        // Prefix logic based on constants
        $prefix = match($voucherTypeId) {
            VoucherType::PURCHASE              => 'PUR',
            VoucherType::SALE                  => 'SAL',
            VoucherType::PAYMENT               => 'PAY',
            VoucherType::RECEIPT               => 'REC',
            VoucherType::JOURNAL               => 'JRN',
            VoucherType::PURCHASE_ORDER        => 'PO',
            VoucherType::SALE_ORDER            => 'SO',
            VoucherType::GOODS_RECEIPT_NOTE    => 'GRN',
            VoucherType::GOODS_ISSUE_NOTE      => 'GIN',
            VoucherType::DEBIT_NOTE            => 'DN',
            VoucherType::CREDIT_NOTE           => 'CN',
            VoucherType::CONTRA                => 'CTR',
            VoucherType::EXPENSE               => 'EXP',
            VoucherType::INCOME                => 'INC',
            VoucherType::ADVANCE_PAYMENT       => 'ADP',
            VoucherType::ADVANCE_RECEIPT       => 'ADR',
            VoucherType::BANK_RECONCILIATION   => 'BRS',
            VoucherType::OPENING_BALANCE       => 'OPB',
            VoucherType::INVENTORY_ADJUSTMENT  => 'STK',
            VoucherType::PAYROLL               => 'PAYR',
            VoucherType::TAX_PAYMENT           => 'TAXP',
            VoucherType::TAX_RECEIPT           => 'TAXR',
            VoucherType::PETTY_CASH            => 'PC',
            VoucherType::CONTRA_RECEIPT        => 'CRR',
            VoucherType::CONTRA_PAYMENT        => 'CRP',
            default                            => 'VCH'
        };

        $year = now()->format('Y');

        return new VoucherNumberDTO(
            serial: $nextSerial,
            voucher_number: sprintf("%s-%s-%04d", $prefix, $year, $nextSerial)
        );
    }
}
