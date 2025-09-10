<?php

namespace App\Repositories;

use App\Models\Account;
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

    /**
     * Create a new account.
     */
    public function create(array $data): Account
    {

          return DB::transaction(function () use ($data) {
             $account = $this->model->create([
                'uuid'             => $data['uuid'],
                'account_group_id' => $data['account_group_id'],
                'name'             => $data['name'],
                'print_name'       => $data['print_name'] ?? null,
                'code'           => 45667,      
                // 'address_one'      => $data['address_one'] ?? null,
                // 'address_two'      => $data['address_two'] ?? null,
                // 'city'             => $data['city'] ?? null,
                // 'postal_code'      => $data['postal_code'] ?? null,
                // 'mobile_number'    => $data['mobile_number'] ?? null,
                // 'email'            => $data['email'] ?? null,
            ]);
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
            ->with('parent')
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
