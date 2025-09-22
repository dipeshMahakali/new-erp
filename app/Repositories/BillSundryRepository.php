<?php

namespace App\Repositories;

use App\Models\BillSundry;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class BillSundryRepository
{
    protected BillSundry $model;

    public function __construct(BillSundry $billSundry)
    {
        $this->model = $billSundry;
    }

    /**
     * Get all bill sundry for a company.
     */
    public function all(
        int $companyId, 
        array $columns = ['*'], 
        array $with = [], 
        array $filters = [], 
        ?string $orderBy = 'name', 
        string $direction = 'asc'
    ): Collection {
        return $this->model
            ->select($columns)
            ->with($with)
            ->where('company_id', $companyId)
            ->when(!empty($filters), function ($query) use ($filters) {
                foreach ($filters as $field => $value) {
                    if (is_array($value)) {
                        $query->whereIn($field, $value);
                    } else {
                        $query->where($field, $value);
                    }
                }
            })
            ->when($orderBy, fn($q) => $q->orderBy($orderBy, $direction))
            ->get();
    }

    /**
     * Find by ID.
     */
    public function find(int $id): ?BillSundry
    {
        return $this->model->find($id);
    }

    /**
     * Find by UUID (including soft deleted).
     */
    public function findByUuid(string $uuid): ?BillSundry
    {
        return $this->withTrashed()->where('uuid', $uuid)->first();
    }

    /**
     * Create new tax category.
     */
    public function create(array $data): BillSundry
    {
        return DB::transaction(function () use ($data) {

            $billSundry = $this->model->create($data);
    
            // Example: also insert into logs table
            $billSundry->logs()->create([
                'action' => 'created',
                'user_id' => auth()->id(),
            ]);
    
            return $billSundry;
        });
    }

    /**
     * Update existing tax category.
     */
    public function update(BillSundry $billSundry, array $data): BillSundry
    {
         return DB::transaction(function () use ($billSundry, $data) {
            $billSundry->update($data);
            return $billSundry->fresh(); 
        });
    }

    /**
     * Soft delete.
     */
    public function delete(BillSundry $billSundry): bool
    {
        return $billSundry->delete();
    }

    
    public function hasAccounts(BillSundry $billSundry):bool
    {
        return $billSundry->accounts()->exists();
    }

    /**
     * Force delete.
     */
    public function forceDelete(BillSundry $billSundry): bool
    {
        return $billSundry->forceDelete();
    }

    /**
     * Restore soft-deleted record by UUID.
     */
    public function restoreByUuid(string $uuid): void
    {
        $billSundry = $this->findByUuid($uuid);

        if (!$billSundry) {
            throw new \Exception(__('messages.tax_category.not_found'));
        }

        // Optional: reset deleted_by before restore
        $billSundry->deleted_by = null;
        $billSundry->save();

        $billSundry->restore();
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
    public function createWithNextCode(array $data): BillSundry
    {
        $data['code'] = BillSundry::nextCode($data['type']);
        return $this->model->create($data);
    }

}
