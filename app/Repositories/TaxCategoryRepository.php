<?php

namespace App\Repositories;

use App\Models\TaxCategory;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class TaxCategoryRepository extends BaseRepository
{
    public function __construct(TaxCategory $taxCategory)
    {
        parent::__construct($taxCategory);
    }

    // protected TaxCategory $model;

    // public function __construct(TaxCategory $taxCategory)
    // {
    //     $this->model = $taxCategory;
    // }

    /**
     * Get all tax categories for a company.
     */
    // public function all(int $companyId, array $columns = ['*']): Collection
    // {
    //     return $this->model->select($columns)->where('company_id', $companyId)->orderBy('name')->get();
    // }

    /**
     * Find by ID.
     */
    // public function find(int $id): ?TaxCategory
    // {
    //     return $this->model->find($id);
    // }

    /**
     * Find by UUID (including soft deleted).
     */
    // public function findByUuid(string $uuid): ?TaxCategory
    // {
    //     return $this->withTrashed()->where('uuid', $uuid)->first();
    // }

    /**
     * Create new tax category.
     */
    // public function create(array $data): TaxCategory
    // {
    //     return DB::transaction(function () use ($data) {

    //         $taxCategory = $this->model->create($data);
    
    //         // Example: also insert into logs table
    //         $taxCategory->logs()->create([
    //             'action' => 'created',
    //             'user_id' => auth()->id(),
    //         ]);
    
    //         return $taxCategory;
    //     });
    // }

    /**
     * Update existing tax category.
     */
    // public function update(TaxCategory $taxCategory, array $data): TaxCategory
    // {
    //      return DB::transaction(function () use ($taxCategory, $data) {
    //         $taxCategory->update($data);
    //         return $taxCategory->fresh(); 
    //     });
    // }

    /**
     * Soft delete.
     */
    // public function delete(TaxCategory $taxCategory): bool
    // {
    //     return $taxCategory->delete();
    // }

    
    // public function hasAccounts(TaxCategory $taxCategory):bool
    // {
    //     return $taxCategory->accounts()->exists();
    // }

    /**
     * Force delete.
     */
    // public function forceDelete(TaxCategory $taxCategory): bool
    // {
    //     return $taxCategory->forceDelete();
    // }

    /**
     * Restore soft-deleted record by UUID.
     */
    // public function restoreByUuid(string $uuid): void
    // {
    //     $taxCategory = $this->findByUuid($uuid);

    //     if (!$taxCategory) {
    //         throw new \Exception(__('messages.tax_category.not_found'));
    //     }

    //     // Optional: reset deleted_by before restore
    //     $taxCategory->deleted_by = null;
    //     $taxCategory->save();

    //     $taxCategory->restore();
    // }

    /**
     * Get query for DataTables.
     */
    // public function dataTableQuery(int $companyId)
    // {
    //     return $this->model->withTrashed()
    //         ->where('company_id', $companyId);
    // }

    /**
     * Get options for Select2.
     */
    // public function getForSelect2(int $companyId, ?string $search = null, ?int $id = null): Collection
    // {
    //     if ($id) {
    //         $item = $this->model->where('company_id', $companyId)->find($id);

    //         return $item
    //             ? collect([['id' => $item->id, 'text' => $item->name]])
    //             : collect();
    //     }

    //     $query = $this->model->where('company_id', $companyId)
    //         ->where('status', 1)
    //         ->select('id', 'name as text')
    //         ->orderBy('name');

    //     if ($search) {
    //         $query->where('name', 'LIKE', "%{$search}%");
    //     }

    //     return $query->get();
    // }

    /**
     * Include soft-deleted records in query.
     */
    // public function withTrashed()
    // {
    //     return $this->model->withTrashed();
    // }

    /**
     * Create New Record With next Code
     */
    // public function createWithNextCode(array $data): TaxCategory
    // {
    //     $data['code'] = TaxCategory::nextCode($data['type']);
    //     return $this->model->create($data);
    // }

}
