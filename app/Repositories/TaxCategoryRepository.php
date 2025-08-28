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
        // Cache key per company
        $cacheKey = "tax_categories_list_{$companyId}";

        $data = Cache::remember($cacheKey, 3600, function () use ($companyId) {
            return TaxCategory::where('company_id', $companyId)
                ->where('status', 1)
                ->select('id', 'name as text')
                ->orderBy('name')
                ->get();
        });

        // Filter in-memory if search term exists
        if ($search) {
            $data = $data->filter(fn($item) => str_contains(strtolower($item->text), strtolower($search)))
                         ->values();
        }

        return $data;
    }
}
