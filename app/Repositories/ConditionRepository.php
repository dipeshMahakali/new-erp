<?php

namespace App\Repositories;

use App\Models\Condition;

class ConditionRepository extends BaseRepository
{
    public function __construct(Condition $condition)
    {
        parent::__construct($condition);
    }
}
