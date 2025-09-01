<?php

namespace App\Repositories;

use App\Models\AccountGroup;
use Illuminate\Support\Collection;

class AccountGroupRepository
{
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
    public function getParentGroups(int $companyId)
    {
        return AccountGroup::where('company_id', $companyId)
            ->where('status', true)
            ->orderBy('name')
            ->get();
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
}
