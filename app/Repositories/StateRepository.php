<?php

namespace App\Repositories;

use App\Models\State;
use Illuminate\Support\Collection;

class StateRepository
{
    protected State $model;

    public function __construct(State $state)
    {
        $this->model = $state;
    }

     /**
     * Get all State.
     */
    public function all(array $columns = ['*']): Collection
    {
        return $this->model->select($columns)->get();
    }

}