<?php

namespace App\Services;

use App\Models\Account;
use App\Models\Condition;
use App\Repositories\AccountRepository;
use App\Repositories\CommonRepository;
use App\Repositories\ConditionRepository;
use App\Repositories\DestinationRepository;
use App\Repositories\ItemRepository;
use Illuminate\Support\Collection;

class LookupService
{
    protected ItemRepository $itemRepository;
    protected AccountRepository $accountRepository;
    protected DestinationRepository $destinationRepository;
    protected ConditionRepository $conditionRepository;

    public function __construct(ItemRepository $itemRepository, AccountRepository $accountRepository, DestinationRepository $destinationRepository, ConditionRepository $conditionRepository)
    {
        $this->itemRepository           = $itemRepository;
        $this->accountRepository        = $accountRepository;
        $this->destinationRepository    = $destinationRepository;
        $this->conditionRepository      = $conditionRepository;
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
            'hsn_sac_code'      => $item->hsn_sac_code ?? null,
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

    public function getDestinationData(int $companyId, int $destinationId): array|null{
        $destination = $this->destinationRepository->find(
            id      : (int) $destinationId,
            with    : [],
            filter  : ['company_id' => $companyId]
        );

        if (!$destination) {
            return null;
        }

        return [
            'id'   => $destination->id ?? null,
            'name' => $destination->name ?? null,
        ];
    }

    public function getConditionData(int $companyId, int $conditionId): array|null{
        $condition = $this->conditionRepository->find(
            id      : (int) $conditionId,
            with    : [],
            filter  : ['company_id' => $companyId]
        );

        if (!$condition) {
            return null;
        }

        return [
            'id'   => $condition->id ?? null,
            'name' => $condition->name ?? null,
        ];
    }

    

}
