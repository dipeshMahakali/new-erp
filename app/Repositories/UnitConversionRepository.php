<?php

namespace App\Repositories;

use App\Models\UnitConversion;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class UnitConversionRepository
{
    protected UnitConversion $model;

    public function __construct(UnitConversion $unitConversion)
    {
        $this->model = $unitConversion;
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
    public function find(int $id): ?UnitConversion
    {
        return $this->model->find($id);
    }

    /**
     * Find by UUID (including soft deleted).
     */
    public function findByUuid(string $uuid): ?UnitConversion
    {
        return $this->withTrashed()->where('uuid', $uuid)->first();
    }

    /**
     * Create new tax category.
     */
    public function create(array $data): UnitConversion
    {
        return DB::transaction(function () use ($data) {

            $unitConversion = $this->model->create($data);
    
            return $unitConversion;
        });
    }

    /**
     * Update existing tax category.
     */
    public function update(UnitConversion $unitConversion, array $data): UnitConversion
    {
         return DB::transaction(function () use ($unitConversion, $data) {
            $unitConversion->update($data);
            return $unitConversion->fresh(); 
        });
    }

    /**
     * Soft delete.
     */
    public function delete(UnitConversion $unitConversion): bool
    {
        return $unitConversion->delete();
    }

    
    public function hasAccounts(UnitConversion $unitConversion):bool
    {
        return $unitConversion->accounts()->exists();
    }

    /**
     * Force delete.
     */
    public function forceDelete(UnitConversion $unitConversion): bool
    {
        return $unitConversion->forceDelete();
    }

    /**
     * Restore soft-deleted record by UUID.
     */
    public function restoreByUuid(string $uuid): void
    {
        $unitConversion = $this->findByUuid($uuid);

        if (!$unitConversion) {
            throw new \Exception(__('messages.tax_category.not_found'));
        }

        // Optional: reset deleted_by before restore
        $unitConversion->deleted_by = null;
        $unitConversion->save();

        $unitConversion->restore();
    }

    /**
     * Get query for DataTables.
     */
    public function dataTableQuery(int $companyId)
    {
        return $this->model->withTrashed()->with('mainUnit','subUnit')
            ->where('company_id', $companyId);
    }


    /**
     * Include soft-deleted records in query.
     */
    public function withTrashed()
    {
        return $this->model->withTrashed();
    }

}
