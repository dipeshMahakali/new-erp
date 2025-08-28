<?php

namespace App\Repositories;

use App\Models\AccountGroup;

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
}
