<?php

namespace App\Repositories;

use App\Models\TaxCategory;
use Illuminate\Support\Facades\Cache;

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

    public function getForSelect2(int $companyId, ?string $search = null)
    {
        $cacheKey = "tax_categories_list_{$companyId}";

        $allData = Cache::remember($cacheKey, now()->addHours(2), function () use ($companyId) {
            return TaxCategory::where('company_id', $companyId)
                ->where('status', 1)
                ->select('id', 'name as text')
                ->orderBy('name')
                ->get();
        });

        // Filter in memory if search term exists
        if ($search) {
            $allData = $allData->filter(
                fn($item) =>
                str_contains(strtolower($item->text), strtolower($search))
            )->values();
        }

        return $allData;
    }
}
