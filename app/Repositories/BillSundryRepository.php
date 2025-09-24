<?php

namespace App\Repositories;

use App\Models\BillSundry;

class BillSundryRepository extends BaseRepository
{
    public function __construct(BillSundry $billSundry)
    {
        parent::__construct($billSundry);
    }

}
