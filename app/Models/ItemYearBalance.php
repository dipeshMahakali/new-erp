<?php

namespace App\Models;

use App\Traits\HasCompanyContext;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ItemYearBalance extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'company_id', 'financial_year_id','opening_qty','opening_rate','opening_value'
    ];
}
