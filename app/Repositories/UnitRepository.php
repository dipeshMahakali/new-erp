<?php

namespace App\Repositories;

use App\Models\Unit;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class UnitRepository
{
    protected Unit $model;

    public function __construct(Unit $unit)
    {
        $this->model = $unit;
    }

    /**
     * Get all tax categories for a company.
     */
    public function all(int $companyId, array $columns = ['*']): Collection
    {
        return $this->model->select($columns)->where('company_id', $companyId)->orderBy('name')->get();
    }

    /**
     * Find by ID.
     */
    public function find(int $id): ?Unit
    {
        return $this->model->find($id);
    }

    /**
     * Find by UUID (including soft deleted).
     */
    public function findByUuid(string $uuid): ?Unit
    {
        return $this->withTrashed()->where('uuid', $uuid)->first();
    }

    /**
     * Create new tax category.
     */
    public function create(array $data): Unit
    {
        return DB::transaction(function () use ($data) {

            $unit = $this->model->create($data);
    
            return $unit;
        });
    }

    /**
     * Update existing tax category.
     */
    public function update(Unit $unit, array $data): Unit
    {
         return DB::transaction(function () use ($unit, $data) {
            $unit->update($data);
            return $unit->fresh(); 
        });
    }

    /**
     * Soft delete.
     */
    public function delete(Unit $unit): bool
    {
        return $unit->delete();
    }

    
    public function hasMainUnitConversion(Unit $unit):bool
    {
        return $unit->mainUnitConversion()->exists();
    }

     public function hasSubUnitConversion(Unit $unit):bool
    {
        return $unit->subUnitConversion()->exists();
    }

    /**
     * Force delete.
     */
    public function forceDelete(Unit $unit): bool
    {
        return $unit->forceDelete();
    }

    /**
     * Restore soft-deleted record by UUID.
     */
    public function restoreByUuid(string $uuid): void
    {
        $unit = $this->findByUuid($uuid);

        if (!$unit) {
            throw new \Exception(__('messages.tax_category.not_found'));
        }

        // Optional: reset deleted_by before restore
        $unit->deleted_by = null;
        $unit->save();

        $unit->restore();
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
     * Include soft-deleted records in query.
     */
    public function withTrashed()
    {
        return $this->model->withTrashed();
    }

    /**
     * Create New Record With next Code
     */
    public function createWithNextCode(array $data): Unit
    {
        $data['code'] = Unit::nextCode();
        return $this->model->create($data);
    }

}
