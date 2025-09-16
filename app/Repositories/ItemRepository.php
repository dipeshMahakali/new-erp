<?php

namespace App\Repositories;

use App\Models\Item;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class ItemRepository
{
    protected Item $model;

    public function __construct(Item $item)
    {
        $this->model = $item;
    }

    /**
     * Get all tax categories for a company.
     */
    public function all(int $companyId, array $columns = ['*'], array $with = []): Collection
    {
        return $this->model->select($columns)->where('company_id', $companyId)
        ->when(!empty($with), function ($query) use ($with) {
            $query->with($with);
        })
        ->orderBy('name')->get();
    }

    /**
     * Find by ID.
     */
    public function find(int $id): ?Item
    {
        return $this->model->find($id);
    }

    /**
     * Find by UUID (including soft deleted).
     */
    public function findByUuid(string $uuid): ?Item
    {
        return $this->withTrashed()->where('uuid', $uuid)->first();
    }

    /**
     * Create new item.
     */
    public function create(array $data, $financialYearId): Item
    {
        return DB::transaction(function () use ($data, $financialYearId) {
            $item = $this->model->create($data);
            
            $openingQty   = (float) ($data['opening_qty'] ?? 0);
            $openingValue = (float) ($data['opening_value'] ?? 0);
            
            $openingRate = ($openingQty > 0 && $openingValue > 0)
                ? $openingValue / $openingQty
                : 0;
                
            $item->yearBalances()->create([
                ...Arr::only($data, ['opening_value', 'opening_qty']),
                'financial_year_id' => $financialYearId,
                'opening_rate'      => $openingRate,
                'company_id'        => $item->company_id,
            ]);
        
            return $item;
        });
    }

    /**
     * Update existing item.
     */
    public function update(Item $item, array $data): Item
    {
        return DB::transaction(function () use ($item, $data) {
            $item->update($data);
    
            $openingQty   = (float) ($data['opening_qty'] ?? 0);
            $openingValue = (float) ($data['opening_value'] ?? 0);
            $openingRate  = ($openingQty > 0 && $openingValue > 0)
                ? $openingValue / $openingQty
                : 0;
    
            $financialYearId = session('financial_year_id'); 
    
            
            $yearBalance = $item->yearBalances()
                ->where('financial_year_id', $financialYearId)
                ->first();
    
            if ($yearBalance) {
                $yearBalance->update([
                    ...Arr::only($data, ['opening_value', 'opening_qty']),
                    'opening_rate' => $openingRate,
                ]);
            }
    
            return $item->fresh();
        });
    }

    /**
     * Soft delete.
     */
    public function delete(Item $item): bool
    {
        return $item->delete();
    }

    
    public function hasAccounts(Item $item):bool
    {
        return $item->accounts()->exists();
    }

    /**
     * Force delete.
     */
    public function forceDelete(Item $item): bool
    {
        return $item->forceDelete();
    }

    /**
     * Restore soft-deleted record by UUID.
     */
    public function restoreByUuid(string $uuid): void
    {
        $item = $this->findByUuid($uuid);

        if (!$item) {
            throw new \Exception(__('messages.tax_category.not_found'));
        }

        // Optional: reset deleted_by before restore
        $item->deleted_by = null;
        $item->save();

        $item->restore();
    }

    /**
     * Get query for DataTables.
     */
    public function dataTableQuery(int $companyId)
    {
        return $this->model->withTrashed()
            ->where('company_id', $companyId);
    }

    /**
     * Get options for Select2.
     */
    public function getForSelect2(int $companyId, ?string $search = null, ?int $id = null): Collection
    {
        if ($id) {
            $item = $this->model->where('company_id', $companyId)->find($id);

            return $item
                ? collect([['id' => $item->id, 'text' => $item->name]])
                : collect();
        }

        $query = $this->model->where('company_id', $companyId)
            ->where('status', 1)
            ->select('id', 'name as text')
            ->orderBy('name');

        if ($search) {
            $query->where('name', 'LIKE', "%{$search}%");
        }

        return $query->get();
    }

    /**
     * Include soft-deleted records in query.
     */
    public function withTrashed()
    {
        return $this->model->withTrashed();
    }

    /**
     * Create New Record With next Code
     */
    public function createWithNextCode(array $data): Item
    {
        $data['code'] = Item::nextCode($data['type']);
        return $this->model->create($data);
    }

}
