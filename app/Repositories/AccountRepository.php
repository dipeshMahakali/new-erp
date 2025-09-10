<?php

namespace App\Repositories;

use App\Models\Account;
use App\Models\AccountCodeSequence;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class AccountRepository
{
    protected Account $model;

    public function __construct(Account $account)
    {
        $this->model = $account;
    }

    /**
     * Get all accounts for a company.
     */
    public function all(int $companyId, array $columns = ['*']): Collection
    {
        return $this->model->with('parent')
            ->select($columns)
            ->where('company_id', $companyId)
            ->get();
    }

    /**
     * Find by ID.
     */
    public function find(int $id): ?Account
    {
        return $this->model->find($id);
    }

    /**
     * Find by UUID.
     */
    public function findByUuid(string $uuid): ?Account
    {
        return $this->model->where('uuid', $uuid)->first();
    }

    public function existsByUuid(string $uuid): bool
    {
        return $this->model->where('uuid', $uuid)->exists();
    }

    /**
     * Create a new account.
     */
    public function create(array $data, $companyId, $financialYearId): Account
    {

        return DB::transaction(function () use ($data, $companyId, $financialYearId) {

            //Get Code 
            $sequenceCode = AccountCodeSequence::where('account_group_id', $data['account_group_id'])->first();
            
            if (!$sequenceCode) {
                throw new \Exception("Account code sequence not found for company [$companyId] and group [{$data['account_group_id']}]");
            }

            $account = $this->model->create(array_merge($data, [
                'code' => $sequenceCode->last_code,
            ]));
        
            $account->preference()->create(Arr::only($data, ['transport_mode', 'sale_type_id', 'station','purchase_type_id', 'distance','contact_person','transport']));
            $account->bankDetail()->create(Arr::only($data, ['bank_name', 'bank_ifsc','bank_beneficiary_name','bank_branch_name','bank_account_number','rtgs_form_id']));
            $account->taxDetail()->create(Arr::only($data, ['gst_number', 'pan', 'tin', 'hsn_sac_code','type_of_dealer','filing_frequency','tax_category_id','hsn_sac_code','itc_eligibility','rcm_nature','pan','tin']));
            $account->yearBalances()->create([
                ...Arr::only($data, ['opening_balance', 'balance_type']),
                'financial_year_id' => $financialYearId,
            ]);

            $sequenceCode->increment('last_code');
            
            return $account;
        });
    }

    /**
     * Update an existing account.
     */
    public function update(Account $account, array $data): Account
    {
        $account->update($data);
        return $account;
    }

    /**
     * Soft delete.
     */
    public function delete(Account $account): bool
    {
        return $account->delete();
    }

    /**
     * Force delete.
     */
    public function forceDelete(Account $account): bool
    {
        return $account->forceDelete();
    }

    /**
     * Restore soft-deleted by UUID (and its parent chain if needed).
     */
    public function restoreByUuid(string $uuid): void
    {
        $group = $this->withTrashed()->where('uuid', $uuid)->first();

        if (!$group) {
            throw new \Exception(__('messages.account_group.not_found'));
        }

        $this->restoreParentChain($group);

        $group->deleted_by = null; 
        $group->save();
        $group->restore();
    }

    /**
     * Check if account has children.
     */
    public function hasChildren(Account $account): bool
    {
        return $account->children()->exists();
    }

    /**
     * Get all possible parent groups for a company.
     */
    public function getParentGroups(int $companyId, ?int $excludeId = null): Collection
    {
        return $this->model->where('company_id', $companyId)
            ->where('status', true)
            ->when($excludeId, fn($query, $excludeId) => $query->where('id', '!=', $excludeId))
            ->orderBy('name')
            ->get();
    }

    /**
     * Get query for DataTables.
     */
    public function dataTableQuery(int $companyId)
    {
        return $this->model->withTrashed()
            ->where('company_id', $companyId);
    }

    /**
     * Include soft-deleted records in query.
     */
    public function withTrashed()
    {
        return $this->model->withTrashed();
    }

    /**
     * Restore parent chain recursively.
     */
    protected function restoreParentChain(Account $group): void
    {
        if ($group->parent_id) {
            $parent = $this->withTrashed()->find($group->parent_id);
            if ($parent && $parent->trashed()) {
                $parent->deleted_by = null;
                $parent->save();
                $parent->restore();
                $this->restoreParentChain($parent);
            }
        }
    }
}
