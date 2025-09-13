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
    public function all(int $companyId, array $columns = ['*'], array $with = []): Collection
    {
        return $this->model
            ->when(!empty($with), function ($query) use ($with) {
                $query->with($with);
            })
            ->select($columns)
            ->where('company_id', $companyId)
            ->orderBy('name')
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
            $account->taxDetail()->create(Arr::only($data, ['gst_number', 'pan', 'tin', 'hsn_sac_code','type_of_dealer','filing_frequency','tax_category_id','hsn_sac_code','itc_eligibility','rcm_nature','pan','tin','tax_type','gst_type']));
            $account->yearBalances()->create([
                ...Arr::only($data, ['opening_balance', 'opening_type']),
                'financial_year_id' => $financialYearId,
            ]);

            $sequenceCode->increment('last_code');
            
            return $account;
        });
    }

    /**
     * Update an existing account.
     */
    public function update(Account $account, array $data, $financialYearId): Account
    {
        return DB::transaction(function () use ($account, $data, $financialYearId) {
    
            
            $account->update($data);
    
            
            if ($account->preference) {
                $account->preference->update(
                    Arr::only($data, [
                        'transport_mode', 'sale_type_id', 'station',
                        'purchase_type_id', 'distance', 'contact_person', 'transport'
                    ])
                );
            }
    
            if ($account->bankDetail) {
                $account->bankDetail->update(
                    Arr::only($data, [
                        'bank_name', 'bank_ifsc', 'bank_beneficiary_name',
                        'bank_branch_name', 'bank_account_number', 'rtgs_form_id'
                    ])
                );
            }
    
            if ($account->taxDetail) {
                $account->taxDetail->update(
                    Arr::only($data, [
                        'gst_number', 'pan', 'tin', 'hsn_sac_code',
                        'type_of_dealer', 'filing_frequency', 'tax_category_id',
                        'itc_eligibility', 'rcm_nature', 'tax_type', 'gst_type'
                    ])
                );
            }
    
            $yearBalance = $account->yearBalances()->where('financial_year_id', $financialYearId)->first();
            if ($yearBalance) {
                $yearBalance->update(
                    Arr::only($data, ['opening_balance', 'opening_type'])
                );
            }
    
            return $account;
        });
    }
    

    /**
     * Soft delete.
     */
    public function delete(Account $account, $financialYearId): bool
    {
        return DB::transaction(function () use ($account, $financialYearId) {
            // Delete related models if exist
            if ($account->preference) {
                $account->preference->delete();
            }
    
            if ($account->bankDetail) {
                $account->bankDetail->delete();
            }
    
            if ($account->taxDetail) {
                $account->taxDetail->delete();
            }
    
            // Delete all year balances (if multiple years exist)
            $account->yearBalances()->where('financial_year_id',$financialYearId)->delete();
    
            // Finally delete the main account
            return $account->delete();
        });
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
    public function restoreByUuid(string $uuid, $financialYearId): void
    {
        $account = $this->withTrashed()->where('uuid', $uuid)->first();
    
        if (!$account) {
            throw new \Exception(__('messages.account_group.not_found'));
        }
    
        DB::transaction(function () use ($account, $financialYearId) {
            // Restore main account
            $account->deleted_by = null;
            $account->save();
            $account->restore();
    
            // Restore related models manually
            if ($account->preference()->withTrashed()->exists()) {
                $account->preference()->withTrashed()->restore();
            }
    
            if ($account->bankDetail()->withTrashed()->exists()) {
                $account->bankDetail()->withTrashed()->restore();
            }
    
            if ($account->taxDetail()->withTrashed()->exists()) {
                $account->taxDetail()->withTrashed()->restore();
            }
    
            // Restore all year balances
            $account->yearBalances()->withTrashed()->where('financial_year_id',$financialYearId)->restore();
        });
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
            ->where('company_id', $companyId)
            ->with([
                'preference' => fn($q) => $q->withTrashed(),
                'bankDetail' => fn($q) => $q->withTrashed(),
                'taxDetail' => fn($q) => $q->withTrashed(),
                'currentYearBalance' => fn($q) => $q->withTrashed(),
                'accountGroup'
            ]);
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
