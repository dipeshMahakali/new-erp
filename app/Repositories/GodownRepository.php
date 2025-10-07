<?php

namespace App\Repositories;

use App\Models\Godown;

class GodownRepository extends BaseRepository
{
    public function __construct(Godown $godown)
    {
        parent::__construct($godown);
    }
     
}
