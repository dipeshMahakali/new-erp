<?php

namespace App\Repositories;

use App\Models\TaxCategory;

class TaxCategoryRepository
{
    public function store(array $data): TaxCategory
    {
        return TaxCategory::create($data);
    }

    public function update(TaxCategory $taxCategory, array $data): TaxCategory
    {
        $taxCategory->update($data);
        return $taxCategory;
    }

    public function delete(TaxCategory $taxCategory): bool
    {
        return $taxCategory->delete();
    }
}
