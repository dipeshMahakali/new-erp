<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Voucher extends Model
{
    protected $fillable = [
        'voucher_type_id',
        'company_id',
        'voucher_serial',
        'voucher_number',
        'voucher_date',
        'total_amount',
        'status',
    ];
}
