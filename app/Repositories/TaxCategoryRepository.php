<?php

namespace App\Repositories;

use App\Models\TaxCategory;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

class TaxCategoryRepository
{
    protected $model;

    public function __construct(TaxCategory $taxCategory)
    {
        $this->model = $taxCategory;
    }

    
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

    public function withTrashed()
    {
        return $this->model->withTrashed();
    }

    public function findByUuid($uuid)
    {
        return $this->withTrashed()->where('uuid', $uuid)->first();
    }

    public function all(int $companyId): Collection
    {
        return TaxCategory::where('company_id', $companyId)->get();
    }

    public function dataTableQuery(int $companyId)
    {
        return TaxCategory::withTrashed()
            ->where('company_id', $companyId);
    }

    public function getForSelect2(int $companyId, ?string $search = null, ?int $id = null):Collection
    {
        if ($id) {
            $item = TaxCategory::where('company_id', $companyId)->find($id);

            if ($item) {
                return collect([[
                    'id'   => $item->id,
                    'text' => $item->name,
                ]]);
            }

            return collect(); 
        }

        
        $query = TaxCategory::where('company_id', $companyId)
            ->where('status', 1)
            ->select('id', 'name as text')
            ->orderBy('name');

        
        if (!empty($search)) {
            $query->where('name', 'LIKE', '%' . $search . '%');
        }

        return $query->get();
    }

    public function restoreByUuid(string $uuid)
    {
        $taxCategory = $this->withTrashed()->where('uuid', $uuid)->first();

        if (!$taxCategory) {
            throw new \Exception(__('messages.tax_category.not_found'));
        }

        // Optional: reset deleted_by before restore
        $taxCategory->deleted_by = null;
        $taxCategory->save();

        $taxCategory->restore();
    }
}
