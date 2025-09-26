<?php

namespace App\Repositories;

use App\Models\SaleType;

class SaleTypeRepository extends BaseRepository
{
    public function __construct(SaleType $saleType)
    {
        parent::__construct($saleType);
    }
}
