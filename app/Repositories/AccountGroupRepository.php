<?php

namespace App\Repositories;

use App\Models\AccountCodeSequence;
use App\Models\AccountGroup;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class AccountGroupRepository
{
    protected AccountGroup $model;

    public function __construct(AccountGroup $accountGroup)
    {
        $this->model = $accountGroup;
    }

    /**
     * Get all account groups for a company.
     */
    public function all(int $companyId, array $columns = ['*']): Collection
    {
        return $this->model->with('parent')
            ->select($columns)
            ->orderBy('name')
            ->where('company_id', $companyId)
            ->get();
    }

    /**
     * Find by ID.
     */
    public function find(int $id): ?AccountGroup
    {
        return $this->model->find($id);
    }

    /**
     * Find by UUID.
     */
    public function findByUuid(string $uuid): ?AccountGroup
    {
        return $this->model->where('uuid', $uuid)->first();
    }

    /**
     * Create a new account group.
     */
    public function create(array $data, $companyId): AccountGroup
    {
        return DB::transaction(function () use ($data, $companyId) {
            $fv = $data['parent_id'] ?? null  ? $this->model->where('id', $data['parent_id'])->value('f_v') : null;
        
            $data['f_v'] = $fv ?? 'f_v_1';

            $data['code'] = AccountGroup::nextCode($companyId, $data['type']);

            $accountGroup = $this->model->create($data);

            $accountGroup->accountCodeSequence()->create([
                'last_code' => $accountGroup->code * 100,
                'company_id' => $companyId,
            ]);

            return $accountGroup;
        });
    }

    /**
     * Update an existing account group.
     */
    public function update(AccountGroup $accountGroup, array $data): AccountGroup
    {
        return DB::transaction(function () use ($accountGroup, $data) {
            $accountGroup->update($data);
            return $accountGroup->fresh(); 
        });

    }

    /**
     * Soft delete.
     */
    public function delete(AccountGroup $accountGroup): bool
    {
        $accountGroup->accountCodeSequence()->delete();

        return $accountGroup->delete();
    }

    /**
     * Force delete.
     */
    public function forceDelete(AccountGroup $accountGroup): bool
    {
        return $accountGroup->forceDelete();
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

        
        AccountCodeSequence::withTrashed()
        ->where('account_group_id', $group->id)
        ->restore();

        $group->deleted_by = null; 
        $group->save();
        $group->restore();
    }

    /**
     * Check if account group has children.
     */
    public function hasChildren(AccountGroup $accountGroup): bool
    {
        return $accountGroup->children()->exists();
    }


    public function hasAccounts(AccountGroup $accountGroup): bool
    {
        return $accountGroup->accounts()->exists();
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
            ->with('parent')
            ->where('company_id', $companyId);
    }

    /**
     * Get options for Select2 (with Primary Group).
     */
    public function getParentGroupsForSelect2(int $companyId, ?string $search = null, ?int $id = null): Collection
    {
        if ($id) {
            $item = $this->model->where('company_id', $companyId)->find($id);
            return $item ? collect([['id' => $item->id, 'text' => $item->name]]) : collect();
        }

        $query = $this->model->where('company_id', $companyId)
            ->where('status', 1)
            ->select('id', 'name as text')
            ->orderBy('name');

        if ($search) {
            $query->where('name', 'LIKE', "%{$search}%");
        }

        $items = $query->get();

        $primaryGroup = collect([[
            'id'   => 0,
            'text' => 'Primary Group',
        ]]);

        return $primaryGroup->merge($items);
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
    protected function restoreParentChain(AccountGroup $group): void
    {
        if ($group->parent_id) {
            $parent = $this->withTrashed()->find($group->parent_id);
            
            if ($parent && $parent->trashed()) {
                $parent->deleted_by = null;
                $parent->save();
                $parent->restore();

                AccountCodeSequence::withTrashed()
                ->where('account_group_id', $group->parent_id)
                ->restore();
                
                $this->restoreParentChain($parent);
            }
        }
    }

    public function accountGroupsForFieldValidation(int $companyId):Collection
    {
        return $this->model->where('company_id', $companyId)->pluck('f_v','id');
    }
}
