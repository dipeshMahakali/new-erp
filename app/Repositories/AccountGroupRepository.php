<?php

namespace App\Repositories;

use App\Models\AccountGroup;
use Illuminate\Support\Collection;

class AccountGroupRepository
{
    protected $model;

    public function __construct(AccountGroup $accountGroup)
    {
        $this->model = $accountGroup;
    }

    public function store(array $data): AccountGroup
    {
        return AccountGroup::create($data);
    }

    public function update(AccountGroup $accountGroup, array $data): AccountGroup
    {
        $accountGroup->update($data);
        return $accountGroup;
    }

    public function delete(AccountGroup $accountGroup): bool
    {
        return $accountGroup->delete();
    }

    /**
     * Get all possible parent groups for a company.
     *
     * @param int $companyId
     * @return \Illuminate\Support\Collection
     */
    public function getParentGroups(int $companyId, ?int $excludeId = null)
    {
        return AccountGroup::where('company_id', $companyId)
            ->where('status', true)
            ->when($excludeId, function ($query, $excludeId) {
                return $query->where('id', '!=', $excludeId);
            })
            ->orderBy('name')
            ->get();
    }


    public function dataTableQuery(int $companyId)
    {
        return AccountGroup::withTrashed()->with('parent')
            ->where('company_id', $companyId);
    }

    public function getForSelect2AccountParentGroup(int $companyId, ?string $search = null, ?int $id = null): Collection
    {
        // If searching by ID, return only that item
        if ($id) {
            $item = AccountGroup::where('company_id', $companyId)->find($id);

            if ($item) {
                return collect([[
                    'id'   => $item->id,
                    'text' => $item->name,
                ]]);
            }

            return collect();
        }

        // Query for all active account groups
        $query = AccountGroup::where('company_id', $companyId)
            ->where('status', 1)
            ->select('id', 'name as text')
            ->orderBy('name');

        if (!empty($search)) {
            $query->where('name', 'LIKE', '%' . $search . '%');
        }

        $items = $query->get();

        // Prepend Primary Group option at the top
        $primaryGroup = collect([[
            'id' => 0,        // special ID for Primary Group
            'text' => 'Primary Group'
        ]]);

        // Merge Primary Group at the beginning
        $items = $primaryGroup->merge($items);

        return $items;
    }

    public function hasChildren(AccountGroup $accountGroup): bool
    {
        return $accountGroup->children()->exists();
    }

    public function withTrashed()
    {
        return $this->model->withTrashed();
    }

    public function restoreByUuid(string $uuid)
    {
        $group = $this->withTrashed()->where('uuid', $uuid)->first();

        if (!$group) {
            throw new \Exception(__('messages.account_group.not_found'));
        }

        $this->restoreParentChain($group);

        $group->deleted_by = null; // optional
        $group->save();
        $group->restore();
    }

    protected function restoreParentChain(AccountGroup $group)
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

    public function all(int $companyId): Collection
    {
        return AccountGroup::with('parent')->where('company_id', $companyId)->get();
    }
}
