<?php

namespace App\Repositories;

use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

abstract class BaseRepository
{
    protected Model $model;

    public function __construct(Model $model)
    {
        $this->model = $model;
    }

    /**
     * Return a fresh query builder instance.
     */
    public function query() : Builder
    {
        return $this->model->newQuery();
    }



    /**
     * Get all records with optional filters, relations, and ordering.
     */
    public function all(
        array $columns = ['*'],
        array $with = [],
        array $filters = [],
        ?string $orderBy = 'id',
        string $direction = 'asc'
    ): Collection {
        return $this->model
            ->select($columns)
            ->with($with)
            ->when($filters, function ($query) use ($filters) {
                foreach ($filters as $field => $value) {
                    is_array($value)
                        ? $query->whereIn($field, $value)
                        : $query->where($field, $value);
                }
            })
            ->when($orderBy, fn($q) => $q->orderBy($orderBy, $direction))
            ->get();
    }

    /**
     * Find by primary key.
     */
    public function find(int $id, array $with = []): ?Model
    {
        return $this->model->with($with)->find($id);
    }

    /**
     * Find by UUID (including soft-deleted).
     */
    public function findByUuid(string $uuid, array $with = []): ?Model
    {
        return $this->model->withTrashed()->with($with)->where('uuid', $uuid)->first();
    }

    /**
     * Create new record.
     */
    public function create(array $data): Model
    {
        return DB::transaction(fn() => $this->model->create($data));
    }

    /**
     * Update record.
     */
    public function update(Model $model, array $data): Model
    {
        return DB::transaction(function () use ($model, $data) {
            $model->update($data);
            return $model->fresh();
        });
    }

    /**
     * Soft delete record.
     */
    public function delete(Model $model): bool
    {
        return $model->delete();
    }

    /**
     * Force delete record.
     */
    public function forceDelete(Model $model): bool
    {
        return $model->forceDelete();
    }

    /**
     * Restore soft-deleted record by UUID.
     */
    public function restoreByUuid(string $uuid): void
    {
        $model = $this->findByUuid($uuid);

        if (!$model) {
            throw new \Exception(__('messages.not_found'));
        }

        if ($model->isFillable('deleted_by')) {
            $model->update(['deleted_by' => null]);
        }

        $model->restore();
    }
}
