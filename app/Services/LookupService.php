<?php

namespace App\Services;

use App\Models\Account;
use App\Repositories\AccountRepository;
use App\Repositories\CommonRepository;
use App\Repositories\ItemRepository;
use Illuminate\Support\Collection;

class LookupService
{
    protected ItemRepository $itemRepository;
    protected AccountRepository $accountRepository;

    public function __construct(ItemRepository $itemRepository, AccountRepository $accountRepository)
    {
        $this->itemRepository = $itemRepository;
        $this->accountRepository = $accountRepository;
    }

    public function getItemData(int $companyId, int $itemId): array|null
    {
        $item = $this->itemRepository->find(
            id      : $itemId,
            with    : ['taxCategory', 'unit'],
            filter  : ['company_id' => $companyId]
        );

        if (!$item) {
            return null;
        }

        return [
            'name'              => $item->name ?? null,
            'tax_category_name' => $item->taxCategory->name ?? null,
            'cgst'              => $item->taxCategory->cgst ?? 0,
            'sgst'              => $item->taxCategory->sgst ?? 0,
            'igst'              => $item->taxCategory->igst ?? 0,
            'unit_name'         => $item->unit->name ?? null,
        ];
    }

    public function getAccount(int $companyId, int $accountId): array|null
    {
        $account = $this->accountRepository->find(
            id     : (int) $accountId,
            with   : ['bankDetail', 'taxDetail', 'preference', 'currentYearBalance'],
            filter : ['company_id' => $companyId]
        );

        if (!$account) {
            return null;
        }

        return [
            'id'    => $account->id ?? null,
            'name'  => $account->name ?? null,
            'account_transaction_type' => (int)$account->state_id === (int)session('company_state_id') ? Account::LOCAL : Account::INTERSTATE,
            'city'  => $account->city ?? null
        ];
    }

    public function getBroker(int $companyId, int $accountId): array|null
    {
        $account = $this->accountRepository->find(
            id      : (int) $accountId,
            with    : [],
            filter  : ['company_id' => $companyId, 'party_type' => 'broker']
        );

        if (!$account) {
            return null;
        }

        return [
            'name' => $account->name ?? null,
            'city' => $account->city ?? null
        ];
    }

}
